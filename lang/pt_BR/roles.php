<?php

return [
    'names' => [
        'Administrator' => 'Administrador',
        'User' => 'Usuário',
        'Customer' => 'Cliente',
    ],
    'resource' => [
        'label' => 'Perfil',
        'plural' => 'Perfis',
        'navigation' => 'Perfis de acesso',
        'fields' => [
            'name' => 'Nome',
            'permissions' => 'Permissões',
            'created_at' => 'Criado em',
        ],
        'actions' => [
            'create' => 'Novo perfil',
            'edit' => 'Editar',
            'delete' => 'Excluir',
            'delete_heading' => 'Excluir perfil de acesso',
            'delete_description' => 'Tem certeza de que deseja excluir este perfil de acesso? Esta ação não pode ser desfeita.',
        ],
        'delete_blocked' => [
            'structural' => 'Este perfil não pode ser excluído por ser um perfil estrutural do sistema.',
            'in_use_title' => 'Este registro não pode ser excluído porque possui informações relacionadas.',
            'in_use_body' => 'Existem usuários vinculados a este perfil de acesso. Remova essa vinculação antes de excluí-lo.',
        ],
    ],
];
