<x-layout title="Services — ServiceHub">
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Services de proximité</h1>
        <p class="mt-2 text-slate-600">Découvrez les offres validées par l’administration et proposez une demande de devis.</p>
    </div>

    <form method="GET" action="{{ route('catalog.index') }}" id="catalog-filters" class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="q" class="mb-1 block text-sm font-medium">Recherche</label>
                <input id="q" name="q" type="text" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Mots-clés…" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="category" class="mb-1 block text-sm font-medium">Catégorie</label>
                <select id="category" name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? null) === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="gouvernorat" class="mb-1 block text-sm font-medium">Gouvernorat</label>
                <input id="gouvernorat" name="gouvernorat" type="text" maxlength="100" value="{{ $filters['gouvernorat'] ?? '' }}" placeholder="Ex. Tunis" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="ville" class="mb-1 block text-sm font-medium">Ville</label>
                <input id="ville" name="ville" type="text" maxlength="100" value="{{ $filters['ville'] ?? '' }}" placeholder="Ex. Tunis Centre" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-end gap-3">
            <div>
                <label for="sort" class="mb-1 block text-sm font-medium">Trier par</label>
                <select id="sort" name="sort" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="recent" @selected(($filters['sort'] ?? 'recent') === 'recent')>Plus récents</option>
                    <option value="price" @selected(($filters['sort'] ?? null) === 'price')>Prix croissant</option>
                    <option value="rating" @selected(($filters['sort'] ?? null) === 'rating')>Meilleures notes</option>
                </select>
            </div>
            <input type="hidden" name="latitude" id="catalog-latitude" value="{{ $filters['latitude'] ?? '' }}">
            <input type="hidden" name="longitude" id="catalog-longitude" value="{{ $filters['longitude'] ?? '' }}">
            <button type="button" id="catalog-near-me" class="rounded-lg border border-indigo-300 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Autour de moi</button>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filtrer</button>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600">Réinitialiser</a>
        </div>

        @if ($locationSource === 'coordinates')
            <p class="mt-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700" role="status">Résultats rapprochés selon votre position.</p>
        @elseif ($locationSource === 'coordinates-no-match')
            <p class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700" role="status">Aucun fournisseur dans ce rayon. Essayez le filtre par ville.</p>
        @elseif ($locationSource === 'city')
            <p class="mt-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700" role="status">Résultats filtrés par ville ou gouvernorat.</p>
        @endif
    </form>

    @if ($services->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">
            <p class="font-semibold">Aucun service ne correspond à ces filtres.</p>
            <p class="mt-2 text-sm text-slate-600">Essayez d’élargir votre recherche ou de retirer un filtre.</p>
        </div>
    @else
        <p class="mb-4 text-sm text-slate-600">{{ $services->total() }} service(s) trouvé(s).</p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <x-service-card :service="$service" />
            @endforeach
        </div>

        <div class="mt-8">{{ $services->links() }}</div>
    @endif

    @push('scripts')
        <script>
            document.getElementById('catalog-near-me')?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    return;
                }

                navigator.geolocation.getCurrentPosition((position) => {
                    document.getElementById('catalog-latitude').value = position.coords.latitude;
                    document.getElementById('catalog-longitude').value = position.coords.longitude;
                    document.getElementById('catalog-filters').submit();
                });
            });
        </script>
    @endpush
</x-layout>
