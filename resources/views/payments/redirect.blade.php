<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex"><title>Redirecting to {{ $label }}…</title>
<style>body{font-family:system-ui,Segoe UI,Arial,sans-serif;background:#f4f7f5;color:#002A1C;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0;text-align:center}
.box{background:#fff;border-radius:16px;padding:34px 30px;box-shadow:0 6px 30px rgba(0,42,28,.08);max-width:380px}
.sp{width:38px;height:38px;border:4px solid #d7e8dd;border-top-color:#0B8A44;border-radius:50%;margin:0 auto 16px;animation:s 1s linear infinite}@keyframes s{to{transform:rotate(360deg)}}
button{background:#0B8A44;color:#fff;border:0;border-radius:10px;padding:10px 22px;font-size:15px;cursor:pointer}</style></head>
<body><div class="box"><div class="sp"></div><h3 style="margin:0 0 6px">Taking you to {{ $label }}</h3>
<p style="margin:0 0 14px;color:#5f6f63">Please don't close or refresh this page.</p>
<form id="pf" action="{{ $form['url'] }}" method="{{ $form['method'] ?? 'POST' }}">
@foreach($form['fields'] as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
<noscript><button type="submit">Continue to payment</button></noscript></form></div>
<script>document.getElementById('pf').submit();</script></body></html>
