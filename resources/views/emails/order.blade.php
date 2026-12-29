@php($green = '#087A3C')
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Arial,Helvetica,sans-serif;color:#1f2a24;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f1ea;padding:24px 12px;"><tr><td align="center">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;">
<tr><td style="background:{{ $green }};padding:22px 28px;color:#fff;font-size:22px;font-weight:bold;">{{ $settings['site_name'] }}</td></tr>
<tr><td style="padding:28px;">
    @if($forAdmin)
        <h2 style="margin:0 0 6px;font-size:20px;">New order received</h2>
        <p style="margin:0 0 18px;color:#5b6660;">Order <strong>{{ $order->order_number }}</strong> was placed on {{ $order->created_at->format('d M Y, h:i A') }}.</p>
    @else
        <h2 style="margin:0 0 6px;font-size:20px;">Hi {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }}, your order is placed!</h2>
        <p style="margin:0 0 18px;color:#5b6660;line-height:1.6;">{{ $intro }}</p>
    @endif
    <p style="margin:0 0 18px;background:#eef7f1;border-radius:10px;padding:12px 16px;font-size:14px;">Order number: <strong style="color:{{ $green }};font-size:16px;">{{ $order->order_number }}</strong></p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;border-collapse:collapse;">
        <tr style="background:#f7f5ef;"><th align="left" style="padding:10px;">Item</th><th align="center" style="padding:10px;">Qty</th><th align="right" style="padding:10px;">Total</th></tr>
        @foreach($order->items as $item)
        <tr><td style="padding:10px;border-bottom:1px solid #eee;">{{ $item->product_name }}<br><span style="color:#8a948e;font-size:12px;">Rs. {{ number_format($item->price) }} each</span></td>
            <td align="center" style="padding:10px;border-bottom:1px solid #eee;">{{ $item->quantity }}</td>
            <td align="right" style="padding:10px;border-bottom:1px solid #eee;">Rs. {{ number_format($item->total) }}</td></tr>
        @endforeach
        <tr><td colspan="2" align="right" style="padding:8px 10px;color:#5b6660;">Subtotal</td><td align="right" style="padding:8px 10px;">Rs. {{ number_format($order->subtotal) }}</td></tr>
        @if($order->discount > 0)<tr><td colspan="2" align="right" style="padding:8px 10px;color:#5b6660;">Discount{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</td><td align="right" style="padding:8px 10px;color:{{ $green }};">- Rs. {{ number_format($order->discount) }}</td></tr>@endif
        <tr><td colspan="2" align="right" style="padding:8px 10px;color:#5b6660;">Shipping</td><td align="right" style="padding:8px 10px;">{{ $order->shipping_cost > 0 ? 'Rs. '.number_format($order->shipping_cost) : 'Free' }}</td></tr>
        <tr><td colspan="2" align="right" style="padding:10px;font-weight:bold;border-top:2px solid #1f2a24;">Total (Cash on Delivery)</td><td align="right" style="padding:10px;font-weight:bold;border-top:2px solid #1f2a24;">Rs. {{ number_format($order->total) }}</td></tr>
    </table>

    <h3 style="margin:24px 0 6px;font-size:15px;">{{ $forAdmin ? 'Customer' : 'Delivery details' }}</h3>
    <p style="margin:0;font-size:14px;line-height:1.7;color:#3b4640;">
        {{ $order->customer_name }}<br>
        Phone: {{ $order->customer_phone }}<br>
        @if($order->customer_email)Email: {{ $order->customer_email }}<br>@endif
        {{ $order->shipping_address }}@if($order->city), {{ $order->city }}@endif
        @if($order->notes)<br>Notes: {{ $order->notes }}@endif
    </p>
    @if(!$forAdmin && filled($settings['mail_footer_note'] ?? ''))
        <p style="margin:24px 0 0;font-size:13px;color:#5b6660;">{{ $settings['mail_footer_note'] }}</p>
    @endif
    @if($forAdmin)
        <p style="margin:24px 0 0;"><a href="{{ url('/admin/orders/'.$order->id.'/edit') }}" style="background:{{ $green }};color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-size:14px;display:inline-block;">Open order in admin</a></p>
    @endif
</td></tr>
<tr><td style="background:#f7f5ef;padding:16px 28px;font-size:12px;color:#8a948e;text-align:center;">{{ $settings['site_name'] }} &middot; {{ $settings['phone'] }} &middot; {{ $settings['email'] }}</td></tr>
</table></td></tr></table></body></html>
