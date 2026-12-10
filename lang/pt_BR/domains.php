<?php

return [
    'navigation' => 'Domínios',
    'title' => 'Domínios de :site',
    'fields' => [
        'hostname' => 'Domínio',
        'role' => 'Função',
        'status' => 'Situação',
        'verified_at' => 'Verificado em',
    ],
    'placeholders' => [
        'hostname' => 'www.sualoja.com.br',
    ],
    'role_helper' => 'Alias mostra o mesmo site; redirecionamento envia o visitante ao domínio principal (301).',
    'kinds' => [
        'temporary' => 'Subdomínio temporário',
        'custom' => 'Domínio próprio',
    ],
    'roles' => [
        'primary' => 'Principal',
        'alias' => 'Alias',
        'redirect' => 'Redirecionamento 301',
    ],
    'statuses' => [
        'pending' => 'Aguardando DNS',
        'verified' => 'Verificado',
        'active' => 'Ativo',
        'failing' => 'Falhando',
    ],
    'errors' => [
        'dns_not_pointing' => 'O DNS deste domínio não aponta para a plataforma.',
        'ploi_tenant_failed' => 'Não foi possível configurar o domínio no servidor. Tentaremos de novo automaticamente.',
        'ploi_certificate_failed' => 'Não foi possível pedir o certificado SSL. Tentaremos de novo automaticamente.',
        'ploi_certificate_timeout' => 'O certificado SSL não foi emitido a tempo. Confira o DNS e use "Verificar agora" para pedir de novo.',
    ],
    'validation' => [
        'invalid' => 'Informe um domínio válido, como www.sualoja.com.br.',
        'platform' => 'Este domínio pertence à plataforma e não pode ser usado.',
        'taken' => 'Este domínio já está em uso.',
    ],
    'instructions' => [
        'cname' => 'No provedor de DNS do domínio, crie um registro CNAME apontando para :target.',
        'apex' => 'Para o domínio raiz (sem www), use um registro ALIAS ou ANAME para :target.',
        'apex_ips' => 'Para o domínio raiz (sem www), use um registro ALIAS ou ANAME para :target, ou um registro A para :ips.',
        'then' => 'Depois clique em "Verificar agora"; a verificação também é feita sozinha a cada 5 minutos.',
    ],
    'actions' => [
        'add' => 'Adicionar domínio',
        'add_submit' => 'Adicionar',
        'verify' => 'Verificar agora',
        'make_primary' => 'Tornar principal',
        'make_primary_heading' => 'Tornar domínio principal',
        'make_primary_description' => 'Este domínio passa a ser o endereço principal do site, e o principal atual vira alias.',
        'remove' => 'Remover',
        'remove_heading' => 'Remover domínio',
        'remove_description' => 'O domínio deixa de mostrar este site. Esta ação não pode ser desfeita.',
    ],
    'notifications' => [
        'added' => 'Domínio adicionado.',
        'added_body' => 'Configure o DNS e clique em "Verificar agora".',
        'verified' => 'Domínio verificado e ativo.',
        'still_failing' => 'O DNS ainda não aponta para a plataforma.',
        'made_primary' => 'Domínio principal atualizado.',
        'removed' => 'Domínio removido.',
    ],
];
