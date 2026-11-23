<?php

return [
    'system' => [
        'title' => 'Configurações do sistema',
        'tabs' => [
            'identity' => 'Identidade',
            'communication' => 'Comunicação',
            'behavior' => 'Comportamento',
        ],
        'fields' => [
            'site_name' => 'Nome do sistema',
            'logo_light' => 'Logo (tema claro)',
            'logo_dark' => 'Logo (tema escuro)',
            'logo_helper' => 'PNG, JPG, WEBP ou SVG. Sem logo, o painel mostra o nome do sistema em texto.',
            'favicon' => 'Favicon',
            'favicon_helper' => 'ICO, PNG ou SVG.',
            'primary_color' => 'Cor principal',
            'mail_from_name' => 'Nome do remetente',
            'mail_from_address' => 'E-mail do remetente',
            'support_email' => 'E-mail de suporte',
            'support_phone' => 'Telefone de suporte',
            'email_footer' => 'Rodapé dos e-mails',
            'email_footer_helper' => 'Texto exibido no final de todos os e-mails enviados pelo sistema.',
            'timezone' => 'Fuso horário',
            'timezone_helper' => 'Muda apenas a exibição de datas e horários. O banco de dados continua gravando em UTC.',
            'locale' => 'Idioma',
            'locale_helper' => 'Vale para todos os usuários.',
            'password_reset_enabled' => 'Recuperação de senha',
            'password_reset_helper' => 'Quando desligada, o link "Esqueci a senha" some da tela de login.',
            'maintenance_enabled' => 'Modo manutenção',
            'maintenance_helper' => 'Quando ligado, só quem tem permissão para acessar durante a manutenção usa o painel.',
            'maintenance_message' => 'Mensagem de manutenção',
            'maintenance_message_helper' => 'Exibida na tela de login enquanto o modo manutenção estiver ligado.',
        ],
        'locales' => [
            'pt_BR' => 'Português (Brasil)',
            'en' => 'Inglês',
            'es' => 'Espanhol',
        ],
    ],
];
