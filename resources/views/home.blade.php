<x-layout title="ServiceHub — Services de proximité">
    <section class="rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-sky-700 px-6 py-12 text-white sm:px-10 sm:py-16">
        <div class="max-w-3xl">
            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-indigo-200">Services locaux vérifiés</p>
            <h1 class="text-3xl font-bold leading-tight sm:text-5xl">Le bon professionnel, près de chez vous.</h1>
            <p class="mt-4 max-w-2xl text-base text-indigo-100 sm:text-lg">
                Plombiers, mécaniciens, électriciens et autres artisans : comparez les devis, échangez en toute sécurité et publiez votre avis après la prestation.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('catalog.index') }}" class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">Explorer les services</a>
                <a href="{{ route('register') }}" class="rounded-lg border border-white/40 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10">Devenir fournisseur</a>
            </div>
        </div>
    </section>

    <section class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Services validés', 'value' => $servicesCount],
            ['label' => 'Fournisseurs agréés', 'value' => $suppliersCount],
            ['label' => 'Catégories', 'value' => $categoriesCount],
            ['label' => 'Avis publiés', 'value' => $reviewsCount],
        ] as $statistic)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
                <p class="text-2xl font-bold text-indigo-600">{{ $statistic['value'] }}</p>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">{{ $statistic['label'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">Catégories populaires</h2>
                <p class="mt-1 text-sm text-slate-600">Trouvez rapidement le service dont vous avez besoin.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Tout voir</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                    <h3 class="font-semibold">{{ $category->name }}</h3>
                    <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $category->description }}</p>
                    <p class="mt-3 text-xs font-semibold text-indigo-600">{{ $category->services_count }} service(s)</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-5">
            <h2 class="text-2xl font-bold">Services recommandés</h2>
            <p class="mt-1 text-sm text-slate-600">Seuls les services validés par l’administration sont visibles publiquement.</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($featuredServices as $service)
                <x-service-card :service="$service" />
            @empty
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">Aucun service validé n’est publié pour le moment.</p>
            @endforelse
        </div>
    </section>
</x-layout>
