<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notification Language Lines
    |--------------------------------------------------------------------------
    |
    | Las siguientes líneas de idioma son usadas por las notificaciones de
    | Laravel, incluyendo el correo de restablecimiento de contraseña.
    |
    */

    // Reset Password Notification
    'reset_password' => [
        'subject' => 'Restablecer Contraseña',
        'greeting' => '¡Hola!',
        'line_1' => 'Estás recibiendo este correo porque recibimos una solicitud de restablecimiento de contraseña para tu cuenta.',
        'action' => 'Restablecer Contraseña',
        'line_2' => 'Este enlace de restablecimiento de contraseña expirará en :count minutos.',
        'line_3' => 'Si no solicitaste un restablecimiento de contraseña, no es necesario realizar ninguna acción.',
        'salutation' => 'Saludos',
    ],

    // Email Verification Notification
    'verify_email' => [
        'subject' => 'Verificar Dirección de Correo Electrónico',
        'greeting' => '¡Hola!',
        'line_1' => 'Por favor haz clic en el botón de abajo para verificar tu dirección de correo electrónico.',
        'action' => 'Verificar Correo Electrónico',
        'line_2' => 'Si no creaste una cuenta, no es necesario realizar ninguna acción.',
        'salutation' => 'Saludos',
    ],

    // Common
    'whoops' => '¡Ups!',
    'hello' => '¡Hola!',
    'regards' => 'Saludos',
    'trouble_clicking' => 'Si tienes problemas haciendo clic en el botón ":actionText", copia y pega la URL de abajo en tu navegador web:',
    'all_rights_reserved' => 'Todos los derechos reservados.',

];
