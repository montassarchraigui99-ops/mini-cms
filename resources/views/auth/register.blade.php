<x-layout title="Inscription — ServiceHub">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold">Rejoindre ServiceHub</h1>
        <p class="mt-2 text-sm text-slate-600">Deux parcours publics : client ou fournisseur. Les comptes administrateurs ne peuvent pas être créés ici.</p>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Je suis client</h2>
                <p class="mt-1 text-sm text-slate-600">Publiez vos demandes et comparez les devis.</p>

                <form method="POST" action="{{ route('register.client.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="client-first-name" class="mb-1 block text-sm font-medium">Prénom</label>
                            <input id="client-first-name" name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-lg border-slate-300">
                            @error('first_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="client-last-name" class="mb-1 block text-sm font-medium">Nom</label>
                            <input id="client-last-name" name="last_name" value="{{ old('last_name') }}" required class="w-full rounded-lg border-slate-300">
                            @error('last_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="client-email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                        <input id="client-email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300">
                        @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="client-phone" class="mb-1 block text-sm font-medium">Téléphone</label>
                            <input id="client-phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-300">
                            @error('phone') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="client-governorate" class="mb-1 block text-sm font-medium">Gouvernorat</label>
                            <input id="client-governorate" name="governorate" value="{{ old('governorate') }}" required class="w-full rounded-lg border-slate-300">
                            @error('governorate') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="client-city" class="mb-1 block text-sm font-medium">Ville</label>
                        <input id="client-city" name="city" value="{{ old('city') }}" required class="w-full rounded-lg border-slate-300">
                        @error('city') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="client-password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                            <input id="client-password" name="password" type="password" required class="w-full rounded-lg border-slate-300">
                            @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="client-password-confirmation" class="mb-1 block text-sm font-medium">Confirmation</label>
                            <input id="client-password-confirmation" name="password_confirmation" type="password" required class="w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" name="consent" value="1" class="mt-1 rounded border-slate-300">
                        <span>J’accepte le traitement de mes données personnelles (RGPD).</span>
                    </label>
                    @error('consent') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Créer mon compte client</button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Je suis fournisseur</h2>
                <p class="mt-1 text-sm text-slate-600">Votre profil sera validé avant toute publication de service.</p>

                <form method="POST" action="{{ route('register.supplier.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="supplier-first-name" class="mb-1 block text-sm font-medium">Prénom</label>
                            <input id="supplier-first-name" name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="supplier-last-name" class="mb-1 block text-sm font-medium">Nom</label>
                            <input id="supplier-last-name" name="last_name" value="{{ old('last_name') }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <div>
                        <label for="supplier-email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                        <input id="supplier-email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300">
                        @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="business-name" class="mb-1 block text-sm font-medium">Nom commercial</label>
                        <input id="business-name" name="business_name" value="{{ old('business_name') }}" required class="w-full rounded-lg border-slate-300">
                        @error('business_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="supplier-description" class="mb-1 block text-sm font-medium">Description de votre activité</label>
                        <textarea id="supplier-description" name="description" rows="3" required class="w-full rounded-lg border-slate-300">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <fieldset class="space-y-2">
                        <legend class="mb-1 text-sm font-medium">Catégories proposées</legend>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($categories as $category)
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" class="rounded border-slate-300" @checked(in_array($category->id, old('category_ids', [])))>
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>
                        @error('category_ids') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        @error('category_ids.*') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </fieldset>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="supplier-phone" class="mb-1 block text-sm font-medium">Téléphone</label>
                            <input id="supplier-phone" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="supplier-governorate" class="mb-1 block text-sm font-medium">Gouvernorat</label>
                            <input id="supplier-governorate" name="governorate" value="{{ old('governorate') }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="supplier-city" class="mb-1 block text-sm font-medium">Ville</label>
                            <input id="supplier-city" name="city" value="{{ old('city') }}" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="supplier-zone" class="mb-1 block text-sm font-medium">Zone</label>
                            <input id="supplier-zone" name="zone" value="{{ old('zone') }}" class="w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <div>
                        <label for="supplier-radius" class="mb-1 block text-sm font-medium">Rayon d’intervention (km)</label>
                        <input id="supplier-radius" name="radius_km" type="number" min="1" max="50" value="{{ old('radius_km', 20) }}" required class="w-full rounded-lg border-slate-300">
                        @error('radius_km') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="supplier-password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                            <input id="supplier-password" name="password" type="password" required class="w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="supplier-password-confirmation" class="mb-1 block text-sm font-medium">Confirmation</label>
                            <input id="supplier-password-confirmation" name="password_confirmation" type="password" required class="w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" name="consent" value="1" class="mt-1 rounded border-slate-300">
                        <span>J’accepte le traitement de mes données personnelles (RGPD).</span>
                    </label>
                    @error('consent') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer ma candidature</button>
                </form>
            </section>
        </div>
    </div>
</x-layout>
