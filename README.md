# WatiUsi - WhatsApp Mass Messaging (PHP + MySQL)

Proyecto base para gestión de contactos, creación de campañas, envío mediante WhatsApp Cloud API y un inbox similar a WhatsApp Web.

IMPORTANTE: No incluyo credenciales reales. Configura variables de entorno o usa el archivo src/config.php (fuera de public_html si es posible).

Características incluidas:
- Gestión de usuarios (login básico).
- Carga masiva de contactos vía CSV.
- Plantillas (guardadas localmente) y uso de plantillas aprobadas por Meta.
- Creación de campañas y cola de envío para evitar spikes y reducir riesgo de spam.
- Webhook para recibir mensajes entrantes y guardarlos.
- Inbox tipo WhatsApp Web: lista de conversaciones + chat (usa polling simple).
- Worker (cron) para procesar la cola y enviar mensajes con limit por minuto.

Requisitos
- PHP 7.4+ with PDO MySQL
- MySQL
- HTTPS (SSL)
- Cron job para worker.php (cada minuto)

Variables de entorno / config
- WB_ACCESS_TOKEN - token de la WhatsApp Cloud API
- WB_PHONE_NUMBER_ID - phone_number_id
- WB_VERIFY_TOKEN - token que configuras para Webhook
- DB_HOST, DB_NAME, DB_USER, DB_PASS

Instalación rápida
1. Crear base de datos y ejecutar sql/schema.sql
2. Subir archivos a public_html (carpeta `public` como raíz web), mover `src/config.php.example` a `src/config.php` fuera de docroot o usar variables de entorno.
3. Crear un usuario admin con scripts/create_admin.php o insertar manualmente.
4. Configurar webhook en Facebook Developers apuntando a https://TU_DOMINIO/webhook.php
5. Programar cron: php /home/<user>/public_html/worker/worker.php

Licencia: MIT
