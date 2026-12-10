<?php

return [
    'resource' => [
        'label' => 'Sitio',
        'plural' => 'Sitios',
        'navigation' => 'Sitios',
    ],
    'navigation_settings' => 'Configuración',
    'sections' => [
        'details' => [
            'title' => 'Datos del sitio',
            'description' => 'El nombre identifica el sitio en el panel y se muestra mientras está en construcción.',
        ],
    ],
    'fields' => [
        'name' => 'Nombre',
        'primary_domain' => 'Dominio principal',
        'status' => 'Estado',
        'updated_at' => 'Actualizado el',
        'pages' => 'Páginas',
        'contexts' => 'Contexto',
    ],
    'statuses' => [
        'active' => 'Activo',
        'archived' => 'Archivado',
    ],
    'actions' => [
        'create' => 'Nuevo sitio',
        'open' => 'Abrir',
        'domains' => 'Dominios',
        'view_live' => 'Ver en vivo',
        'archive' => 'Archivar',
        'archive_heading' => 'Archivar sitio',
        'archive_description' => 'El sitio sale del aire en todos los dominios. Los datos se conservan.',
        'delete' => 'Eliminar',
        'delete_heading' => 'Eliminar sitio',
        'delete_description' => 'El sitio y todos sus dominios serán eliminados. Esta acción no se puede deshacer.',
        'pages' => 'Páginas y variantes',
        'theme' => 'Tema del sitio',
    ],
    'notifications' => [
        'created' => 'Sitio creado.',
        'archived' => 'Sitio archivado.',
        'deleted' => 'Sitio eliminado.',
    ],
];
