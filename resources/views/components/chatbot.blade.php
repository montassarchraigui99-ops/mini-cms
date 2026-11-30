@php
    $suggestions = [
        'Quels services sont disponibles ?',
        'Comment demander un devis ?',
        'Comment fonctionne la géolocalisation ?',
    ];
@endphp

<div
    id="chatbot"
    data-endpoint="{{ route('chatbot.message') }}"
    class="fixed bottom-4 right-4 z-50 flex flex-col items-end gap-3 print:hidden"
>
    <section
        id="chatbot-panel"
        hidden
        aria-label="Assistant ServiceHub"
        class="flex h-[28rem] max-h-[70vh] w-[calc(100vw-2rem)] max-w-sm flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl sm:w-96"
    >
        <header class="flex items-start justify-between gap-3 border-b border-slate-200 bg-indigo-600 px-4 py-3 text-white">
            <div>
                <h2 class="text-sm font-semibold">Assistant ServiceHub</h2>
                <p class="mt-0.5 text-xs text-indigo-100">Réponses vérifiées, sans invention</p>
            </div>
            <button
                id="chatbot-close"
                type="button"
                aria-label="Fermer le chatbot"
                class="rounded-lg p-1 text-indigo-100 hover:bg-indigo-500 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
            >
                <span aria-hidden="true">✕</span>
            </button>
        </header>

        <div id="chatbot-messages" class="flex-1 space-y-3 overflow-y-auto bg-slate-50 p-4" aria-live="polite" aria-atomic="false">
            <div class="max-w-[90%] rounded-2xl bg-white px-3 py-2 text-sm text-slate-700 shadow-sm ring-1 ring-slate-200">
                <p class="whitespace-pre-line">Bonjour ! Je réponds uniquement à partir des informations de ServiceHub. Posez votre question ou choisissez une suggestion.</p>
            </div>
        </div>

        <div id="chatbot-suggestions" class="flex flex-wrap gap-2 border-t border-slate-200 px-4 py-2">
            @foreach ($suggestions as $suggestion)
                <button
                    type="button"
                    data-question="{{ $suggestion }}"
                    class="rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500"
                >{{ $suggestion }}</button>
            @endforeach
        </div>

        <form id="chatbot-form" class="border-t border-slate-200 p-3">
            <div class="flex gap-2">
                <label class="sr-only" for="chatbot-input">Votre question</label>
                <input
                    id="chatbot-input"
                    name="message"
                    type="text"
                    maxlength="500"
                    required
                    autocomplete="off"
                    placeholder="Posez votre question…"
                    class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                >
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 disabled:opacity-60"
                >Envoyer</button>
            </div>
            <p id="chatbot-error" role="alert" hidden class="mt-2 text-xs text-red-600"></p>
        </form>
    </section>

    <button
        id="chatbot-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="chatbot-panel"
        aria-label="Ouvrir l’assistant ServiceHub"
        class="grid h-14 w-14 place-items-center rounded-full bg-indigo-600 text-2xl font-bold text-white shadow-lg hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-300"
    >
        <span aria-hidden="true">?</span>
    </button>
</div>
