<x-layout title="Espace client — ServiceHub">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Mon espace client</h1>
            <p class="mt-2 text-sm text-slate-600">Suivez vos demandes, devis et prestations.</p>
        </div>
        <a href="{{ route('requests.create') }}" class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Nouvelle demande</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $requests->count() }}</p>
            <p class="text-sm text-slate-600">Demandes récentes</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $pendingQuotes->count() }}</p>
            <p class="text-sm text-slate-600">Devis à comparer</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600">{{ $favoritesCount }}</p>
            <p class="text-sm text-slate-600">Fournisseurs favoris</p>
        </div>
    </div>

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-lg font-semibold">Mes demandes</h2>
            <a href="{{ route('requests.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Tout voir</a>
        </div>

        <div class="mt-4 space-y-3">
            @forelse ($requests as $request)
                <a href="{{ route('requests.show', $request) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 hover:border-indigo-300">
                    <div>
                        <p class="font-semibold">{{ $request->title }}</p>
                        <p class="text-xs text-slate-500">{{ $request->category?->name }} · {{ $request->created_at->format('d/m/Y') }}</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ \App\Models\ServiceRequest::label($request->status) }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-600">Aucune demande pour le moment.</p>
            @endforelse
        </div>
    </section>

    @if ($pendingQuotes->isNotEmpty())
        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Devis reçus</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($pendingQuotes as $quote)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="font-semibold">{{ $quote->supplier->supplierProfile?->business_name }}</p>
                        <p class="mt-1 text-sm text-indigo-700">{{ $quote->priceLabel() }} · {{ $quote->request->title }}</p>
                        <a href="{{ route('requests.show', $quote->request) }}" class="mt-2 inline-block text-sm font-semibold text-indigo-600 hover:underline">Comparer →</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-layout>
