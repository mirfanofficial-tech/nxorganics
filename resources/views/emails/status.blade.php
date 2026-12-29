@php($green = '#087A3C')
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Arial,Helvetica,sans-serif;color:#1f2a24;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f1ea;padding:24px 12px;"><tr><td align="center">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#fff;border-radius:14px;overflow:hidden;">
<tr><td style="background:{{ $order->status === 'cancelled' ? '#B42318' : $green }};padding:22px 28px;color:#fff;font-size:22px;font-weight:bold;">{{ $settings['site_name'] }}</td></tr>
<tr><td style="padding:28px;">
    <h2 style="margin:0 0 6px;font-size:20px;">Order {{ strtolower($order->status) }}</h2>
    <p style="margin:0 0 16px;color:#5b6660;">Hi {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }},</p>
    <p style="margin:0 0 18px;line-height:1.6;font-size:15px;">{{ $statusText }}</p>
    <p style="margin:0 0 18px;background:#eef7f1;border-radius:10px;padding:12px 16px;font-size:14px;">Order number: <strong style="color:{{ $green }};font-size:16px;">{{ $order->order_number }}</strong> &middot; Status: <strong>{{ ucfirst($order->status) }}</strong></p>

    @if($stepIndex !== false)
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 20px;"><tr>
        @foreach($steps as $i => $label)
            @php($done = array_search($i, array_keys($steps)) <= $stepIndex)
            <td align="center" style="font-size:11px;color:{{ $done ? $green : '#9aa39e' }};font-weight:{{ $done ? 'bold' : 'normal' }};border-top:4px solid {{ $done ? $green : '#e3e7e4' }};padding-top:6px;">{{ $label }}</td>
        @endforeach
    </tr></table>
    @endif

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;border-collapse:collapse;">
        @foreach($order->items as $item)
        <tr><td style="padding:8px 4px;border-bottom:1px solid #eee;">{{ $item->product_name }} &times; {{ $item->quantity }}</td><td align="right" style="padding:8px 4px;border-bottom:1px solid #eee;">Rs. {{ number_format($item->total) }}</td></tr>
        @endforeach
        <tr><td style="padding:10px 4px;font-weight:bold;">Total (Cash on Delivery)</td><td align="right" style="padding:10px 4px;font-weight:bold;">Rs. {{ number_format($order->total) }}</td></tr>
    </table>
    <p style="margin:20px 0 0;"><a href="{{ route('track.order', ['order_number' => $order->order_number]) }}" style="background:{{ $green }};color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-size:14px;display:inline-block;">Track your order</a></p>
    @if(filled($settings['mail_footer_note'] ?? ''))<p style="margin:22px 0 0;font-size:13px;color:#5b6660;">{{ $settings['mail_footer_note'] }}</p>@endif
</td></tr>
<tr><td style="background:#f7f5ef;padding:16px 28px;font-size:12px;color:#8a948e;text-align:center;">{{ $settings['site_name'] }} &middot; {{ $settings['phone'] }} &middot; {{ $settings['email'] }}</td></tr>
</table></td></tr></table></body></html>
