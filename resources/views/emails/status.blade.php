@php
    $cancelled = $order->status === 'cancelled';
    $titles = ['pending' => 'Order Received', 'confirmed' => 'Order Confirmed', 'packed' => 'Order Packed', 'shipped' => 'Your Order Is On Its Way', 'delivered' => 'Order Delivered', 'cancelled' => 'Order Cancelled'];
@endphp
@extends('emails.layout', [
    'bannerTitle' => $titles[$order->status] ?? 'Order Update',
    'bannerSub' => 'Order '.$order->order_number.' is now '.strtolower($order->status).'.',
    'bannerColor' => $cancelled ? '#B42318' : '#0B5D3B',
    'bannerIcon' => $cancelled ? '&#10005;' : '&#10003;',
])
@section('greeting')
    <p style="margin:0 0 8px;font-size:16px;font-weight:bold;">Hi {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }},</p>
    <p style="margin:0;font-size:14px;line-height:1.6;color:#3b4a42;">{{ $statusText }}</p>
@endsection
@section('progress')
    @if($stepIndex !== false)
    <tr><td style="padding:18px 32px 0;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
            @foreach($steps as $key => $label)
                @php($done = array_search($key, array_keys($steps)) <= $stepIndex)
                <td align="center" style="font-size:11px;color:{{ $done ? '#0B5D3B' : '#9aa39e' }};font-weight:{{ $done ? 'bold' : 'normal' }};border-top:4px solid {{ $done ? '#0B5D3B' : '#E3E7E4' }};padding-top:6px;">{{ $label }}</td>
            @endforeach
        </tr></table>
    </td></tr>
    @endif
@endsection
