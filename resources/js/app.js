import './bootstrap';
// v0.43 ships the official stylesheet as dist/chat.css.
import '@n8n/chat/dist/chat.css';
import { createChat } from '@n8n/chat';

const chatTarget = document.querySelector('#n8n-chat');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

if (chatTarget && csrfToken) {
    createChat({
        webhookUrl: '/chat/voipcom',
        webhookConfig: {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        },
        target: chatTarget,
        mode: 'window',
        showWelcomeScreen: false,
        loadPreviousSession: false,
        chatInputKey: 'chatInput',
        chatSessionKey: 'sessionId',
        defaultLanguage: 'en',
        initialMessages: [
            '¡Hola! Soy el asistente comercial de VOIPCOM.NET. 👋',
            'Cuéntame qué necesitas sobre call centers, telefonía VoIP o automatización con IA.',
        ],
        i18n: {
            en: {
                title: 'VOIPCOM.NET',
                subtitle: 'Soluciones de telefonía, call center e IA',
                footer: 'Tus datos se usan únicamente para atender esta consulta.',
                getStarted: 'Iniciar conversación',
                inputPlaceholder: 'Escribe tu consulta…',
                closeButtonTooltip: 'Cerrar chat',
            },
        },
        metadata: {
            channel: 'voipcom.net',
            locale: 'es-DO',
        },
        allowFileUploads: false,
    });
}
