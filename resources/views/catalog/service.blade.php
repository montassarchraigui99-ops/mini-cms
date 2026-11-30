<x-layout title="{{ $service->title }} — ServiceHub">
    <nav class="mb-5 text-sm text-slate-500">
        <a href="{{ route('catalog.index') }}" class="hover:text-indigo-600">Services</a>
        <span class="mx-2">/</span>
        <span>{{ $service->category?->name }}</span>
    </nav>

    <div class="grid gap-6 lg:grid-cols-3">
        <article class="lg:col-span-2 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($service->image_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($service->image_path) }}" alt="{{ $service->title }}" class="h-64 w-full rounded-xl object-cover">
            @endif

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $service->category?->name }}</p>
                <h1 class="mt-2 text-3xl font-bold">{{ $service->title }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ $service->priceLabel() }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold">Description</h2>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $service->description }}</p>
            </div>

            <section>
                <h2 class="text-lg font-semibold">Avis clients</h2>
                @forelse ($service->reviews as $review)
                    <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-sm">★ {{ $review->rating }}/5 — {{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $review->client->name }}</p>
                    </div>
                @empty
                    <p class="mt-2 text-sm text-slate-600">Aucun avis publié pour le moment.</p>
                @endforelse
            </section>
        </article>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Fournisseur vérifié</h2>
                <p class="mt-3 font-semibold">{{ $service->supplier->supplierProfile?->business_name }}</p>
                <p class="text-sm text-slate-600">{{ $service->supplier->city }}</p>
                @if ($service->supplier->supplierProfile?->rating_avg > 0)
                    <p class="mt-2 text-sm text-amber-600">★ {{ number_format((float) $service->supplier->supplierProfile->rating_avg, 1) }} ({{ $service->supplier->supplierProfile->reviews_count }} avis)</p>
                @endif

                <a href="{{ route('suppliers.show', $service->supplier) }}" class="mt-4 inline-block text-sm font-semibold text-indigo-600 hover:underline">Voir le profil →</a>

                <div class="mt-5 border-t border-slate-100 pt-5">
                    @auth
                        @if (auth()->user()->isClient())
                            <a href="{{ route('requests.create', ['service' => $service->id]) }}" class="block rounded-lg bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700">Demander ce service</a>

                            @if ($favoriteId !== null)
                                <form method="POST" action="{{ route('favorites.destroy', $favoriteId) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mt-3 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Retirer des favoris</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('favorites.store', $service->supplier) }}">
                                    @csrf
                                    <button type="submit" class="mt-3 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ajouter aux favoris</button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block rounded-lg bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700">Connectez-vous pour demander ce service</a>
                    @endauth
                </div>
            </div>

            <x-alert type="info" title="Localisation">
                Les coordonnées du fournisseur ne sont pas publiées. La mise en relation utilise uniquement les zones d’intervention déclarées.
            </x-alert>
        </aside>
    </div>
</x-layout>
