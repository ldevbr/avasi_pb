<?php

return [
    'names' => [
        'Administrator' => 'Administrador',
        'User' => 'Usuario',
        'Customer' => 'Cliente',
    ],
    'resource' => [
        'label' => 'Perfil',
        'plural' => 'Perfiles',
        'navigation' => 'Perfiles de acceso',
        'fields' => [
            'name' => 'Nombre',
            'permissions' => 'Permisos',
            'created_at' => 'Creado el',
        ],
        'actions' => [
            'create' => 'Nuevo perfil',
            'edit' => 'Editar',
            'delete' => 'Eliminar',
            'delete_heading' => 'Eliminar perfil de acceso',
            'delete_description' => '¿Está seguro de que desea eliminar este perfil de acceso? Esta acción no se puede deshacer.',
        ],
        'delete_blocked' => [
            'structural' => 'Este perfil no se puede eliminar porque es un perfil estructural del sistema.',
            'in_use_title' => 'Este registro no se puede eliminar porque tiene información relacionada.',
            'in_use_body' => 'Hay usuarios vinculados a este perfil de acceso. Elimine ese vínculo antes de eliminarlo.',
        ],
    ],
];
