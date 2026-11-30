@php
    $profile = $supplier->supplierProfile;
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <section class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Fournisseur vérifié</p>
            <h1 class="mt-2 text-3xl font-bold">{{ $profile?->business_name ?? $supplier->name }}</h1>
            <p class="mt-2 text-sm text-slate-600">{{ $supplier->governorate }} · {{ $supplier->city }}</p>
            <p class="mt-4 text-sm text-slate-700">{{ $profile?->description }}</p>

            @if ($profile !== null && $profile->reviews_count > 0)
                <p class="mt-3 text-sm text-amber-600">★ {{ number_format((float) $profile->rating_avg, 1) }} ({{ $profile->reviews_count }} avis)</p>
            @endif

            @auth
                @if (auth()->user()->isClient())
                    <div class="mt-5">
                        @if ($favoriteId !== null)
                            <form method="POST" action="{{ route('favorites.destroy', $favoriteId) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Retirer des favoris</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('favorites.store', $supplier) }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Ajouter aux favoris</button>
                            </form>
                        @endif
                    </div>
                @endif
            @endauth
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Services proposés</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @forelse ($supplier->services as $service)
                    <a href="{{ route('catalog.service', $service->slug) }}" class="rounded-xl border border-slate-100 bg-slate-50 p-4 hover:border-indigo-300">
                        <p class="font-semibold">{{ $service->title }}</p>
                        <p class="mt-1 text-sm text-indigo-700">{{ $service->priceLabel() }}</p>
                    </a>
                @empty
                    <p class="text-sm text-slate-600">Aucun service publié.</p>
                @endforelse
            </div>
        </section>

        @if ($supplier->portfolioItems->isNotEmpty())
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Réalisations</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($supplier->portfolioItems as $item)
                        <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                            <p class="font-semibold">{{ $item->title }}</p>
                            @if ($item->description) <p class="mt-1 text-sm text-slate-600">{{ $item->description }}</p> @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </section>

    <aside class="space-y-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Avis clients</h2>
            @forelse ($supplier->reviews as $review)
                <div class="mt-3 border-t border-slate-100 pt-3 first:border-0 first:pt-0">
                    <p class="text-sm">★ {{ $review->rating }}/5 — {{ $review->comment }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $review->client->name }}</p>
                </div>
            @empty
                <p class="mt-2 text-sm text-slate-600">Aucun avis publié.</p>
            @endforelse
        </div>

        <x-alert type="info" title="Confidentialité">
            Les zones d’intervention sont publiées, mais pas les coordonnées GPS précises.
        </x-alert>
    </aside>
</div>
