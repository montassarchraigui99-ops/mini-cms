<x-layout title="Mot de passe oublié — ServiceHub">
    <div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold">Mot de passe oublié</h1>
        <p class="mt-2 text-sm text-slate-600">Nous vous enverrons un lien de réinitialisation.</p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300">
                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer le lien</button>
        </form>

        <p class="mt-5 text-sm"><a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Retour à la connexion</a></p>
    </div>
</x-layout>
