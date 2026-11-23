<?php

return [
    'label' => 'Usuário',
    'plural' => 'Usuários',
    'navigation' => 'Usuários',
    'fields' => [
        'name' => 'Nome',
        'email' => 'E-mail',
        'password' => 'Senha',
        'password_helper' => 'Deixe em branco para manter a senha atual.',
        'is_active' => 'Ativo',
        'is_active_helper' => 'Usuários inativos não conseguem entrar no sistema.',
        'roles' => 'Perfis',
        'created_at' => 'Criado em',
        'updated_at' => 'Atualizado em',
        'new_password' => 'Nova senha',
    ],
    'filters' => [
        'status' => 'Situação',
        'all' => 'Todos',
        'active' => 'Ativos',
        'inactive' => 'Inativos',
        'role' => 'Perfil',
    ],
    'actions' => [
        'create' => 'Novo usuário',
        'edit' => 'Editar',
        'activate' => 'Ativar',
        'deactivate' => 'Desativar',
        'reset_password' => 'Redefinir senha',
        'delete' => 'Excluir',
        'delete_heading' => 'Excluir usuário',
        'delete_description' => 'Tem certeza de que deseja excluir este usuário? Esta ação não pode ser desfeita.',
    ],
    'notifications' => [
        'activated' => 'Usuário ativado com sucesso.',
        'deactivated' => 'Usuário desativado com sucesso.',
        'password_reset' => 'Senha redefinida com sucesso.',
    ],
    'delete_blocked' => [
        'self' => 'Você não pode excluir o seu próprio usuário.',
        'last_administrator' => 'Este usuário não pode ser excluído por ser o único Administrador do sistema.',
        'has_relations_title' => 'Este registro não pode ser excluído porque possui informações relacionadas.',
        'has_relations_body' => 'Existe histórico de atividades ou registros vinculados a este usuário. Desative o usuário em vez de excluí-lo.',
    ],
    'lockout' => [
        'self_deactivate' => 'Você não pode desativar o seu próprio usuário.',
        'last_administrator_deactivate' => 'Este usuário não pode ser desativado por ser o único Administrador ativo do sistema.',
        'last_administrator_role' => 'O perfil Administrador não pode ser removido do único Administrador ativo do sistema.',
    ],
];
