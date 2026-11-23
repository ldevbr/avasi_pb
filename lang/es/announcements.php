<?php

return [
    'resource' => [
        'label' => 'Comunicado',
        'plural' => 'Comunicados',
        'navigation' => 'Comunicados',
        'actions' => ['create' => 'Nuevo comunicado', 'view' => 'Ver'],
    ],
    'fields' => [
        'title' => 'Título',
        'body' => 'Mensaje',
        'audience' => 'Público',
        'channels' => 'Canales',
        'channels_help' => 'Cada persona solo lo recibe por los canales que mantuvo activados en su perfil.',
        'sent_at' => 'Enviado el',
        'sender' => 'Enviado por',
        'recipients' => 'Destinatarios',
    ],
    'audience' => ['all' => 'Todos', 'roles' => 'Perfiles', 'users' => 'Personas'],
    'actions' => ['send' => 'Enviar'],
    'notification' => ['view' => 'Ver comunicado', 'sent' => 'Comunicado enviado'],
];
