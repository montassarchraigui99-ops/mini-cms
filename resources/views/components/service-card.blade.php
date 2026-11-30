@php
    $profile = $service->supplier->supplierProfile;
@endphp

<article class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
    @if ($service->image_path)
        <img src="{{ \Illuminate\Support\Facades\Storage::url($service->image_path) }}" alt="{{ $service->title }}" class="h-40 w-full object-cover">
    @else
        <div class="grid h-40 place-items-center bg-gradient-to-br from-indigo-100 to-sky-100 text-sm font-semibold text-indigo-700">
            {{ $service->category?->name ?? 'Service' }}
        </div>
    @endif

    <div class="flex flex-1 flex-col gap-3 p-5">
        <div class="flex items-center justify-between gap-2 text-xs">
            <span class="rounded-full bg-indigo-50 px-2 py-1 font-semibold text-indigo-700">{{ $service->category?->name }}</span>
            @if ($profile !== null && $profile->rating_avg > 0)
                <span class="text-amber-600">★ {{ number_format((float) $profile->rating_avg, 1) }}</span>
            @endif
        </div>

        <h3 class="text-lg font-semibold">{{ $service->title }}</h3>
        <p class="line-clamp-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($service->description, 130) }}</p>

        <div class="mt-auto space-y-2 border-t border-slate-100 pt-3 text-sm">
            <p class="font-semibold text-indigo-700">{{ $service->priceLabel() }}</p>
            <p class="text-slate-600">{{ $profile?->business_name }} · {{ $service->supplier->city }}</p>
            <a href="{{ route('catalog.service', $service->slug) }}" class="inline-block font-semibold text-indigo-600 hover:underline">Voir le service →</a>
        </div>
    </div>
</article>
