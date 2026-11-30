<x-layout title="Envoyer un devis — ServiceHub">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold">Envoyer un devis</h1>
        <p class="mt-2 text-sm text-slate-600">Demande : {{ $request->title }}</p>

        @if ($errors->any())
            <x-alert type="error" title="Vérifiez votre devis" class="mt-4">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="POST" action="{{ route('quotes.store', $request) }}" class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="price" class="mb-1 block text-sm font-medium">Prix (TND)</label>
                <input id="price" name="price" type="number" min="1" max="999999.99" step="0.01" required value="{{ old('price') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium">Description de la prestation</label>
                <textarea id="description" name="description" rows="5" minlength="10" maxlength="5000" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="duration_days" class="mb-1 block text-sm font-medium">Durée (jours)</label>
                    <input id="duration_days" name="duration_days" type="number" min="1" max="365" value="{{ old('duration_days') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="available_from" class="mb-1 block text-sm font-medium">Disponible à partir du</label>
                    <input id="available_from" name="available_from" type="date" value="{{ old('available_from') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="valid_until" class="mb-1 block text-sm font-medium">Valable jusqu’au</label>
                    <input id="valid_until" name="valid_until" type="date" required value="{{ old('valid_until') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer le devis</button>
                <a href="{{ route('requests.show', $request) }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold hover:bg-slate-50">Annuler</a>
            </div>
        </form>
    </div>
</x-layout>
