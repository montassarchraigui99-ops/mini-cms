<x-layout title="Nouvelle demande — ServiceHub">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold">Nouvelle demande de service</h1>
        <p class="mt-2 text-sm text-slate-600">Décrivez votre besoin et sélectionnez les fournisseurs à inviter à répondre.</p>

        @if ($errors->any())
            <x-alert type="error" title="Vérifiez vos informations" class="mt-4">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="POST" action="{{ route('requests.store') }}" class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label for="category_id" class="mb-1 block text-sm font-medium">Catégorie</label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Choisir une catégorie</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="service_id" class="mb-1 block text-sm font-medium">Service concerné (facultatif)</label>
                <select id="service_id" name="service_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Aucun service précis</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="title" class="mb-1 block text-sm font-medium">Titre</label>
                <input id="title" name="title" type="text" maxlength="150" required value="{{ old('title') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="5" minlength="20" maxlength="5000" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <div>
                <label for="desired_date" class="mb-1 block text-sm font-medium">Date souhaitée (facultative)</label>
                <input id="desired_date" name="desired_date" type="date" value="{{ old('desired_date') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <fieldset>
                <legend class="mb-2 text-sm font-medium">Fournisseurs invités</legend>
                <div class="space-y-2">
                    @forelse ($suppliers as $supplier)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}" @checked(in_array($supplier->id, old('supplier_ids', []))) class="rounded border-slate-300">
                            <span>{{ $supplier->supplierProfile?->business_name ?? $supplier->name }} · {{ $supplier->city }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-slate-600">Aucun fournisseur vérifié n’est disponible pour le moment.</p>
                    @endforelse
                </div>
            </fieldset>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Publier la demande</button>
                <a href="{{ route('requests.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold hover:bg-slate-50">Annuler</a>
            </div>
        </form>
    </div>
</x-layout>
