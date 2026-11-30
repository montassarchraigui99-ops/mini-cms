<x-layout title="Réclamation {{ $complaint->subject }} — Administration ServiceHub">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">{{ $complaint->subject }}</h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Déposée par {{ $complaint->client->name }} le {{ $complaint->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($complaint->status) }}</span>
            </div>

            @if ($complaint->request)
                <p class="mt-4 text-sm text-slate-600">
                    Demande associée :
                    <a href="{{ route('requests.show', $complaint->request) }}" class="font-semibold text-indigo-600 hover:underline">{{ $complaint->request->title }}</a>
                </p>
            @endif

            <p class="mt-5 whitespace-pre-line text-sm text-slate-700">{{ $complaint->description }}</p>

            @if ($complaint->decision)
                <div class="mt-5 rounded-lg bg-emerald-50 p-4">
                    <p class="text-sm font-semibold text-emerald-800">Décision</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-emerald-800">{{ $complaint->decision }}</p>
                    @if ($complaint->admin)
                        <p class="mt-2 text-xs text-emerald-700">Traité par {{ $complaint->admin->name }}</p>
                    @endif
                </div>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Traiter la réclamation</h2>

            @if ($errors->any())
                <x-alert type="error" title="Vérifiez votre réponse" class="mt-4">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium">Statut</label>
                    <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (\App\Models\Complaint::STATUSES as $status)
                            <option value="{{ $status }}" @selected(old('status', $complaint->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="decision" class="mb-1 block text-sm font-medium">Décision</label>
                    <textarea id="decision" name="decision" rows="5" maxlength="5000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('decision', $complaint->decision) }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Obligatoire lorsque le statut est « Résolu » ou « Clôturé ».</p>
                </div>

                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Enregistrer la décision</button>
            </form>
        </section>

        <a href="{{ route('admin.complaints.index') }}" class="inline-block text-sm font-semibold text-indigo-600 hover:underline">← Toutes les réclamations</a>
    </div>
</x-layout>
