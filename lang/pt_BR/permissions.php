<?php

return [
    'groups' => [
        'delivery_profiles' => 'Perfis de entrega',
        'users' => 'Acesso — Usuários',
        'roles' => 'Acesso — Perfis',
        'permissions' => 'Acesso — Permissões',
        'audit' => 'Auditoria',
        'files' => 'Arquivos',
        'announcements' => 'Comunicados',
        'settings' => 'Configurações',
        'system' => 'Sistema',
        'catalog' => 'Catálogo de componentes',
        'sites' => 'Sites',
        'domains' => 'Domínios',
        'pages' => 'Páginas',
        'themes' => 'Temas',
        'components' => 'Componentes',
        'menus' => 'Menus',
        'forms' => 'Formulários',
        'leads' => 'Leads',
        'contexts' => 'Contextos',
        'creatives' => 'Criativos',
    ],
    'items' => [
        'delivery_profiles.view' => [
            'label' => 'Visualizar perfis de entrega',
            'description' => 'Permite consultar os perfis da conta.',
        ],
        'delivery_profiles.create' => [
            'label' => 'Criar perfis de entrega',
            'description' => 'Permite criar perfis na conta.',
        ],
        'delivery_profiles.update' => [
            'label' => 'Editar perfis de entrega',
            'description' => 'Permite editar perfis na conta.',
        ],
        'delivery_profiles.delete' => [
            'label' => 'Excluir perfis de entrega',
            'description' => 'Permite excluir perfis da conta; páginas e domínios que os usam deixam de usá-los.',
        ],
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
        'catalog.review' => [
            'label' => 'Revisar Componentes',
            'description' => 'Permite aprovar ou recusar os componentes gerados antes de entrarem na loja.',
        ],
        'sites.view' => [
            'label' => 'Visualizar Sites',
            'description' => 'Permite consultar os sites da conta.',
        ],
        'sites.create' => [
            'label' => 'Cadastrar Sites',
            'description' => 'Permite criar novos sites.',
        ],
        'sites.update' => [
            'label' => 'Editar Sites',
            'description' => 'Permite alterar os dados e as configurações de um site.',
        ],
        'sites.delete' => [
            'label' => 'Excluir Sites',
            'description' => 'Permite arquivar e excluir sites.',
        ],
        'domains.view' => [
            'label' => 'Visualizar Domínios',
            'description' => 'Permite consultar os domínios dos sites.',
        ],
        'domains.create' => [
            'label' => 'Adicionar Domínios',
            'description' => 'Permite adicionar domínios próprios aos sites.',
        ],
        'domains.update' => [
            'label' => 'Editar Domínios',
            'description' => 'Permite verificar domínios e definir o domínio principal.',
        ],
        'domains.delete' => [
            'label' => 'Remover Domínios',
            'description' => 'Permite remover domínios próprios de um site.',
        ],
        'pages.view' => [
            'label' => 'Visualizar Páginas',
            'description' => 'Permite consultar as páginas dos sites e abrir o editor.',
        ],
        'pages.create' => [
            'label' => 'Cadastrar Páginas',
            'description' => 'Permite criar e duplicar páginas.',
        ],
        'pages.update' => [
            'label' => 'Editar Páginas',
            'description' => 'Permite editar blocos, SEO e configurações das páginas.',
        ],
        'pages.delete' => [
            'label' => 'Excluir Páginas',
            'description' => 'Permite excluir páginas.',
        ],
        'pages.publish' => [
            'label' => 'Publicar Páginas',
            'description' => 'Permite publicar, agendar e despublicar páginas.',
        ],
        'themes.view' => [
            'label' => 'Visualizar Temas',
            'description' => 'Permite consultar o tema dos sites.',
        ],
        'themes.update' => [
            'label' => 'Editar Temas',
            'description' => 'Permite alterar cores, fontes e formas do tema dos sites.',
        ],
        'components.view' => [
            'label' => 'Visualizar Componentes',
            'description' => 'Permite consultar a loja de componentes e os salvos da conta.',
        ],
        'components.create' => [
            'label' => 'Salvar Componentes',
            'description' => 'Permite salvar blocos como componentes da conta.',
        ],
        'components.delete' => [
            'label' => 'Excluir Componentes',
            'description' => 'Permite excluir componentes salvos da conta.',
        ],
        'menus.view' => [
            'label' => 'Visualizar Menus',
            'description' => 'Permite consultar os menus dos sites.',
        ],
        'menus.create' => [
            'label' => 'Cadastrar Menus',
            'description' => 'Permite criar e duplicar menus.',
        ],
        'menus.update' => [
            'label' => 'Editar Menus',
            'description' => 'Permite alterar os itens dos menus.',
        ],
        'menus.delete' => [
            'label' => 'Excluir Menus',
            'description' => 'Permite excluir menus.',
        ],
        'forms.view' => [
            'label' => 'Visualizar Formulários',
            'description' => 'Permite consultar os formulários dos sites.',
        ],
        'forms.create' => [
            'label' => 'Cadastrar Formulários',
            'description' => 'Permite criar e duplicar formulários.',
        ],
        'forms.update' => [
            'label' => 'Editar Formulários',
            'description' => 'Permite alterar campos, regras e integrações dos formulários.',
        ],
        'forms.delete' => [
            'label' => 'Excluir Formulários',
            'description' => 'Permite excluir formulários.',
        ],
        'leads.view' => [
            'label' => 'Visualizar Leads',
            'description' => 'Permite consultar os envios dos formulários.',
        ],
        'leads.update' => [
            'label' => 'Gerenciar Leads',
            'description' => 'Permite aceitar leads bloqueados, adicionar tags e reenviar integrações.',
        ],
        'leads.export' => [
            'label' => 'Exportar Leads',
            'description' => 'Permite exportar leads em CSV.',
        ],
        'leads.delete' => [
            'label' => 'Excluir Leads',
            'description' => 'Permite excluir leads (LGPD).',
        ],
        'contexts.view' => [
            'label' => 'Visualizar Contextos',
            'description' => 'Permite consultar os contextos e seus dados.',
        ],
        'contexts.create' => [
            'label' => 'Cadastrar Contextos',
            'description' => 'Permite criar contextos e adicionar dados a eles.',
        ],
        'contexts.update' => [
            'label' => 'Editar Contextos',
            'description' => 'Permite alterar contextos e seus dados.',
        ],
        'contexts.delete' => [
            'label' => 'Excluir Contextos',
            'description' => 'Permite excluir contextos e seus dados.',
        ],
        'creatives.view' => [
            'label' => 'Visualizar Criativos',
            'description' => 'Permite consultar os criativos catalogados.',
        ],
        'creatives.create' => [
            'label' => 'Cadastrar Criativos',
            'description' => 'Permite catalogar criativos manualmente.',
        ],
        'creatives.update' => [
            'label' => 'Editar Criativos',
            'description' => 'Permite classificar, marcar como referência e vincular criativos.',
        ],
        'creatives.delete' => [
            'label' => 'Descartar Criativos',
            'description' => 'Permite descartar e restaurar criativos.',
        ],
        'creatives.sync' => [
            'label' => 'Buscar Criativos',
            'description' => 'Permite buscar criativos na biblioteca e sincronizar a conta de anúncios.',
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
