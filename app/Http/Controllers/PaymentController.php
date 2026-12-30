<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Support\Payments\EasypaisaGateway;
use App\Support\Payments\JazzCashGateway;
use App\Support\Payments\PaymentConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PaymentController extends Controller
{
    /** Build the signed hand-off to the gateway for a method. $order is null for an admin test payment. */
    private function handoff(string $method, string $ref, float $amount, ?Order $order)
    {
        $gw = PaymentConfig::gateway($method);
        $cred = PaymentConfig::credentials($gw);
        $return = route('payment.return', $gw);
        if ($gw === 'jazzcash') {
            return JazzCashGateway::request($cred, $ref, $amount, $order?->order_number ?? 'TESTPAYMENT', 'Order '.($order?->order_number ?? 'test payment'), $return);
        }
        $pm = $method === 'card' ? 'CC_PAYMENT_METHOD' : 'MA_PAYMENT_METHOD';
        return EasypaisaGateway::request($cred, $ref, $amount, $return, $pm, (string) $order?->customer_email, (string) $order?->customer_phone);
    }

    /** Send the customer to the gateway for an order that is waiting for payment (also used by "Pay again"). */
    public function start(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        if ($order->payment_status === 'paid' || !PaymentConfig::isOnline($order->payment_method)) return redirect()->route('order.success', $order->order_number);
        if ($order->status === 'cancelled' || !PaymentConfig::isVerified($order->payment_method)) return $this->failedView($order, 'This payment method is not available right now.');

        $ref = PaymentConfig::gateway($order->payment_method) === 'jazzcash' ? JazzCashGateway::newRef() : EasypaisaGateway::newRef();
        $order->forceFill(['payment_reference' => $ref, 'payment_status' => 'pending'])->saveQuietly();
        return view('payments.redirect', ['form' => $this->handoff($order->payment_method, $ref, (float) $order->total, $order), 'label' => PaymentConfig::label($order->payment_method)]);
    }

    /** The gateway sends the customer (and optionally a server notification) back here. No session or CSRF needed. */
    public function handleReturn(Request $request, string $gateway)
    {
        abort_unless(in_array($gateway, ['jazzcash', 'easypaisa'], true), 404);
        $cred = PaymentConfig::credentials($gateway);
        $in = $request->all();
        $returnUrl = route('payment.return', $gateway);

        $r = $gateway === 'jazzcash' ? JazzCashGateway::parse($cred, $in) : EasypaisaGateway::parse($cred, $in, $returnUrl);
        if (isset($r['confirm'])) return view('payments.redirect', ['form' => $r['confirm'], 'label' => 'Easypaisa']);

        // An admin's test payment (reference remembered in the cache)?
        if (($testMethod = Cache::pull('paytest:'.($r['ref'] ?? ''))) !== null) {
            $ok = !empty($r['ok']);
            $ok ? PaymentConfig::markVerified($testMethod) : PaymentConfig::markFailed($testMethod, ($r['message'] ?? 'Payment failed').' (code '.($r['code'] ?? '?').')');
            return view('payments.test-result', ['ok' => $ok, 'method' => $testMethod, 'message' => $r['message'] ?? '', 'code' => $r['code'] ?? '', 'unsigned' => !empty($r['unsigned'])]);
        }

        $order = ($r['ref'] ?? '') !== '' ? Order::where('payment_reference', $r['ref'])->first() : null;
        if (!$order && !empty($r['bill'])) $order = Order::where('order_number', $r['bill'])->first();
        if (!$order) return view('storefront.payment-failed', ['settings' => Setting::merged(), 'order' => null, 'message' => 'We could not match this payment to an order. If money was deducted, contact us with your order number.', 'alternatives' => []]);
        if ($order->payment_status === 'paid') return redirect()->route('order.success', $order->order_number); // repeat notification

        if (empty($r['valid'])) return redirect()->route('payment.failed', $order->order_number)->with('pay_error', $r['message'] ?? 'The payment response could not be verified.'); // forged or damaged: change nothing

        $amountOk = ($r['amount'] ?? null) === null || abs($r['amount'] - (float) $order->total) < 0.01;
        $meta = ($order->payment_meta ?? []) + [];
        $meta['gateway'] = $gateway; $meta['code'] = $r['code'] ?? null; $meta['message'] = $r['message'] ?? null;

        if (!empty($r['ok']) && $amountOk) {
            if (!empty($r['unsigned'])) $meta['verify_in_portal'] = true;
            $order->forceFill(['payment_status' => 'paid', 'paid_at' => now(), 'payment_meta' => $meta])->saveQuietly();
            dispatch(fn () => \App\Support\OrderNotifier::send($order))->afterResponse();
            return redirect()->route('order.success', $order->order_number);
        }

        $order->forceFill(['payment_status' => 'failed', 'payment_meta' => $meta])->saveQuietly();
        $why = $amountOk ? ($r['message'] ?? 'Payment was not completed.') : 'The amount paid did not match the order total.';
        return redirect()->route('payment.failed', $order->order_number)->with('pay_error', $why);
    }

    public function failed(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        if ($order->payment_status === 'paid') return redirect()->route('order.success', $order->order_number);
        return $this->failedView($order, session('pay_error') ?: 'Your payment was not completed.');
    }

    private function failedView(Order $order, string $message)
    {
        $alt = collect(PaymentConfig::available())->except($order->payment_method)->all();
        return view('storefront.payment-failed', ['settings' => Setting::merged(), 'order' => $order, 'message' => $message, 'alternatives' => $alt]);
    }

    /** "Switch to Cash on Delivery" after a failed online payment. */
    public function switchCod(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        abort_unless($order->payment_status !== 'paid' && $order->status !== 'cancelled' && isset(PaymentConfig::available()['cod']), 403);
        $order->forceFill(['payment_method' => 'cod', 'payment_status' => 'pending', 'payment_reference' => null])->saveQuietly();
        dispatch(fn () => \App\Support\OrderNotifier::send($order))->afterResponse();
        return redirect()->route('order.success', $order->order_number);
    }

    /** Admin only: run a Rs. 10 test payment through the gateway to prove the saved keys work. */
    public function testStart(string $method)
    {
        abort_unless(auth()->check() && auth()->user()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')), 403);
        abort_unless(PaymentConfig::isOnline($method) && PaymentConfig::complete($method), 404);
        $ref = PaymentConfig::gateway($method) === 'jazzcash' ? JazzCashGateway::newRef() : EasypaisaGateway::newRef();
        Cache::put('paytest:'.$ref, $method, 3600);
        return view('payments.redirect', ['form' => $this->handoff($method, $ref, 10, null), 'label' => PaymentConfig::label($method).' (test)']);
    }
}
