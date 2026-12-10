<?php

return [
    'resource' => [
        'label' => 'Site',
        'plural' => 'Sites',
        'navigation' => 'Sites',
    ],
    'navigation_settings' => 'Configurações',
    'sections' => [
        'details' => [
            'title' => 'Dados do site',
            'description' => 'O nome identifica o site no painel e aparece enquanto ele está em construção.',
        ],
    ],
    'fields' => [
        'name' => 'Nome',
        'primary_domain' => 'Domínio principal',
        'status' => 'Situação',
        'updated_at' => 'Atualizado em',
        'pages' => 'Páginas',
        'contexts' => 'Contexto',
    ],
    'statuses' => [
        'active' => 'Ativo',
        'archived' => 'Arquivado',
    ],
    'actions' => [
        'create' => 'Novo site',
        'open' => 'Abrir',
        'domains' => 'Domínios',
        'view_live' => 'Ver ao vivo',
        'archive' => 'Arquivar',
        'archive_heading' => 'Arquivar site',
        'archive_description' => 'O site sai do ar em todos os domínios. Os dados são mantidos.',
        'delete' => 'Excluir',
        'delete_heading' => 'Excluir site',
        'delete_description' => 'O site e todos os seus domínios serão excluídos. Esta ação não pode ser desfeita.',
        'pages' => 'Páginas e variantes',
        'theme' => 'Tema do site',
    ],
    'notifications' => [
        'created' => 'Site criado.',
        'archived' => 'Site arquivado.',
        'deleted' => 'Site excluído.',
    ],
];
