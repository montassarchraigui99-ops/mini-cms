<x-layout title="Réinitialisation du mot de passe — ServiceHub">
    <div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold">Nouveau mot de passe</h1>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="w-full rounded-lg border-slate-300">
                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Nouveau mot de passe</label>
                <input id="password" name="password" type="password" required class="w-full rounded-lg border-slate-300">
                @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password-confirmation" class="mb-1 block text-sm font-medium">Confirmation</label>
                <input id="password-confirmation" name="password_confirmation" type="password" required class="w-full rounded-lg border-slate-300">
            </div>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Réinitialiser</button>
        </form>
    </div>
</x-layout>
