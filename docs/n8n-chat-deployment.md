# Asistente comercial n8n

El navegador usa un cliente mínimo propio que envía sus solicitudes solamente a `POST /chat/voipcom`. Las respuestas se insertan como texto, nunca como HTML o Markdown. Laravel valida `action`, `sessionId`, `chatInput` y una lista cerrada de metadatos, aplica límites por IP, sesión y volumen global, y reenvía el JSON al Chat Trigger mediante HTTPS sin seguir redirecciones. La recuperación de conversaciones anteriores está desactivada; la memoria dentro de la conversación actual depende de que el workflow de n8n use `sessionId` en su nodo de memoria.

## Configuración privada del servidor

Configurar en el `.env` del servidor (no en variables `VITE_*`):

```dotenv
N8N_CHAT_ENABLED=true
N8N_CHAT_WEBHOOK_URL="https://n8n.example.com/webhook/id/chat"
N8N_CHAT_USERNAME=
N8N_CHAT_PASSWORD=
N8N_CHAT_CONNECT_TIMEOUT=5
N8N_CHAT_TIMEOUT=20
N8N_CHAT_MESSAGE_MAX_LENGTH=1000
N8N_CHAT_RESPONSE_MAX_LENGTH=10000
N8N_CHAT_RATE_LIMIT_PER_MINUTE=5
N8N_CHAT_RATE_LIMIT_PER_HOUR=30
N8N_CHAT_SESSION_LIMIT_PER_HOUR=20
N8N_CHAT_GLOBAL_LIMIT_PER_DAY=250
```

`N8N_CHAT_GLOBAL_LIMIT_PER_DAY` es un cortacircuito de solicitudes, no un contador exacto de tokens o dólares. El límite usa el `CACHE_STORE` de Laravel; en varias instancias debe usarse un almacén compartido como Redis o base de datos.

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

## Corte de emergencia y control de gasto

El corte inmediato no requiere editar código ni reconstruir assets:

```shell
php artisan voipcom-chat:disable
php artisan voipcom-chat:status
```

Las solicitudes nuevas reciben `503` antes de llegar a n8n. Para reactivar:

```shell
php artisan voipcom-chat:enable
```

Como segundo interruptor persistente se puede establecer `N8N_CHAT_ENABLED=false` y ejecutar `php artisan config:cache`.

En el proyecto exclusivo de OpenAI usado por n8n, configurar un **hard spend limit** mensual y alertas previas. Una alerta sola no corta tráfico. En el nodo del modelo limitar también `max_output_tokens`/`max_completion_tokens`, el número de iteraciones del agente y las herramientas disponibles.

Para minimizar datos almacenados en una instancia n8n dedicada a este chat, evaluar:

```dotenv
EXECUTIONS_DATA_SAVE_ON_SUCCESS=none
EXECUTIONS_DATA_SAVE_ON_PROGRESS=false
EXECUTIONS_DATA_PRUNE=true
EXECUTIONS_DATA_MAX_AGE=168
```

Conservar ejecuciones fallidas solo si son necesarias para soporte y evitar registrar el texto del chat en nodos de log.

## Lista de verificación previa al despliegue

- Confirmar que el workflow está activo y el Chat Trigger usa la URL de producción.
- Confirmar que la memoria de n8n toma el campo `sessionId`.
- Confirmar que la respuesta contiene `output`, `text` o `message` según el protocolo del widget.
- Configurar y comprobar la protección contra acceso directo al webhook.
- Crear una clave de cuenta de servicio para un proyecto OpenAI exclusivo, con vencimiento y rotación.
- Configurar alertas y un hard spend limit en ese proyecto OpenAI.
- Limitar tokens de salida e iteraciones en el workflow de n8n.
- Configurar `TRUSTED_PROXIES` y verificar la IP observada por Laravel.
- Ejecutar `n8n audit` y revisar webhooks sin protección, nodos riesgosos y versión de la instancia.
- Ejecutar `php artisan test` y `npm run build`.
- Probar escritorio y móvil en staging mediante HTTPS.
- Verificar el enlace «Continuar por WhatsApp» sin enviar el mensaje.
