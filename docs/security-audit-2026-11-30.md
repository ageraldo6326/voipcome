# Auditoría de seguridad — 2026-11-30

## Alcance

Revisión del repositorio Laravel, historial Git disponible, cliente del chat, formulario de leads, configuración de webhooks, almacenamiento de secretos, límites de abuso y dependencias PHP/JavaScript. No incluye acceso administrativo a la instancia n8n, al panel de OpenAI, al `.env` del servidor de producción, a Apache ni a la base de datos de n8n.

## Resultado

No se encontraron claves API reales rastreadas por Git ni expuestas al bundle del navegador. `.env` está ignorado y las credenciales del chat se leen desde configuración de servidor. Esto reduce el riesgo de robo desde el código público, pero no demuestra que una clave nunca haya sido copiada fuera de este repositorio.

La auditoría inicial detectó estos riesgos:

1. El webhook del chat podía quedar sin autenticación si usuario o contraseña estaban vacíos.
2. Solo existía un límite por minuto e IP; no había corte global de gasto.
3. El formulario de leads registraba correo, respuesta de n8n y detalles de excepciones.
4. El cliente de chat interpretaba respuestas mediante una cadena de Markdown de terceros con avisos de seguridad transitivos.
5. Composer tenía 43 avisos conocidos en 11 paquetes; npm tenía avisos en la dependencia del widget.
6. Faltaban encabezados HTTP defensivos básicos.

## Controles implementados

- Interruptor inmediato `voipcom-chat:disable` y reactivación explícita.
- Interruptor persistente `N8N_CHAT_ENABLED`.
- Límite global de 250 solicitudes por 24 horas, configurable.
- Límites por IP por minuto/hora y por sesión/hora.
- Longitud recomendada de entrada reducida a 1,000 caracteres.
- Lista cerrada de metadatos; el servidor fija canal e idioma.
- HTTPS obligatorio, redirecciones deshabilitadas y fallo cerrado ante Basic Auth incompleto.
- Cliente de chat propio sin HTML, Markdown, carga de archivos ni historial local.
- Eliminación de correo, cuerpo upstream y detalles de excepciones de los logs.
- HTTPS, firma HMAC/autenticación y límites para el formulario de leads.
- Encabezados CSP mínimos, `nosniff`, anti-iframe, política de referente y permisos.
- Actualización de Laravel, Livewire, Guzzle y componentes Symfony.
- Eliminación completa de `@n8n/chat` y sus 272 dependencias transitivas.

Verificación realizada:

- `composer audit --locked --no-dev`: sin avisos conocidos.
- `npm audit --omit=dev --audit-level=moderate`: cero vulnerabilidades conocidas.
- `php artisan test`: 15 pruebas, 56 aserciones, todas correctas.
- `npm run build`: build de producción correcto.
- Corte de emergencia probado: `enabled → disabled → enabled`.

## Acciones obligatorias fuera del repositorio

1. Proteger el Chat Trigger con Basic Auth o permitir únicamente la IP de salida del servidor Laravel. Una llamada externa directa sin credenciales debe devolver `401` o `403`.
2. Guardar la clave de OpenAI solo como credencial cifrada de n8n, nunca en un nodo, prompt, variable `VITE_*`, JavaScript o workflow exportado.
3. Usar un proyecto OpenAI exclusivo y una clave de cuenta de servicio con vencimiento y rotación.
4. Configurar alertas y un **hard spend limit** mensual en OpenAI. Las alertas no detienen solicitudes.
5. Limitar tokens de salida, iteraciones del agente y herramientas desde n8n.
6. Revisar retención de ejecuciones en n8n; los mensajes pueden quedar almacenados en el historial aunque Laravel no los registre.
7. Ejecutar `n8n audit`, actualizar n8n y revisar nodos comunitarios, Code/Execute Command, webhooks sin protección y permisos de usuarios.
8. En producción usar `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `SESSION_SECURE_COOKIE=true` y permisos restrictivos para `.env`.
9. Configurar `TRUSTED_PROXIES` solo con IP/CIDR reales si existe un proxy. Nunca usar `*` mientras el servidor sea accesible directamente.

## Limitaciones

Ninguna auditoría puede confirmar riesgo cero. Los límites Laravel protegen el endpoint público de este sitio, pero no detienen accesos directos a un webhook n8n expuesto ni el uso de una clave OpenAI robada por otra vía. Por eso el hard spend limit de OpenAI, la protección del webhook y la retención de datos de n8n son capas obligatorias.
