<x-layout title="Espace fournisseur — ServiceHub">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Mon espace fournisseur</h1>
            <p class="mt-2 text-sm text-slate-600">{{ $profile->business_name }}</p>
        </div>
        <a href="{{ route('services.create') }}" class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Nouveau service</a>
    </div>

    @if (! $profile->isPubliclyVisible())
        <x-alert type="warning" title="Profil en attente" class="mb-6">
            Votre profil n’est pas encore publié. Vous ne pouvez pas soumettre de services tant que l’administration ne l’a pas validé.
        </x-alert>
    @endif

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $services->count() }}</p>
            <p class="text-sm text-slate-600">Services déclarés</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $requests->count() }}</p>
            <p class="text-sm text-slate-600">Demandes reçues</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $unreadCount }}</p>
            <p class="text-sm text-slate-600">Notifications non lues</p>
        </div>
    </div>

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-lg font-semibold">Mes services</h2>
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Gérer</a>
        </div>
        <div class="mt-4 space-y-3">
            @forelse ($services as $service)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <div>
                        <p class="font-semibold">{{ $service->title }}</p>
                        <p class="text-xs text-slate-500">{{ $service->category?->name }} · {{ $service->priceLabel() }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold">{{ ucfirst($service->status) }}</span>
                        @if (in_array($service->status, [\App\Models\Service::STATUS_DRAFT, \App\Models\Service::STATUS_REJECTED], true))
                            <form method="POST" action="{{ route('services.submit', $service) }}">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-indigo-600 hover:underline">Soumettre</button>
                            </form>
                        @endif
                        <a href="{{ route('services.edit', $service) }}" class="text-sm font-semibold text-indigo-600 hover:underline">Modifier</a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-600">Aucun service déclaré.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold">Demandes reçues</h2>
        <div class="mt-4 space-y-3">
            @forelse ($requests as $request)
                <a href="{{ route('requests.show', $request) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 hover:border-indigo-300">
                    <div>
                        <p class="font-semibold">{{ $request->title }}</p>
                        <p class="text-xs text-slate-500">{{ $request->client->name }} · {{ $request->created_at->format('d/m/Y') }}</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ \App\Models\ServiceRequest::label($request->status) }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-600">Aucune demande reçue.</p>
            @endforelse
        </div>
    </section>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <a href="{{ route('quotes.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-300">
            <h3 class="font-semibold">Mes devis</h3>
            <p class="mt-1 text-sm text-slate-600">{{ $invitations->count() }} devis en attente de réponse client.</p>
        </a>
        <a href="{{ route('suppliers.edit') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-300">
            <h3 class="font-semibold">Profil et zones</h3>
            <p class="mt-1 text-sm text-slate-600">Mettre à jour vos catégories et zones d’intervention.</p>
        </a>
    </div>
</x-layout>
