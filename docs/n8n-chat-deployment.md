# Asistente comercial n8n

El navegador usa el widget oficial `@n8n/chat` en modo ventana y envía sus solicitudes solamente a `POST /chat/voipcom`. Laravel valida `action`, `sessionId`, `chatInput` y `metadata`, aplica un límite por IP y reenvía el JSON al Chat Trigger mediante HTTPS. La recuperación de conversaciones anteriores está desactivada; la memoria dentro de la conversación actual depende de que el workflow de n8n use `sessionId` en su nodo de memoria.

## Configuración privada del servidor

Configurar en el `.env` del servidor (no en variables `VITE_*`):

```dotenv
N8N_CHAT_WEBHOOK_URL="https://n8n.example.com/webhook/id/chat"
N8N_CHAT_USERNAME=
N8N_CHAT_PASSWORD=
N8N_CHAT_CONNECT_TIMEOUT=5
N8N_CHAT_TIMEOUT=20
N8N_CHAT_MESSAGE_MAX_LENGTH=2000
N8N_CHAT_RATE_LIMIT_PER_MINUTE=10
```

Si Laravel está detrás de EasyPanel, Cloudflare, Nginx u otro balanceador, establecer `TRUSTED_PROXIES` con las IP o rangos CIDR reales, separados por coma. No usar `*` salvo que toda conexión directa al contenedor esté bloqueada por la red. Esto permite que el rate limit se aplique a la IP del visitante y no a la del proxy.

Después de configurar producción:

```shell
php artisan config:cache
php artisan route:cache
npm ci
npm run build
```

## Proteger el Chat Trigger antes de publicar

La prueba local usa temporalmente el webhook sin autenticación. Antes de publicar se debe elegir una de estas dos opciones:

1. En la versión de n8n que lo permita, abrir el nodo Chat Trigger, seleccionar autenticación Basic Auth, crear una credencial exclusiva y guardar el mismo usuario/contraseña en `N8N_CHAT_USERNAME` y `N8N_CHAT_PASSWORD` del servidor Laravel.
2. Si el Chat Trigger no ofrece Basic Auth, restringir la ruta exacta del webhook en el proxy de n8n. El proxy debe aceptar únicamente la red/IP de salida del servidor web y rechazar accesos públicos directos. Como alternativa, puede exigir Basic Auth e inyectar o validar esas credenciales antes de reenviar a n8n.

Verificar desde una red externa que una llamada directa a `N8N_CHAT_WEBHOOK_URL` sin autorización devuelve `401` o `403`, mientras `POST /chat/voipcom` continúa funcionando. Esta comprobación queda pendiente hasta habilitar la protección; no debe publicarse el widget con el webhook directo todavía accesible.

Las claves de OpenAI y demás credenciales del agente permanecen exclusivamente en n8n. La aplicación no registra el contenido del chat de forma explícita.

## Lista de verificación previa al despliegue

- Confirmar que el workflow está activo y el Chat Trigger usa la URL de producción.
- Confirmar que la memoria de n8n toma el campo `sessionId`.
- Confirmar que la respuesta contiene `output`, `text` o `message` según el protocolo del widget.
- Configurar y comprobar la protección contra acceso directo al webhook.
- Configurar `TRUSTED_PROXIES` y verificar la IP observada por Laravel.
- Ejecutar `php artisan test` y `npm run build`.
- Probar escritorio y móvil en staging mediante HTTPS.
- Verificar el enlace «Continuar por WhatsApp» sin enviar el mensaje.
