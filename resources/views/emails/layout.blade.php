@php
    $green = '#0B5D3B'; $mint = '#EEF6F2'; $ink = '#1B2B22'; $muted = '#5D7066';
    $bannerColor = $bannerColor ?? $green;
    $logo = \App\Support\Media::url($settings['site_logo'] ?? '', asset('images/nx-logo.png'));
    $wa = preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? ''));
    $phone = $settings['phone'] ?? '';
    $items = $order->items->load('product', 'bundle');
@endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $settings['site_name'] }}</title></head>
<body style="margin:0;padding:0;background:#EDF1EE;font-family:Arial,Helvetica,sans-serif;color:{{ $ink }};">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#EDF1EE;"><tr><td align="center" style="padding:20px 10px;">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;">

    {{-- Banner --}}
    <tr><td align="center" style="background:{{ $bannerColor }};padding:30px 24px 28px;">
        <table role="presentation" cellspacing="0" cellpadding="0"><tr><td align="center" valign="middle" width="56" height="56" style="width:56px;height:56px;background:#ffffff;border-radius:28px;color:{{ $bannerColor }};font-size:30px;font-weight:bold;line-height:56px;">{!! $bannerIcon ?? '&#10003;' !!}</td></tr></table>
        <div style="color:#ffffff;font-size:24px;font-weight:bold;margin-top:16px;line-height:1.25;">{{ $bannerTitle }}</div>
        @if(!empty($bannerSub))<div style="color:#CFE5DA;font-size:14px;margin-top:8px;line-height:1.5;">{{ $bannerSub }}</div>@endif
    </td></tr>

    {{-- Logo --}}
    <tr><td align="center" style="padding:26px 24px 4px;"><img src="{{ $logo }}" alt="{{ $settings['site_name'] }}" height="64" style="height:64px;max-width:220px;display:inline-block;border:0;"></td></tr>

    {{-- Greeting --}}
    <tr><td style="padding:14px 32px 6px;">
        @yield('greeting')
    </td></tr>

    {{-- Order number / date --}}
    <tr><td style="padding:14px 32px 4px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
            <td width="49%" valign="top" style="background:{{ $mint }};border-radius:10px;padding:14px 16px;">
                <div style="font-size:12px;color:{{ $muted }};">Order Number</div>
                <div style="font-size:15px;font-weight:bold;color:{{ $green }};margin-top:3px;word-break:break-all;">{{ $order->order_number }}</div>
            </td>
            <td width="2%"></td>
            <td width="49%" valign="top" style="background:{{ $mint }};border-radius:10px;padding:14px 16px;">
                <div style="font-size:12px;color:{{ $muted }};">Order Date</div>
                <div style="font-size:15px;font-weight:bold;color:{{ $ink }};margin-top:3px;">{{ $order->created_at->format('M d, Y') }}</div>
            </td>
        </tr></table>
    </td></tr>

    @yield('progress')

    {{-- Order summary --}}
    <tr><td style="padding:22px 32px 0;">
        <div style="font-size:18px;font-weight:bold;color:{{ $green }};padding-bottom:10px;border-bottom:2px solid {{ $green }};">Order Summary</div>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;">
            <tr style="color:{{ $muted }};font-size:12px;"><td style="padding:12px 0 8px;">Product</td><td align="center" style="padding:12px 0 8px;">Quantity</td><td align="right" style="padding:12px 0 8px;">Price</td></tr>
            @foreach($items as $item)
                @php($rec = $item->product ?? $item->bundle)
                <tr>
                    <td style="padding:12px 0;border-top:1px solid #E6ECE8;">
                        <table role="presentation" cellspacing="0" cellpadding="0"><tr>
                            <td width="58" valign="top"><img src="{{ \App\Support\Media::url($rec?->image ?? null, asset('images/placeholder.svg')) }}" width="52" height="52" alt="" style="width:52px;height:52px;border-radius:8px;object-fit:cover;border:1px solid #E6ECE8;display:block;"></td>
                            <td valign="top" style="padding-left:6px;"><div style="font-weight:bold;">{{ $item->product_name }}</div>@if($item->product?->sku)<div style="font-size:12px;color:{{ $muted }};margin-top:2px;">SKU: {{ $item->product->sku }}</div>@endif</td>
                        </tr></table>
                    </td>
                    <td align="center" style="padding:12px 0;border-top:1px solid #E6ECE8;">{{ $item->quantity }}</td>
                    <td align="right" style="padding:12px 0;border-top:1px solid #E6ECE8;white-space:nowrap;">PKR {{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </table>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;border-top:1px solid #E6ECE8;"><tr><td width="40%"></td><td>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;">
                <tr><td style="padding:10px 0 4px;color:{{ $muted }};">Subtotal</td><td align="right" style="padding:10px 0 4px;">PKR {{ number_format($order->subtotal, 2) }}</td></tr>
                <tr><td style="padding:4px 0;color:{{ $muted }};">Shipping</td><td align="right" style="padding:4px 0;">{{ $order->shipping_cost > 0 ? 'PKR '.number_format($order->shipping_cost, 2) : 'Free' }}</td></tr>
                @if($order->discount > 0)<tr><td style="padding:4px 0;color:{{ $muted }};">Discount{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</td><td align="right" style="padding:4px 0;color:{{ $green }};">- PKR {{ number_format($order->discount, 2) }}</td></tr>@endif
                <tr><td colspan="2" style="padding-top:8px;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td style="background:{{ $mint }};border-radius:8px;padding:11px 12px;font-weight:bold;color:{{ $green }};">Total</td><td align="right" style="background:{{ $mint }};border-radius:8px;padding:11px 12px;font-weight:bold;color:{{ $green }};white-space:nowrap;">PKR {{ number_format($order->total, 2) }}</td></tr></table></td></tr>
            </table>
        </td></tr></table>
    </td></tr>

    {{-- Shipping + payment --}}
    <tr><td style="padding:24px 32px 0;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
            <td width="58%" valign="top" style="background:{{ $mint }};border-radius:10px;padding:16px 18px;font-size:14px;line-height:1.7;">
                <div style="font-size:16px;font-weight:bold;color:{{ $green }};margin-bottom:6px;">{{ ($forAdmin ?? false) ? 'Customer & Shipping' : 'Shipping Address' }}</div>
                <strong>{{ $order->customer_name }}</strong><br>
                {{ $order->shipping_address }}@if($order->city)<br>{{ $order->city }}@endif<br>
                Phone: {{ $order->customer_phone }}
                @if($order->customer_email)<br>Email: <a href="mailto:{{ $order->customer_email }}" style="color:#0B6BCB;">{{ $order->customer_email }}</a>@endif
                @if($order->notes)<br><span style="color:{{ $muted }};">Note: {{ $order->notes }}</span>@endif
            </td>
            <td width="2%"></td>
            <td width="40%" valign="top" style="background:{{ $mint }};border-radius:10px;padding:16px 18px;font-size:14px;line-height:1.7;">
                <div style="font-size:16px;font-weight:bold;color:{{ $green }};margin-bottom:6px;">Payment Method</div>
                {{ ($order->payment_method ?? 'cod') === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}<br>
                <span style="color:{{ $muted }};font-size:13px;">Payment: {{ ucfirst($order->payment_status ?? 'pending') }}</span>
            </td>
        </tr></table>
    </td></tr>

    @yield('action')

    {{-- Help --}}
    <tr><td style="padding:26px 0 0;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:{{ $mint }};"><tr>
            <td width="84" align="center" style="padding:22px 0 22px 28px;"><table role="presentation" cellspacing="0" cellpadding="0"><tr><td align="center" width="46" height="46" style="width:46px;height:46px;background:#fff;border-radius:23px;font-weight:bold;font-size:18px;color:{{ $ink }};">?</td></tr></table></td>
            <td style="padding:22px 28px 22px 14px;font-size:14px;line-height:1.6;">
                <div style="font-size:17px;font-weight:bold;color:{{ $green }};">Need Help?</div>
                <div style="color:{{ $muted }};">We're here for you. Contact us at <a href="mailto:{{ $settings['email'] }}" style="color:{{ $green }};text-decoration:none;">{{ $settings['email'] }}</a>@if($phone) or <a href="{{ $wa ? 'https://wa.me/'.$wa : 'tel:'.preg_replace('/\s+/', '', $phone) }}" style="color:#0B6BCB;">{{ $phone }}</a>@endif</div>
            </td>
        </tr></table>
    </td></tr>

    {{-- Footer --}}
    <tr><td align="center" style="background:#222623;padding:24px 20px;color:#ffffff;font-size:13px;line-height:1.9;">
        <a href="{{ url('/') }}" style="color:#ffffff;font-weight:bold;text-decoration:none;">Visit {{ $settings['site_name'] }}</a>
        &nbsp;&nbsp;&nbsp;
        <a href="{{ route('track.order', ['order_number' => $order->order_number]) }}" style="color:#ffffff;font-weight:bold;text-decoration:none;">Track your order with {{ $order->order_number }}</a>
        <div style="color:#C6CEC9;margin-top:10px;">&copy; {{ date('Y') }} {{ $settings['site_name'] }}. All rights reserved.</div>
    </td></tr>
</table>
</td></tr></table>
</body></html>
