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

    const appendBotContent = (element, text) => {
        const markdownLink = /\[([^\]\r\n]+)\]\(/g;
        let cursor = 0;
        let match;

        while ((match = markdownLink.exec(text)) !== null) {
            const urlStart = markdownLink.lastIndex;
            let nestedParentheses = 0;
            let urlEnd = -1;

            // Locate the Markdown closing parenthesis while allowing balanced
            // parentheses inside the pre-filled WhatsApp message.
            for (let index = urlStart; index < text.length; index += 1) {
                if (text[index] === '\n') {
                    break;
                }

                if (text[index] === '(') {
                    nestedParentheses += 1;
                } else if (text[index] === ')' && nestedParentheses > 0) {
                    nestedParentheses -= 1;
                } else if (text[index] === ')') {
                    urlEnd = index;
                    break;
                }
            }

            if (urlEnd === -1) {
                continue;
            }

            let whatsappUrl = null;

            try {
                whatsappUrl = new URL(text.slice(urlStart, urlEnd));
            } catch {
                whatsappUrl = null;
            }

            // n8n returns the WhatsApp call to action using Markdown. Only turn
            // that known destination into a link; all other content stays text.
            if (whatsappUrl?.origin === 'https://wa.me') {
                element.append(document.createTextNode(text.slice(cursor, match.index)));

                const link = createElement('a', 'voipcom-chat-whatsapp-link', match[1]);
                link.href = whatsappUrl.href;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                element.append(link);

                cursor = urlEnd + 1;
                markdownLink.lastIndex = cursor;
            }
        }

        element.append(document.createTextNode(text.slice(cursor)));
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
    const toggle = createElement('button', 'voipcom-chat-toggle');
    toggle.type = 'button';
    toggle.setAttribute('aria-label', 'Abrir asistente comercial');
    toggle.setAttribute('aria-expanded', 'false');

    const toggleIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    toggleIcon.setAttribute('viewBox', '0 0 24 24');
    toggleIcon.setAttribute('aria-hidden', 'true');
    toggleIcon.classList.add('voipcom-chat-toggle-icon');

    const bubble = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    bubble.setAttribute('d', 'M20 15a4 4 0 0 1-4 4H9l-5 3v-5.5A4 4 0 0 1 3 14V8a4 4 0 0 1 4-4h9a4 4 0 0 1 4 4v7Z');
    bubble.setAttribute('fill', 'none');
    bubble.setAttribute('stroke', 'currentColor');
    bubble.setAttribute('stroke-width', '1.8');
    bubble.setAttribute('stroke-linecap', 'round');
    bubble.setAttribute('stroke-linejoin', 'round');

    const dots = [8, 12, 16].map((position) => {
        const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
        dot.setAttribute('cx', String(position));
        dot.setAttribute('cy', '11.5');
        dot.setAttribute('r', '1');
        dot.setAttribute('fill', 'currentColor');

        return dot;
    });

    toggleIcon.append(bubble, ...dots);
    toggle.append(toggleIcon);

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
        const message = createElement('p', `voipcom-chat-message voipcom-chat-message-${sender}`);

        if (sender === 'bot') {
            appendBotContent(message, text);
        } else {
            message.textContent = text;
        }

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

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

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
