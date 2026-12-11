<?php

return [
    'groups' => [
        'delivery_profiles' => 'Perfiles de entrega',
        'users' => 'Acceso — Usuarios',
        'roles' => 'Acceso — Perfiles',
        'permissions' => 'Acceso — Permisos',
        'audit' => 'Auditoría',
        'files' => 'Archivos',
        'announcements' => 'Comunicados',
        'settings' => 'Configuración',
        'system' => 'Sistema',
        'catalog' => 'Catálogo de componentes',
        'sites' => 'Sitios',
        'domains' => 'Dominios',
        'pages' => 'Páginas',
        'themes' => 'Temas',
        'components' => 'Componentes',
        'menus' => 'Menús',
        'forms' => 'Formularios',
        'leads' => 'Leads',
        'contexts' => 'Contextos',
        'creatives' => 'Creativos',
    ],
    'items' => [
        'delivery_profiles.view' => [
            'label' => 'Ver perfiles de entrega',
            'description' => 'Permite consultar los perfiles de la cuenta.',
        ],
        'delivery_profiles.create' => [
            'label' => 'Crear perfiles de entrega',
            'description' => 'Permite crear perfiles en la cuenta.',
        ],
        'delivery_profiles.update' => [
            'label' => 'Editar perfiles de entrega',
            'description' => 'Permite editar perfiles de la cuenta.',
        ],
        'delivery_profiles.delete' => [
            'label' => 'Eliminar perfiles de entrega',
            'description' => 'Permite eliminar perfiles de la cuenta; las páginas y dominios que los usan dejan de usarlos.',
        ],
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
        'catalog.review' => [
            'label' => 'Revisar Componentes',
            'description' => 'Permite aprobar o rechazar los componentes generados antes de que lleguen a la tienda.',
        ],
        'sites.view' => [
            'label' => 'Ver Sitios',
            'description' => 'Permite consultar los sitios de la cuenta.',
        ],
        'sites.create' => [
            'label' => 'Crear Sitios',
            'description' => 'Permite crear nuevos sitios.',
        ],
        'sites.update' => [
            'label' => 'Editar Sitios',
            'description' => 'Permite cambiar los datos y la configuración de un sitio.',
        ],
        'sites.delete' => [
            'label' => 'Eliminar Sitios',
            'description' => 'Permite archivar y eliminar sitios.',
        ],
        'domains.view' => [
            'label' => 'Ver Dominios',
            'description' => 'Permite consultar los dominios de los sitios.',
        ],
        'domains.create' => [
            'label' => 'Agregar Dominios',
            'description' => 'Permite agregar dominios propios a los sitios.',
        ],
        'domains.update' => [
            'label' => 'Editar Dominios',
            'description' => 'Permite verificar dominios y definir el dominio principal.',
        ],
        'domains.delete' => [
            'label' => 'Quitar Dominios',
            'description' => 'Permite quitar dominios propios de un sitio.',
        ],
        'pages.view' => [
            'label' => 'Ver Páginas',
            'description' => 'Permite consultar las páginas de los sitios y abrir el editor.',
        ],
        'pages.create' => [
            'label' => 'Crear Páginas',
            'description' => 'Permite crear y duplicar páginas.',
        ],
        'pages.update' => [
            'label' => 'Editar Páginas',
            'description' => 'Permite editar bloques, SEO y configuración de las páginas.',
        ],
        'pages.delete' => [
            'label' => 'Eliminar Páginas',
            'description' => 'Permite eliminar páginas.',
        ],
        'pages.publish' => [
            'label' => 'Publicar Páginas',
            'description' => 'Permite publicar, programar y despublicar páginas.',
        ],
        'themes.view' => [
            'label' => 'Ver Temas',
            'description' => 'Permite consultar el tema de los sitios.',
        ],
        'themes.update' => [
            'label' => 'Editar Temas',
            'description' => 'Permite cambiar colores, fuentes y formas del tema de los sitios.',
        ],
        'components.view' => [
            'label' => 'Ver Componentes',
            'description' => 'Permite consultar la tienda de componentes y los guardados de la cuenta.',
        ],
        'components.create' => [
            'label' => 'Guardar Componentes',
            'description' => 'Permite guardar bloques como componentes de la cuenta.',
        ],
        'components.delete' => [
            'label' => 'Eliminar Componentes',
            'description' => 'Permite eliminar componentes guardados de la cuenta.',
        ],
        'menus.view' => [
            'label' => 'Ver Menús',
            'description' => 'Permite consultar los menús de los sitios.',
        ],
        'menus.create' => [
            'label' => 'Crear Menús',
            'description' => 'Permite crear y duplicar menús.',
        ],
        'menus.update' => [
            'label' => 'Editar Menús',
            'description' => 'Permite cambiar los elementos de los menús.',
        ],
        'menus.delete' => [
            'label' => 'Eliminar Menús',
            'description' => 'Permite eliminar menús.',
        ],
        'forms.view' => [
            'label' => 'Ver Formularios',
            'description' => 'Permite consultar los formularios de los sitios.',
        ],
        'forms.create' => [
            'label' => 'Crear Formularios',
            'description' => 'Permite crear y duplicar formularios.',
        ],
        'forms.update' => [
            'label' => 'Editar Formularios',
            'description' => 'Permite cambiar campos, reglas e integraciones de los formularios.',
        ],
        'forms.delete' => [
            'label' => 'Eliminar Formularios',
            'description' => 'Permite eliminar formularios.',
        ],
        'leads.view' => [
            'label' => 'Ver Leads',
            'description' => 'Permite consultar los envíos de los formularios.',
        ],
        'leads.update' => [
            'label' => 'Gestionar Leads',
            'description' => 'Permite aceptar leads bloqueados, agregar etiquetas y reenviar integraciones.',
        ],
        'leads.export' => [
            'label' => 'Exportar Leads',
            'description' => 'Permite exportar leads en CSV.',
        ],
        'leads.delete' => [
            'label' => 'Eliminar Leads',
            'description' => 'Permite eliminar leads (protección de datos).',
        ],
        'contexts.view' => [
            'label' => 'Ver Contextos',
            'description' => 'Permite consultar los contextos y sus datos.',
        ],
        'contexts.create' => [
            'label' => 'Crear Contextos',
            'description' => 'Permite crear contextos y agregarles datos.',
        ],
        'contexts.update' => [
            'label' => 'Editar Contextos',
            'description' => 'Permite cambiar contextos y sus datos.',
        ],
        'contexts.delete' => [
            'label' => 'Eliminar Contextos',
            'description' => 'Permite eliminar contextos y sus datos.',
        ],
        'creatives.view' => [
            'label' => 'Ver Creativos',
            'description' => 'Permite consultar los creativos catalogados.',
        ],
        'creatives.create' => [
            'label' => 'Crear Creativos',
            'description' => 'Permite catalogar creativos manualmente.',
        ],
        'creatives.update' => [
            'label' => 'Editar Creativos',
            'description' => 'Permite clasificar, marcar como referencia y vincular creativos.',
        ],
        'creatives.delete' => [
            'label' => 'Descartar Creativos',
            'description' => 'Permite descartar y restaurar creativos.',
        ],
        'creatives.sync' => [
            'label' => 'Buscar Creativos',
            'description' => 'Permite buscar en la biblioteca de anuncios y sincronizar la cuenta.',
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
