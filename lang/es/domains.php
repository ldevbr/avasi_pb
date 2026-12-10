<?php

return [
    'navigation' => 'Dominios',
    'title' => 'Dominios de :site',
    'fields' => [
        'hostname' => 'Dominio',
        'role' => 'Función',
        'status' => 'Estado',
        'verified_at' => 'Verificado el',
    ],
    'placeholders' => [
        'hostname' => 'www.tutienda.com',
    ],
    'role_helper' => 'Un alias muestra el mismo sitio; una redirección envía al visitante al dominio principal (301).',
    'kinds' => [
        'temporary' => 'Subdominio temporal',
        'custom' => 'Dominio propio',
    ],
    'roles' => [
        'primary' => 'Principal',
        'alias' => 'Alias',
        'redirect' => 'Redirección 301',
    ],
    'statuses' => [
        'pending' => 'Esperando DNS',
        'verified' => 'Verificado',
        'active' => 'Activo',
        'failing' => 'Con fallas',
    ],
    'errors' => [
        'dns_not_pointing' => 'El DNS de este dominio no apunta a la plataforma.',
        'ploi_tenant_failed' => 'No fue posible configurar el dominio en el servidor. Lo intentaremos de nuevo automáticamente.',
        'ploi_certificate_failed' => 'No fue posible solicitar el certificado SSL. Lo intentaremos de nuevo automáticamente.',
        'ploi_certificate_timeout' => 'El certificado SSL no se emitió a tiempo. Revisa el DNS y usa "Verificar ahora" para pedirlo de nuevo.',
    ],
    'validation' => [
        'invalid' => 'Ingresa un dominio válido, como www.tutienda.com.',
        'platform' => 'Este dominio pertenece a la plataforma y no se puede usar.',
        'taken' => 'Este dominio ya está en uso.',
    ],
    'instructions' => [
        'cname' => 'En el proveedor de DNS del dominio, crea un registro CNAME que apunte a :target.',
        'apex' => 'Para el dominio raíz (sin www), usa un registro ALIAS o ANAME a :target.',
        'apex_ips' => 'Para el dominio raíz (sin www), usa un registro ALIAS o ANAME a :target, o un registro A a :ips.',
        'then' => 'Luego haz clic en "Verificar ahora"; la verificación también se hace sola cada 5 minutos.',
    ],
    'actions' => [
        'add' => 'Agregar dominio',
        'add_submit' => 'Agregar',
        'verify' => 'Verificar ahora',
        'make_primary' => 'Hacer principal',
        'make_primary_heading' => 'Hacer dominio principal',
        'make_primary_description' => 'Este dominio pasa a ser la dirección principal del sitio, y el principal actual pasa a ser alias.',
        'remove' => 'Quitar',
        'remove_heading' => 'Quitar dominio',
        'remove_description' => 'El dominio dejará de mostrar este sitio. Esta acción no se puede deshacer.',
    ],
    'notifications' => [
        'added' => 'Dominio agregado.',
        'added_body' => 'Configura el DNS y haz clic en "Verificar ahora".',
        'verified' => 'Dominio verificado y activo.',
        'still_failing' => 'El DNS todavía no apunta a la plataforma.',
        'made_primary' => 'Dominio principal actualizado.',
        'removed' => 'Dominio quitado.',
    ],
];
