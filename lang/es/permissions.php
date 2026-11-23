<?php

return [
    'groups' => [
        'users' => 'Acceso — Usuarios',
        'roles' => 'Acceso — Perfiles',
        'permissions' => 'Acceso — Permisos',
        'audit' => 'Auditoría',
        'files' => 'Archivos',
        'announcements' => 'Comunicados',
        'settings' => 'Configuración',
        'system' => 'Sistema',
    ],
    'items' => [
        'users.view' => [
            'label' => 'Ver Usuarios',
            'description' => 'Permite consultar la lista y los datos de los usuarios.',
        ],
        'users.create' => [
            'label' => 'Crear Usuarios',
            'description' => 'Permite crear nuevos usuarios.',
        ],
        'users.update' => [
            'label' => 'Editar Usuarios',
            'description' => 'Permite cambiar el nombre y el correo de un usuario ya registrado.',
        ],
        'users.activate' => [
            'label' => 'Activar Usuarios',
            'description' => 'Permite reactivar un usuario desactivado.',
        ],
        'users.deactivate' => [
            'label' => 'Desactivar Usuarios',
            'description' => 'Permite desactivar un usuario, impidiéndole entrar al sistema.',
        ],
        'users.reset-password' => [
            'label' => 'Restablecer Contraseña de Usuarios',
            'description' => 'Permite definir una nueva contraseña para otro usuario.',
        ],
        'users.manage-roles' => [
            'label' => 'Gestionar Perfiles de los Usuarios',
            'description' => 'Permite elegir qué perfiles tiene cada usuario.',
        ],
        'users.delete' => [
            'label' => 'Eliminar Usuarios',
            'description' => 'Permite eliminar un usuario que no tenga historial en el sistema.',
        ],
        'roles.view' => [
            'label' => 'Ver Perfiles',
            'description' => 'Permite consultar los perfiles y sus permisos.',
        ],
        'roles.create' => [
            'label' => 'Crear Perfiles',
            'description' => 'Permite crear nuevos perfiles.',
        ],
        'roles.update' => [
            'label' => 'Editar Perfiles',
            'description' => 'Permite cambiar el nombre de un perfil.',
        ],
        'roles.delete' => [
            'label' => 'Eliminar Perfiles',
            'description' => 'Permite eliminar un perfil que no sea estructural ni esté en uso.',
        ],
        'roles.manage-permissions' => [
            'label' => 'Gestionar Permisos de los Perfiles',
            'description' => 'Permite elegir qué permisos concede cada perfil.',
        ],
        'permissions.view' => [
            'label' => 'Ver Permisos',
            'description' => 'Permite consultar el catálogo de permisos del sistema.',
        ],
        'audit.view' => [
            'label' => 'Ver Auditoría',
            'description' => 'Permite consultar el registro de actividades realizadas en el sistema.',
        ],
        'files.view' => [
            'label' => 'Ver Archivos',
            'description' => 'Permite navegar por las carpetas, ver y descargar archivos.',
        ],
        'files.upload' => [
            'label' => 'Subir Archivos',
            'description' => 'Permite subir nuevos archivos.',
        ],
        'files.update' => [
            'label' => 'Editar Archivos',
            'description' => 'Permite renombrar y mover archivos.',
        ],
        'files.manage-folders' => [
            'label' => 'Gestionar Carpetas',
            'description' => 'Permite crear, renombrar y mover carpetas.',
        ],
        'files.delete' => [
            'label' => 'Eliminar Archivos',
            'description' => 'Permite enviar archivos y carpetas a la papelera.',
        ],
        'files.restore' => [
            'label' => 'Restaurar Archivos',
            'description' => 'Permite restaurar elementos de la papelera.',
        ],
        'files.force-delete' => [
            'label' => 'Eliminar Archivos Definitivamente',
            'description' => 'Permite eliminar definitivamente elementos de la papelera, sin posibilidad de recuperación.',
        ],
        'announcements.view' => [
            'label' => 'Ver Comunicados',
            'description' => 'Permite consultar los comunicados enviados.',
        ],
        'announcements.send' => [
            'label' => 'Enviar Comunicados',
            'description' => 'Permite enviar comunicados a los usuarios.',
        ],
        'settings.system.view' => [
            'label' => 'Ver Configuración del Sistema',
            'description' => 'Permite abrir la página de configuración del sistema.',
        ],
        'settings.system.update' => [
            'label' => 'Cambiar Configuración del Sistema',
            'description' => 'Permite guardar cambios en la configuración del sistema.',
        ],
        'system.horizon' => [
            'label' => 'Acceder a Horizon',
            'description' => 'Permite supervisar y gestionar las colas de procesamiento mediante Horizon.',
        ],
        'system.access-during-maintenance' => [
            'label' => 'Acceder Durante el Mantenimiento',
            'description' => 'Permite usar el panel mientras el sistema está en modo de mantenimiento.',
        ],
    ],
    'resource' => [
        'label' => 'Permiso',
        'plural' => 'Permisos',
        'navigation' => 'Permisos',
        'fields' => [
            'permission' => 'Permiso',
            'module' => 'Módulo',
            'roles' => 'Perfiles asociados',
        ],
    ],
];
