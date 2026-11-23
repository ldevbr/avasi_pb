<?php

return [
    'navigation' => 'Auditoria',
    'title' => 'Auditoria',
    'subheading' => 'Histórico de alterações administrativas: usuários, perfis, permissões, arquivos, avisos e configurações.',
    'system' => 'Sistema',
    'columns' => [
        'date' => 'Data/hora',
        'user' => 'Usuário',
        'entity' => 'Entidade',
        'action' => 'Ação',
        'summary' => 'Resumo',
        'changes' => 'Alterações',
    ],
    'filters' => [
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
        'uploaded' => 'Enviado',
        'renamed' => 'Renomeado',
        'moved' => 'Movido',
        'sent' => 'Enviado',
        'force-deleted' => 'Excluído definitivamente',
    ],
];
