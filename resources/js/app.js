import './bootstrap';

const chatTarget = document.querySelector('#n8n-chat');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

if (chatTarget && csrfToken) {
    const createElement = (tag, className, text) => {
        const element = document.createElement(tag);
        element.className = className;

        if (text !== undefined) {
            element.textContent = text;
        }

        return element;
    };

    const randomSessionId = () => {
        if (typeof crypto.randomUUID === 'function') {
            return crypto.randomUUID();
        }

        const bytes = new Uint8Array(16);
        crypto.getRandomValues(bytes);

        return Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');
    };

    const sessionId = randomSessionId();
    const toggle = createElement('button', 'voipcom-chat-toggle', 'IA');
    toggle.type = 'button';
    toggle.setAttribute('aria-label', 'Abrir asistente comercial');
    toggle.setAttribute('aria-expanded', 'false');

    const panel = createElement('section', 'voipcom-chat-panel');
    panel.hidden = true;
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', 'Asistente comercial de VOIPCOM.NET');

    const header = createElement('header', 'voipcom-chat-header');
    const heading = createElement('div', 'voipcom-chat-heading');
    heading.append(
        createElement('strong', '', 'VOIPCOM.NET'),
        createElement('span', '', 'Soluciones de telefonía, call center e IA'),
    );
    const close = createElement('button', 'voipcom-chat-close', '×');
    close.type = 'button';
    close.setAttribute('aria-label', 'Cerrar chat');
    header.append(heading, close);

    const messages = createElement('div', 'voipcom-chat-messages');
    messages.setAttribute('aria-live', 'polite');
    messages.setAttribute('aria-relevant', 'additions');

    const appendMessage = (text, sender) => {
        const message = createElement('p', `voipcom-chat-message voipcom-chat-message-${sender}`, text);
        messages.append(message);
        messages.scrollTop = messages.scrollHeight;
    };

    appendMessage('¡Hola! Soy el asistente comercial de VOIPCOM.NET. 👋', 'bot');
    appendMessage('Cuéntame qué necesitas sobre call centers, telefonía VoIP o automatización con IA.', 'bot');

    const form = createElement('form', 'voipcom-chat-form');
    const input = createElement('textarea', 'voipcom-chat-input');
    input.name = 'chatInput';
    input.maxLength = 1000;
    input.rows = 2;
    input.required = true;
    input.placeholder = 'Escribe tu consulta…';
    input.setAttribute('aria-label', 'Mensaje');
    const send = createElement('button', 'voipcom-chat-send', 'Enviar');
    send.type = 'submit';
    form.append(input, send);

    const footer = createElement(
        'p',
        'voipcom-chat-footer',
        'No compartas contraseñas, datos bancarios ni información sensible.',
    );
    panel.append(header, messages, form, footer);
    chatTarget.append(panel, toggle);

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.hidden = open;

        if (open) {
            input.focus();
        }
    };

    toggle.addEventListener('click', () => setOpen(true));
    close.addEventListener('click', () => setOpen(false));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = input.value.trim();
        if (message === '' || send.disabled) {
            return;
        }

        appendMessage(message, 'user');
        input.value = '';
        input.disabled = true;
        send.disabled = true;

        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 25000);

        try {
            const response = await fetch('/chat/voipcom', {
                method: 'POST',
                credentials: 'same-origin',
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    action: 'sendMessage',
                    sessionId,
                    chatInput: message,
                    metadata: {
                        channel: 'voipcom.net',
                        locale: 'es-DO',
                    },
                }),
            });

            const body = await response.json().catch(() => ({}));
            const output = [body.output, body.text, body.message]
                .find((value) => typeof value === 'string' && value.trim() !== '');

            appendMessage(output ?? 'No pude responder en este momento. Inténtalo más tarde.', 'bot');
        } catch {
            appendMessage('No pude conectar con el asistente. Inténtalo de nuevo.', 'bot');
        } finally {
            window.clearTimeout(timeout);
            input.disabled = false;
            send.disabled = false;
            input.focus();
        }
    });
}
