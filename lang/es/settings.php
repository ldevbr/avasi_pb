<?php

return [
    'system' => [
        'title' => 'Configuración del sistema',
        'tabs' => [
            'identity' => 'Identidad',
            'communication' => 'Comunicación',
            'behavior' => 'Comportamiento',
        ],
        'fields' => [
            'site_name' => 'Nombre del sistema',
            'logo_light' => 'Logo (tema claro)',
            'logo_dark' => 'Logo (tema oscuro)',
            'logo_helper' => 'PNG, JPG, WEBP o SVG. Sin logo, el panel muestra el nombre del sistema como texto.',
            'favicon' => 'Favicon',
            'favicon_helper' => 'ICO, PNG o SVG.',
            'primary_color' => 'Color principal',
            'mail_from_name' => 'Nombre del remitente',
            'mail_from_address' => 'Correo del remitente',
            'support_email' => 'Correo de soporte',
            'support_phone' => 'Teléfono de soporte',
            'email_footer' => 'Pie de los correos',
            'email_footer_helper' => 'Texto mostrado al final de todos los correos enviados por el sistema.',
            'timezone' => 'Zona horaria',
            'timezone_helper' => 'Solo cambia cómo se muestran las fechas y horas. La base de datos sigue guardándolas en UTC.',
            'locale' => 'Idioma',
            'locale_helper' => 'Se aplica a todos los usuarios.',
            'password_reset_enabled' => 'Recuperación de contraseña',
            'password_reset_helper' => 'Cuando está desactivada, el enlace "Olvidé mi contraseña" desaparece de la pantalla de inicio de sesión.',
            'maintenance_enabled' => 'Modo mantenimiento',
            'maintenance_helper' => 'Cuando está activado, solo quienes tienen permiso para acceder durante el mantenimiento usan el panel.',
            'maintenance_message' => 'Mensaje de mantenimiento',
            'maintenance_message_helper' => 'Se muestra en la pantalla de inicio de sesión mientras el modo mantenimiento está activado.',
        ],
        'locales' => [
            'pt_BR' => 'Portugués (Brasil)',
            'en' => 'Inglés',
            'es' => 'Español',
        ],
    ],
];
