<x-layout title="Mon profil — ServiceHub">
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Mon profil</h1>
            <p class="mt-1 text-sm text-slate-600">Modifier vos informations personnelles et vos données RGPD.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PATCH')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Nom affiché</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-slate-300">
                    @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-slate-300">
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="mb-1 block text-sm font-medium">Prénom</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="last_name" class="mb-1 block text-sm font-medium">Nom</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="w-full rounded-lg border-slate-300">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="phone" class="mb-1 block text-sm font-medium">Téléphone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="governorate" class="mb-1 block text-sm font-medium">Gouvernorat</label>
                    <input id="governorate" name="governorate" value="{{ old('governorate', $user->governorate) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="city" class="mb-1 block text-sm font-medium">Ville</label>
                    <input id="city" name="city" value="{{ old('city', $user->city) }}" class="w-full rounded-lg border-slate-300">
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Enregistrer</button>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PATCH')
            <h2 class="text-lg font-semibold">Changer le mot de passe</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="current_password" class="mb-1 block text-sm font-medium">Mot de passe actuel</label>
                    <input id="current_password" name="current_password" type="password" required class="w-full rounded-lg border-slate-300">
                    @error('current_password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password" required class="w-full rounded-lg border-slate-300">
                    @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirmation</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-lg border-slate-300">
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Modifier le mot de passe</button>
        </form>

        <div class="flex flex-wrap gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <a href="{{ route('profile.export') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Exporter mes données (JSON)</a>

            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte ?');">
                @csrf
                @method('DELETE')
                <input type="password" name="current_password" placeholder="Mot de passe actuel" required class="rounded-lg border-slate-300">
                @error('current_password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Supprimer mon compte</button>
            </form>
        </div>
    </div>
</x-layout>
