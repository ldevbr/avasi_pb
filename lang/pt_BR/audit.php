<?php

return [
    'navigation' => 'Auditoria',
    'title' => 'Auditoria',
    'subheading' => 'Histórico de alterações administrativas: usuários, perfis, permissões, arquivos, avisos e configurações.',
    'system' => 'Sistema',
    'file_changed' => 'alterado',
    'columns' => [
        'date' => 'Data/hora',
        'user' => 'Usuário',
        'entity' => 'Entidade',
        'action' => 'Ação',
        'changes' => 'Alterações',
    ],
    'filters' => [
        'period' => 'Período',
        'user' => 'Usuário',
        'entity' => 'Tipo de entidade',
        'from' => 'De',
        'until' => 'Até',
    ],
    'empty' => [
        'heading' => 'Nenhuma alteração registrada.',
        'description' => 'As alterações administrativas aparecerão aqui.',
    ],
    'log_names' => [
        'user' => 'Usuário',
        'role' => 'Perfil de acesso',
        'permission' => 'Permissão',
        'file' => 'Arquivo',
        'folder' => 'Pasta',
        'announcement' => 'Aviso',
        'settings' => 'Configurações',
    ],
    'events' => [
        'created' => 'Criado',
        'updated' => 'Atualizado',
        'deleted' => 'Removido',
        'restored' => 'Restaurado',
        'activated' => 'Ativado',
        'deactivated' => 'Desativado',
        'uploaded' => 'Arquivo enviado',
        'renamed' => 'Renomeado',
        'moved' => 'Movido',
        'sent' => 'Aviso enviado',
        'force-deleted' => 'Excluído definitivamente',
    ],
];
