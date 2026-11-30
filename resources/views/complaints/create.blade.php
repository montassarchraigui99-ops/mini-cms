<x-layout title="Nouvelle réclamation — ServiceHub">
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Déposer une réclamation</h1>
        <p class="mt-2 text-sm text-slate-600">Votre réclamation sera transmise à l’administration. Vous pouvez la lier à l’une de vos demandes.</p>

        @if ($errors->any())
            <x-alert type="error" title="Vérifiez votre réclamation" class="mt-4">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="POST" action="{{ route('complaints.store') }}" class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label for="request_id" class="mb-1 block text-sm font-medium">Demande concernée (facultative)</label>
                <select id="request_id" name="request_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Aucune demande précise</option>
                    @foreach ($requests as $request)
                        <option value="{{ $request->id }}" @selected(old('request_id') == $request->id)>{{ $request->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="subject" class="mb-1 block text-sm font-medium">Objet</label>
                <input id="subject" name="subject" type="text" maxlength="150" required value="{{ old('subject') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="6" minlength="20" maxlength="5000" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer la réclamation</button>
                <a href="{{ route('complaints.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold hover:bg-slate-50">Annuler</a>
            </div>
        </form>
    </div>
</x-layout>
