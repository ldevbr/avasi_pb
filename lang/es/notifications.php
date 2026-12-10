<?php

return [
    'channels' => [
        'database' => 'Campana del panel',
        'webpush' => 'Push en el dispositivo',
        'mail' => 'Correo electrónico',
    ],
    'types' => [
        'announcement' => [
            'label' => 'Comunicados',
            'description' => 'Avisos enviados por la administración.',
        ],
        'domain_verified' => [
            'label' => 'Dominio verificado',
            'description' => 'Cuando un dominio propio empieza a apuntar a la plataforma.',
        ],
        'domain_failing' => [
            'label' => 'Dominio con problemas',
            'description' => 'Cuando el DNS de un dominio propio no apunta a la plataforma.',
        ],
        'system_test' => [
            'label' => 'Prueba del sistema',
            'description' => 'Notificación de diagnóstico enviada por el comando de prueba.',
        ],
        'lead_received' => [
            'label' => 'Nuevo lead',
            'description' => 'Cuando un formulario recibe un envío aceptado.',
        ],
        'lead_integration_failed' => [
            'label' => 'Falla en la integración del lead',
            'description' => 'Cuando el webhook de un formulario falla tras los intentos.',
        ],
        'creatives_search_completed' => [
            'label' => 'Búsqueda de creativos completada',
            'description' => 'Cuando termina una búsqueda en la biblioteca de anuncios.',
        ],
        'domain_provisioning_failed' => [
            'label' => 'Certificado de dominio no emitido',
            'description' => 'Cuando un dominio propio verificado no recibe el certificado SSL a tiempo.',
        ],
    ],
    'domain' => [
        'verified' => [
            'title' => 'Dominio activo',
            'body' => ':hostname ya está en línea en el sitio :site.',
        ],
        'failing' => [
            'title' => 'Problema de DNS del dominio',
            'body' => ':hostname no apunta a la plataforma. Revisa el DNS del sitio :site.',
        ],
        'view' => 'Ver dominios',
        'provisioning_failed' => [
            'title' => 'Certificado SSL no emitido',
            'body' => 'El dominio :hostname del sitio :site aún no tiene certificado SSL. Revisa el DNS y usa "Verificar ahora".',
        ],
    ],
    'test' => [
        'title' => 'Notificación de prueba',
        'body' => 'Enviada por el comando notifications:test el :sent_at.',
        'open' => 'Abrir panel',
    ],
    'push' => [
        'not_configured' => 'Las notificaciones push no están configuradas.',
        'default_body' => 'Toque para abrir.',
        'title' => 'Notificaciones en este dispositivo',
        'active_badge' => 'Activas',
        'devices_registered' => 'Dispositivos registrados:',
        'enable' => 'Activar notificaciones en este dispositivo',
        'disable' => 'Desactivar en este dispositivo',
        'states' => [
            'unsupported' => 'Este navegador no admite notificaciones push.',
            'ios-install' => 'Para recibir notificaciones en iPhone/iPad: 1. Abra el menú Compartir. 2. Toque "Añadir a pantalla de inicio". 3. Abra :app desde el icono creado. 4. Active las notificaciones.',
            'not-configured' => 'Las notificaciones push aún no se configuraron en este servidor.',
            'denied' => 'Las notificaciones están bloqueadas en este navegador. Para recibirlas, permita las notificaciones del sitio en la configuración del navegador.',
            'default' => 'Reciba avisos de :app incluso con el panel cerrado.',
            'granted' => 'Permiso concedido, pero este dispositivo aún no está suscrito.',
            'active' => 'Activas en este dispositivo.',
        ],
        'errors' => [
            'check' => 'No se pudo comprobar las notificaciones de este dispositivo.',
            'enable' => 'No se pudo activar las notificaciones. Inténtelo de nuevo.',
            'disable' => 'No se pudo desactivar las notificaciones. Inténtelo de nuevo.',
        ],
        'device' => [
            'browser' => 'Navegador',
            'device' => 'dispositivo',
            'label' => ':browser en :platform',
        ],
    ],
    'commands' => [
        'user_not_found' => 'Usuario no encontrado: :email',
        'user' => 'Usuario',
        'inactive' => 'INACTIVO',
        'vapid' => 'Claves VAPID',
        'vapid_ok' => 'configuradas',
        'vapid_missing' => 'NO configuradas (VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY)',
        'needs_https' => 'push exige HTTPS',
        'queue' => 'Cola',
        'devices' => 'Dispositivos suscritos',
        'device' => 'Dispositivo',
        'service' => 'Servicio',
        'subscribed_at' => 'Suscrito el',
        'last_push' => 'Último push entregado',
        'never' => 'nunca',
        'sent_to_bell' => 'Notificación enviada a la campana.',
        'push_after_command' => 'Push enviado a :count dispositivo(s) al terminar el comando, por el mismo camino que las notificaciones reales. Ejecute con --sync para ver la respuesta de cada dispositivo.',
        'delivered' => '#:id: entregado al servicio de push (HTTP :status).',
        'expired' => '#:id: suscripción expirada (HTTP :status), eliminada; active de nuevo en ese dispositivo.',
        'failed' => '#:id: falló (HTTP :status): :reason',
        'error' => '#:id: error al enviar: :message',
        'reason' => [
            'vapid' => 'Push NO enviado: faltan las claves VAPID en .env (ejecute webpush:vapid y config:clear).',
            'inactive' => 'Push NO enviado: usuario inactivo.',
            'no_device' => 'Push NO enviado: ningún dispositivo suscrito. En el navegador del usuario: menú de usuario, "Activar notificaciones en este dispositivo".',
            'default' => 'Push NO enviado.',
        ],
        'waiting' => 'Jobs en espera en la cola "default" (reintentos)',
        'failed_jobs' => 'Reintentos de push que fallaron',
        'user_devices' => 'Dispositivos del usuario',
        'no_devices' => 'Ningún dispositivo suscrito: este usuario nunca activó las notificaciones en su dispositivo.',
        'last_bell' => 'Últimas notificaciones en la campana',
        'no_bell' => 'Ninguna notificación en la campana en el período.',
        'when' => 'Cuándo',
        'title' => 'Título',
        'read' => 'Leída',
        'error_label' => 'Error',
        'verdict' => [
            'vapid' => 'Push desactivado: faltan las claves VAPID en este servidor (webpush:vapid --write y config:clear).',
            'inactive' => 'Usuario inactivo: nunca recibe push.',
            'no_device' => 'El usuario debe activar las notificaciones en su propio dispositivo (menú de usuario, "Activar notificaciones en este dispositivo").',
            'no_bell' => 'Nada llegó a la campana: compruebe que este usuario es destinatario y que no realizó la acción.',
            'ok' => 'Todo bien: el último push se entregó al servicio de push después de la última notificación. Si no apareció en el dispositivo, revise los permisos de notificación del navegador/sistema.',
            'rejected' => 'La campana recibió, pero el servicio de push no aceptó el envío después. Ejecute `notifications:test :email --sync` para ver la respuesta de cada dispositivo.',
            'queue_stuck' => 'Los reintentos están detenidos o fallando en la cola (revise Horizon).',
        ],
    ],
    'lead' => [
        'received' => [
            'title' => 'Nuevo lead en :form',
            'body' => ':lead envió el formulario :form.',
        ],
        'integration_failed' => [
            'title' => 'Falla en el webhook de :form',
            'body' => 'El lead :lead no se entregó al webhook. Puedes reenviarlo en la pantalla de Leads.',
        ],
        'view' => 'Ver leads',
    ],
    'creatives' => [
        'search_completed' => [
            'title' => 'Búsqueda ":term" completada',
            'body' => ':new nuevos, :known ya conocidos.',
        ],
        'view' => 'Ver creativos',
    ],
];
