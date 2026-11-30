const root = document.getElementById('chatbot');

if (root) {
    const panel = document.getElementById('chatbot-panel');
    const toggle = document.getElementById('chatbot-toggle');
    const close = document.getElementById('chatbot-close');
    const messages = document.getElementById('chatbot-messages');
    const suggestions = document.getElementById('chatbot-suggestions');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const error = document.getElementById('chatbot-error');
    const submit = form.querySelector('button[type="submit"]');
    const endpoint = root.dataset.endpoint;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let busy = false;

    const safeUrl = (value) => {
        if (typeof value !== 'string' || value === '') {
            return null;
        }

        try {
            const url = new URL(value, window.location.origin);

            return url.origin === window.location.origin ? url.href : null;
        } catch {
            return null;
        }
    };

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Fermer l’assistant ServiceHub' : 'Ouvrir l’assistant ServiceHub');

        if (open) {
            input.focus();
        }
    };

    const appendMessage = (text, sender, links = []) => {
        const bubble = document.createElement('div');
        bubble.className = sender === 'user'
            ? 'ml-auto max-w-[85%] rounded-2xl bg-indigo-600 px-3 py-2 text-sm text-white'
            : 'max-w-[90%] rounded-2xl bg-white px-3 py-2 text-sm text-slate-700 shadow-sm ring-1 ring-slate-200';

        const paragraph = document.createElement('p');
        paragraph.className = 'whitespace-pre-line';
        paragraph.textContent = text;
        bubble.append(paragraph);

        if (Array.isArray(links) && links.length > 0) {
            const list = document.createElement('div');
            list.className = 'mt-2 flex flex-wrap gap-2';

            links.forEach((link) => {
                const href = safeUrl(link?.url);

                if (!href) {
                    return;
                }

                const anchor = document.createElement('a');
                anchor.href = href;
                anchor.textContent = typeof link.label === 'string' ? link.label : 'Ouvrir la page';
                anchor.className = 'text-xs font-semibold text-indigo-700 underline decoration-indigo-300 underline-offset-2';
                list.append(anchor);
            });

            if (list.childElementCount > 0) {
                bubble.append(list);
            }
        }

        messages.append(bubble);
        messages.scrollTop = messages.scrollHeight;
    };

    const renderSuggestions = (items) => {
        suggestions.replaceChildren();

        if (!Array.isArray(items)) {
            return;
        }

        items.slice(0, 3).forEach((question) => {
            if (typeof question !== 'string') {
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.question = question;
            button.textContent = question;
            button.className = 'rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500';
            suggestions.append(button);
        });
    };

    const showError = (text) => {
        error.textContent = text;
        error.hidden = false;
    };

    const ask = async (question) => {
        const trimmed = question.trim();

        if (busy || trimmed === '') {
            return;
        }

        error.hidden = true;
        appendMessage(trimmed, 'user');
        input.value = '';
        busy = true;
        submit.disabled = true;

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message: trimmed }),
            });

            if (response.status === 429) {
                appendMessage('Trop de messages envoyés. Réessayez dans une minute.', 'assistant');
                return;
            }

            const data = await response.json();

            if (!response.ok) {
                const validationMessage = data?.errors?.message?.[0];
                showError(validationMessage ?? 'Votre question est invalide.');
                return;
            }

            appendMessage(data.reply ?? 'Je ne peux pas répondre à cette question.', 'assistant', data.links);
            renderSuggestions(data.suggestions);
        } catch {
            showError('Le service est momentanément indisponible. Réessayez plus tard.');
        } finally {
            busy = false;
            submit.disabled = false;
            input.focus();
        }
    };

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    close.addEventListener('click', () => {
        setOpen(false);
        toggle.focus();
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        ask(input.value);
    });
    suggestions.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-question]');

        if (button) {
            ask(button.dataset.question);
        }
    });
}
