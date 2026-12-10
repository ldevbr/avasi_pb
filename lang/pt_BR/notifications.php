<?php

return [
    'channels' => [
        'database' => 'Sino do painel',
        'webpush' => 'Push no dispositivo',
        'mail' => 'E-mail',
    ],
    'types' => [
        'announcement' => [
            'label' => 'Comunicados',
            'description' => 'Avisos enviados pela administração.',
        ],
        'domain_verified' => [
            'label' => 'Domínio verificado',
            'description' => 'Quando um domínio próprio passa a apontar para a plataforma.',
        ],
        'domain_failing' => [
            'label' => 'Domínio com problema',
            'description' => 'Quando o DNS de um domínio próprio não aponta para a plataforma.',
        ],
        'system_test' => [
            'label' => 'Teste do sistema',
            'description' => 'Notificação de diagnóstico enviada pelo comando de teste.',
        ],
        'lead_received' => [
            'label' => 'Novo lead',
            'description' => 'Quando um formulário recebe um envio aceito.',
        ],
        'lead_integration_failed' => [
            'label' => 'Falha na integração de lead',
            'description' => 'Quando o webhook de um formulário falha depois das tentativas.',
        ],
        'creatives_search_completed' => [
            'label' => 'Busca de criativos concluída',
            'description' => 'Quando uma busca na biblioteca de anúncios termina.',
        ],
        'domain_provisioning_failed' => [
            'label' => 'Certificado de domínio não emitido',
            'description' => 'Quando um domínio próprio verificado não recebe o certificado SSL a tempo.',
        ],
    ],
    'domain' => [
        'verified' => [
            'title' => 'Domínio ativo',
            'body' => ':hostname já está no ar no site :site.',
        ],
        'failing' => [
            'title' => 'Domínio com problema no DNS',
            'body' => ':hostname não aponta para a plataforma. Confira o DNS do site :site.',
        ],
        'view' => 'Ver domínios',
        'provisioning_failed' => [
            'title' => 'Certificado SSL não emitido',
            'body' => 'O domínio :hostname do site :site ainda não tem certificado SSL. Confira o DNS e use "Verificar agora".',
        ],
    ],
    'test' => [
        'title' => 'Notificação de teste',
        'body' => 'Enviada pelo comando notifications:test em :sent_at.',
        'open' => 'Abrir painel',
    ],
    'push' => [
        'not_configured' => 'Notificações push não configuradas.',
        'default_body' => 'Toque para abrir.',
        'title' => 'Notificações neste dispositivo',
        'active_badge' => 'Ativas',
        'devices_registered' => 'Dispositivos cadastrados:',
        'enable' => 'Ativar notificações neste dispositivo',
        'disable' => 'Desativar neste dispositivo',
        'states' => [
            'unsupported' => 'Este navegador não suporta notificações push.',
            'ios-install' => 'Para receber notificações no iPhone/iPad: 1. Abra o menu Compartilhar. 2. Toque em “Adicionar à Tela de Início”. 3. Abra :app pelo ícone criado. 4. Ative as notificações.',
            'not-configured' => 'Notificações push ainda não foram configuradas neste servidor.',
            'denied' => 'Notificações bloqueadas neste navegador. Para receber, libere as notificações do site nas configurações do navegador.',
            'default' => 'Receba avisos de :app mesmo com o painel fechado.',
            'granted' => 'Permissão concedida, mas este dispositivo ainda não está inscrito.',
            'active' => 'Ativas neste dispositivo.',
        ],
        'errors' => [
            'check' => 'Não foi possível verificar as notificações deste dispositivo.',
            'enable' => 'Não foi possível ativar as notificações. Tente novamente.',
            'disable' => 'Não foi possível desativar as notificações. Tente novamente.',
        ],
        'device' => [
            'browser' => 'Navegador',
            'device' => 'dispositivo',
            'label' => ':browser em :platform',
        ],
    ],
    'commands' => [
        'user_not_found' => 'Usuário não encontrado: :email',
        'user' => 'Usuário',
        'inactive' => 'INATIVO',
        'vapid' => 'Chaves VAPID',
        'vapid_ok' => 'configuradas',
        'vapid_missing' => 'NÃO configuradas (VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY)',
        'needs_https' => 'push exige HTTPS',
        'queue' => 'Fila',
        'devices' => 'Dispositivos inscritos',
        'device' => 'Dispositivo',
        'service' => 'Serviço',
        'subscribed_at' => 'Inscrito em',
        'last_push' => 'Último push entregue',
        'never' => 'nunca',
        'sent_to_bell' => 'Notificação enviada para o sino.',
        'push_after_command' => 'Push enviado para :count dispositivo(s) ao terminar o comando, pelo mesmo caminho das notificações reais. Rode com --sync para ver a resposta de cada dispositivo.',
        'delivered' => '#:id: entregue ao serviço de push (HTTP :status).',
        'expired' => '#:id: inscrição expirada (HTTP :status), removida; ative de novo naquele dispositivo.',
        'failed' => '#:id: falhou (HTTP :status): :reason',
        'error' => '#:id: erro ao enviar: :message',
        'reason' => [
            'vapid' => 'Push NÃO enviado: chaves VAPID ausentes no .env (rode webpush:vapid e config:clear).',
            'inactive' => 'Push NÃO enviado: usuário inativo.',
            'no_device' => 'Push NÃO enviado: nenhum dispositivo inscrito. No navegador do usuário: menu do usuário, "Ativar notificações neste dispositivo".',
            'default' => 'Push NÃO enviado.',
        ],
        'waiting' => 'Jobs aguardando na fila "default" (novas tentativas)',
        'failed_jobs' => 'Novas tentativas de push que falharam',
        'user_devices' => 'Dispositivos do usuário',
        'no_devices' => 'Nenhum dispositivo inscrito: este usuário nunca ativou as notificações no dispositivo dele.',
        'last_bell' => 'Últimas notificações no sino',
        'no_bell' => 'Nenhuma notificação no sino no período.',
        'when' => 'Quando',
        'title' => 'Título',
        'read' => 'Lida',
        'error_label' => 'Erro',
        'verdict' => [
            'vapid' => 'Push desligado: chaves VAPID ausentes neste servidor (webpush:vapid --write e config:clear).',
            'inactive' => 'Usuário inativo: nunca recebe push.',
            'no_device' => 'O usuário precisa ativar as notificações no dispositivo dele (menu do usuário, "Ativar notificações neste dispositivo").',
            'no_bell' => 'Nada chegou ao sino: confira se este usuário é destinatário e se não foi ele quem fez a ação.',
            'ok' => 'Tudo certo: o último push foi entregue ao serviço de push depois da última notificação. Se não apareceu no aparelho, verifique as permissões de notificação do navegador/sistema.',
            'rejected' => 'O sino recebeu, mas o serviço de push não aceitou o envio depois disso. Rode `notifications:test :email --sync` para ver a resposta de cada dispositivo.',
            'queue_stuck' => 'As novas tentativas estão paradas ou falhando na fila (confira o Horizon).',
        ],
    ],
    'lead' => [
        'received' => [
            'title' => 'Novo lead em :form',
            'body' => ':lead enviou o formulário :form.',
        ],
        'integration_failed' => [
            'title' => 'Falha no webhook de :form',
            'body' => 'O lead :lead não foi entregue ao webhook. Você pode reenviar na tela de Leads.',
        ],
        'view' => 'Ver leads',
    ],
    'creatives' => [
        'search_completed' => [
            'title' => 'Busca ":term" concluída',
            'body' => ':new novos, :known já conhecidos.',
        ],
        'view' => 'Ver criativos',
    ],
];
