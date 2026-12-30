@extends('emails.layout', [
    'bannerTitle' => $forAdmin ? 'New Order Received' : 'Thank You for Your Order!',
    'bannerSub' => $forAdmin ? 'Order '.$order->order_number.' was just placed on the website.' : "We've received your order and it's now being processed.",
])
@section('greeting')
    @if($forAdmin)
        <p style="margin:0 0 6px;font-size:15px;line-height:1.6;"><strong>{{ $order->customer_name }}</strong> placed a new order worth <strong>PKR {{ number_format($order->total, 2) }}</strong> ({{ \App\Support\Payments\PaymentConfig::label($order->payment_method) }}{{ $order->payment_status === 'paid' ? ', already paid online' : '' }}). @if($order->payment_method === 'manual')Customer's transaction ID: <strong>{{ $order->payment_meta['customer_txn_id'] ?? '-' }}</strong> - please verify it in your account, then mark the order paid.@elseif(!empty($order->payment_meta['verify_in_portal']))Please confirm the payment in your Easypaisa portal.@else Please confirm it with the customer.@endif</p>
    @else
        <p style="margin:0 0 8px;font-size:16px;font-weight:bold;">Hi {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }},</p>
        <p style="margin:0;font-size:14px;line-height:1.6;color:#3b4a42;">{{ $intro }}</p>
    @endif
@endsection
@section('action')
    @if($forAdmin)
    <tr><td align="center" style="padding:24px 32px 0;"><a href="{{ url('/admin/orders/'.$order->id.'/edit') }}" style="background:#0B5D3B;color:#fff;text-decoration:none;padding:12px 26px;border-radius:8px;font-size:14px;font-weight:bold;display:inline-block;">Open order in admin</a></td></tr>
    @endif
@endsection
