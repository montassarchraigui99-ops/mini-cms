<x-layout title="Publier un avis — ServiceHub">
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Publier un avis</h1>
        <p class="mt-2 text-sm text-slate-600">
            @if ($request->service)
                Prestation : {{ $request->service->title }}
            @else
                Demande : {{ $request->title }}
            @endif
        </p>

        @if ($errors->any())
            <x-alert type="error" title="Vérifiez votre avis" class="mt-4">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="POST" action="{{ route('reviews.store', $request) }}" class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <fieldset>
                <legend class="mb-2 text-sm font-medium">Note</legend>
                <div class="flex flex-wrap gap-3">
                    @foreach ([1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5] as $value => $label)
                        <label class="flex items-center gap-1 text-sm">
                            <input type="radio" name="rating" value="{{ $value }}" @checked(old('rating') == $value) required class="border-slate-300">
                            {{ $label }}/5
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label for="comment" class="mb-1 block text-sm font-medium">Commentaire</label>
                <textarea id="comment" name="comment" rows="6" minlength="10" maxlength="1000" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('comment') }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Publier mon avis</button>
                <a href="{{ route('requests.show', $request) }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold hover:bg-slate-50">Annuler</a>
            </div>
        </form>
    </div>
</x-layout>
