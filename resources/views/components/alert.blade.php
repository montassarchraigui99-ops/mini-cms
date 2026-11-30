@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-indigo-200 bg-indigo-50 text-indigo-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
    ][$type ?? 'info'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border p-4 text-sm '.$styles]) }}>
    @isset($title)
        <p class="font-semibold">{{ $title }}</p>
    @endisset
    <div>{{ $slot }}</div>
</div>
