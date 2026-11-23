<?php

return [
    'resource' => [
        'label' => 'Comunicado',
        'plural' => 'Comunicados',
        'navigation' => 'Comunicados',
        'actions' => ['create' => 'Novo comunicado', 'view' => 'Ver'],
    ],
    'fields' => [
        'title' => 'Título',
        'body' => 'Mensagem',
        'audience' => 'Público',
        'channels' => 'Canais',
        'channels_help' => 'Cada pessoa recebe apenas pelos canais que manteve ligados no próprio perfil.',
        'sent_at' => 'Enviado em',
        'sender' => 'Enviado por',
        'recipients' => 'Destinatários',
    ],
    'audience' => ['all' => 'Todos', 'roles' => 'Perfis', 'users' => 'Pessoas'],
    'actions' => ['send' => 'Enviar'],
    'notification' => ['view' => 'Ver comunicado', 'sent' => 'Comunicado enviado'],
];
