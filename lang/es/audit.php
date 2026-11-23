<?php

return [
    'navigation' => 'Auditoría',
    'title' => 'Auditoría',
    'subheading' => 'Historial de cambios administrativos: usuarios, roles, permisos, archivos, avisos y configuraciones.',
    'system' => 'Sistema',
    'file_changed' => 'modificado',
    'columns' => [
        'date' => 'Fecha/hora',
        'user' => 'Usuario',
        'entity' => 'Entidad',
        'action' => 'Acción',
        'changes' => 'Cambios',
    ],
    'filters' => [
        'period' => 'Período',
        'user' => 'Usuario',
        'entity' => 'Tipo de entidad',
        'from' => 'Desde',
        'until' => 'Hasta',
    ],
    'empty' => [
        'heading' => 'Ningún cambio registrado.',
        'description' => 'Los cambios administrativos aparecerán aquí.',
    ],
    'log_names' => [
        'user' => 'Usuario',
        'role' => 'Rol',
        'permission' => 'Permiso',
        'file' => 'Archivo',
        'folder' => 'Carpeta',
        'announcement' => 'Aviso',
        'settings' => 'Configuraciones',
    ],
    'events' => [
        'created' => 'Creado',
        'updated' => 'Actualizado',
        'deleted' => 'Eliminado',
        'restored' => 'Restaurado',
        'activated' => 'Activado',
        'deactivated' => 'Desactivado',
        'uploaded' => 'Subido',
        'renamed' => 'Renombrado',
        'moved' => 'Movido',
        'sent' => 'Enviado',
        'force-deleted' => 'Eliminado definitivamente',
    ],
];
