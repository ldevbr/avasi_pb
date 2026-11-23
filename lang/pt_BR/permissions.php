<?php

return [
    'groups' => [
        'users' => 'Acesso — Usuários',
        'roles' => 'Acesso — Perfis',
        'permissions' => 'Acesso — Permissões',
        'audit' => 'Auditoria',
        'files' => 'Arquivos',
        'announcements' => 'Comunicados',
        'settings' => 'Configurações',
        'system' => 'Sistema',
    ],
    'items' => [
        'users.view' => [
            'label' => 'Visualizar Usuários',
            'description' => 'Permite consultar a lista e os dados dos usuários.',
        ],
        'users.create' => [
            'label' => 'Cadastrar Usuários',
            'description' => 'Permite criar novos usuários.',
        ],
        'users.update' => [
            'label' => 'Editar Usuários',
            'description' => 'Permite alterar nome e e-mail de um usuário já cadastrado.',
        ],
        'users.activate' => [
            'label' => 'Ativar Usuários',
            'description' => 'Permite reativar um usuário desativado.',
        ],
        'users.deactivate' => [
            'label' => 'Desativar Usuários',
            'description' => 'Permite desativar um usuário, impedindo-o de entrar no sistema.',
        ],
        'users.reset-password' => [
            'label' => 'Redefinir Senha de Usuários',
            'description' => 'Permite definir uma nova senha para outro usuário.',
        ],
        'users.manage-roles' => [
            'label' => 'Gerenciar Perfis dos Usuários',
            'description' => 'Permite escolher quais perfis cada usuário possui.',
        ],
        'users.delete' => [
            'label' => 'Excluir Usuários',
            'description' => 'Permite excluir um usuário que não tenha histórico no sistema.',
        ],
        'roles.view' => [
            'label' => 'Visualizar Perfis',
            'description' => 'Permite consultar os perfis e suas permissões.',
        ],
        'roles.create' => [
            'label' => 'Cadastrar Perfis',
            'description' => 'Permite criar novos perfis.',
        ],
        'roles.update' => [
            'label' => 'Editar Perfis',
            'description' => 'Permite alterar o nome de um perfil.',
        ],
        'roles.delete' => [
            'label' => 'Excluir Perfis',
            'description' => 'Permite excluir um perfil que não seja estrutural nem esteja em uso.',
        ],
        'roles.manage-permissions' => [
            'label' => 'Gerenciar Permissões dos Perfis',
            'description' => 'Permite escolher quais permissões cada perfil concede.',
        ],
        'permissions.view' => [
            'label' => 'Visualizar Permissões',
            'description' => 'Permite consultar o catálogo de permissões do sistema.',
        ],
        'audit.view' => [
            'label' => 'Visualizar Auditoria',
            'description' => 'Permite consultar o registro de atividades realizadas no sistema.',
        ],
        'files.view' => [
            'label' => 'Visualizar Arquivos',
            'description' => 'Permite navegar pelas pastas, ver e baixar arquivos.',
        ],
        'files.upload' => [
            'label' => 'Enviar Arquivos',
            'description' => 'Permite enviar novos arquivos.',
        ],
        'files.update' => [
            'label' => 'Editar Arquivos',
            'description' => 'Permite renomear e mover arquivos.',
        ],
        'files.manage-folders' => [
            'label' => 'Gerenciar Pastas',
            'description' => 'Permite criar, renomear e mover pastas.',
        ],
        'files.delete' => [
            'label' => 'Excluir Arquivos',
            'description' => 'Permite enviar arquivos e pastas para a lixeira.',
        ],
        'files.restore' => [
            'label' => 'Restaurar Arquivos',
            'description' => 'Permite restaurar itens da lixeira.',
        ],
        'files.force-delete' => [
            'label' => 'Excluir Arquivos em Definitivo',
            'description' => 'Permite excluir itens da lixeira em definitivo, sem possibilidade de recuperação.',
        ],
        'announcements.view' => [
            'label' => 'Visualizar Comunicados',
            'description' => 'Permite consultar os comunicados enviados.',
        ],
        'announcements.send' => [
            'label' => 'Enviar Comunicados',
            'description' => 'Permite enviar comunicados aos usuários.',
        ],
        'settings.system.view' => [
            'label' => 'Visualizar Configurações do Sistema',
            'description' => 'Permite abrir a página de configurações do sistema.',
        ],
        'settings.system.update' => [
            'label' => 'Alterar Configurações do Sistema',
            'description' => 'Permite salvar alterações nas configurações do sistema.',
        ],
        'system.horizon' => [
            'label' => 'Acessar o Horizon',
            'description' => 'Permite acompanhar e gerenciar as filas de processamento pelo Horizon.',
        ],
        'system.access-during-maintenance' => [
            'label' => 'Acessar Durante a Manutenção',
            'description' => 'Permite usar o painel enquanto o sistema está em modo de manutenção.',
        ],
    ],
    'resource' => [
        'label' => 'Permissão',
        'plural' => 'Permissões',
        'navigation' => 'Permissões',
        'fields' => [
            'permission' => 'Permissão',
            'module' => 'Módulo',
            'roles' => 'Perfis associados',
        ],
    ],
];
