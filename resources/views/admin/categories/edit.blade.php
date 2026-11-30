<x-layout title="Modifier la catégorie — Administration ServiceHub">
    <div class="mx-auto max-w-xl">
        <h1 class="text-2xl font-bold">Modifier la catégorie</h1>
        <p class="mt-1 text-sm text-slate-600">{{ $category->name }}</p>

        @if ($errors->any())
            <x-alert type="error" title="Vérifiez vos informations" class="mt-4">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="mb-1 block text-sm font-medium">Nom</label>
                <input id="name" name="name" type="text" maxlength="100" required value="{{ old('name', $category->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
            </div>

            <div>
                <label for="parent_id" class="mb-1 block text-sm font-medium">Catégorie parente</label>
                <select id="parent_id" name="parent_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Aucune</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded border-slate-300">
                Catégorie active
            </label>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Enregistrer</button>
                <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Annuler</a>
            </div>
        </form>
    </div>
</x-layout>
