@php
    $active = request()->routeIs($match ?? $to);
@endphp

<a href="{{ route($to) }}" @class([
    'whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium transition',
    'bg-indigo-600 text-white shadow-sm' => $active,
    'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $active,
])>
    {{ $slot }}
</a>
