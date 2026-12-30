@php
    $key = strtolower(($name ?? '').' ');
    $type = !empty($as) ? $as : match (true) {
        str_contains($key, 'jazz') => 'jazz',
        str_contains($key, 'easy') => 'easy',
        str_contains($key, 'visa') => 'visa',
        str_contains($key, 'master') => 'mc',
        str_contains($key, 'cash on') || str_contains($key, 'cod ') || str_contains($key, 'cash') => 'cod',
        str_contains($key, 'bank') || str_contains($key, 'transfer') => 'bank',
        default => 'text',
    };@endphp
<span class="pay-badge" title="{{ $name }}" aria-label="{{ $name }}">
@if(!empty($logo))
    <img src="{{ \App\Support\Media::url($logo) }}" alt="{{ $name }}" loading="lazy">
@elseif($type === 'cod')
    <svg viewBox="0 0 64 40" aria-hidden="true"><rect x="9" y="8" width="46" height="24" rx="4" fill="none" stroke="#0B8A44" stroke-width="2.4"/><circle cx="32" cy="20" r="6" fill="none" stroke="#0B8A44" stroke-width="2.4"/><circle cx="16" cy="20" r="1.8" fill="#0B8A44"/><circle cx="48" cy="20" r="1.8" fill="#0B8A44"/></svg><em>COD</em>
@elseif($type === 'visa')
    <svg viewBox="0 0 64 40" aria-hidden="true"><text x="32" y="26" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="900" font-style="italic" font-size="19" fill="#1A3A8F" letter-spacing="-.5">VISA</text></svg>
@elseif($type === 'mc')
    <svg viewBox="0 0 64 40" aria-hidden="true"><circle cx="25" cy="20" r="11" fill="#EB001B"/><circle cx="39" cy="20" r="11" fill="#F79E1B"/><path d="M32 11.6a11 11 0 0 1 0 16.8 11 11 0 0 1 0-16.8z" fill="#FF5F00"/></svg>
@elseif($type === 'jazz')
    <svg viewBox="0 0 64 40" aria-hidden="true"><text x="32" y="25" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="800" font-size="12.5" fill="#D5232B">Jazz<tspan fill="#F5A200">Cash</tspan></text></svg>
@elseif($type === 'easy')
    <svg viewBox="0 0 64 40" aria-hidden="true"><text x="32" y="25" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="800" font-size="12" fill="#2E9B3E">easy<tspan fill="#1C1C1C">paisa</tspan></text></svg>
@elseif($type === 'card')
    <svg viewBox="0 0 64 40" aria-hidden="true"><rect x="11" y="8" width="42" height="25" rx="4" fill="none" stroke="#0B8A44" stroke-width="2.4"/><path d="M11 15h42" stroke="#0B8A44" stroke-width="4"/><path d="M17 26h10" stroke="#0B8A44" stroke-width="2.4" stroke-linecap="round"/></svg>
@elseif($type === 'bank')
    <svg viewBox="0 0 64 40" aria-hidden="true"><path d="M32 7 12 15v3h40v-3zM16 21v9M26 21v9M38 21v9M48 21v9M12 33h40" fill="none" stroke="#0B8A44" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
@else
    <em>{{ $name }}</em>
@endif
</span>
