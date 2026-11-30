<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ServiceHub, la plateforme locale de mise en relation avec des professionnels des services à domicile.">
    <title>{{ $title ?? 'ServiceHub' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <x-navbar />

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (config('site.read_only'))
            <x-alert type="warning" title="Site en lecture seule" class="mb-6">
                Les modifications sont temporairement désactivées.
            </x-alert>
        @endif

        @if (session('success'))
            <x-alert type="success" class="mb-6" role="status">{{ session('success') }}</x-alert>
        @endif

        @if (session('status'))
            <x-alert type="info" class="mb-6" role="status">{{ session('status') }}</x-alert>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white py-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>© {{ now()->year }} ServiceHub — Services de proximité, simples et vérifiés.</p>
            <a href="{{ route('about') }}" class="hover:text-indigo-600">À propos</a>
        </div>
    </footer>

    <x-chatbot />

    @stack('scripts')
</body>
</html>
