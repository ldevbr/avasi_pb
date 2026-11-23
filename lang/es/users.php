<?php

return [
    'label' => 'Usuario',
    'plural' => 'Usuarios',
    'navigation' => 'Usuarios',
    'fields' => [
        'name' => 'Nombre',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'password_helper' => 'Déjelo en blanco para mantener la contraseña actual.',
        'is_active' => 'Activo',
        'is_active_helper' => 'Los usuarios inactivos no pueden iniciar sesión en el sistema.',
        'roles' => 'Perfiles',
        'created_at' => 'Creado el',
        'updated_at' => 'Actualizado el',
        'new_password' => 'Nueva contraseña',
    ],
    'filters' => [
        'status' => 'Estado',
        'all' => 'Todos',
        'active' => 'Activos',
        'inactive' => 'Inactivos',
        'role' => 'Perfil',
    ],
    'actions' => [
        'create' => 'Nuevo usuario',
        'edit' => 'Editar',
        'activate' => 'Activar',
        'deactivate' => 'Desactivar',
        'reset_password' => 'Restablecer contraseña',
        'delete' => 'Eliminar',
        'delete_heading' => 'Eliminar usuario',
        'delete_description' => '¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.',
    ],
    'notifications' => [
        'activated' => 'Usuario activado correctamente.',
        'deactivated' => 'Usuario desactivado correctamente.',
        'password_reset' => 'Contraseña restablecida correctamente.',
    ],
    'delete_blocked' => [
        'self' => 'No puede eliminar su propio usuario.',
        'last_administrator' => 'Este usuario no se puede eliminar porque es el único Administrador del sistema.',
        'has_relations_title' => 'Este registro no se puede eliminar porque tiene información relacionada.',
        'has_relations_body' => 'Existe historial de actividad o registros vinculados a este usuario. Desactive el usuario en lugar de eliminarlo.',
    ],
    'lockout' => [
        'self_deactivate' => 'No puede desactivar su propio usuario.',
        'last_administrator_deactivate' => 'Este usuario no se puede desactivar porque es el único Administrador activo del sistema.',
        'last_administrator_role' => 'El perfil Administrador no se puede quitar al único Administrador activo del sistema.',
    ],
];
