<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Payment test</title>
<style>body{font-family:system-ui,Segoe UI,Arial,sans-serif;background:#f4f7f5;color:#002A1C;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}
.box{background:#fff;border-radius:16px;padding:34px 30px;box-shadow:0 6px 30px rgba(0,42,28,.08);max-width:440px;text-align:center}
a.b{display:inline-block;background:#0B8A44;color:#fff;border-radius:10px;padding:11px 24px;text-decoration:none;margin-top:12px}</style></head>
<body><div class="box">
@if($ok)<div style="font-size:44px;color:#0B8A44">&#10003;</div><h2 style="margin:6px 0">Test payment succeeded</h2>
<p>{{ \App\Support\Payments\PaymentConfig::label($method) }} is now <b>verified</b> and will appear at checkout once it is enabled.</p>
@if($unsigned)<p style="font-size:13px;color:#8a6d00">Easypaisa does not sign its final response, so also confirm this Rs. 10 test in your Easypaisa merchant portal.</p>@endif
@else<div style="font-size:44px;color:#B42318">&#10005;</div><h2 style="margin:6px 0">Test payment failed</h2>
<p>{{ $message ?: 'The gateway did not confirm the payment.' }}@if($code) <small>(code {{ $code }})</small>@endif</p>
<p style="font-size:13px;color:#5f6f63">Check the credentials and the sandbox/live mode, save, and try again.</p>@endif
<a class="b" href="{{ url('/admin/manage-payment-settings') }}">Back to Payment Settings</a></div></body></html>
