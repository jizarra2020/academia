<?php

/**
 * Countries list with phone codes and ISO codes
 * Used for billing forms, phone inputs, and geo-detection
 */

return [
    'countries' => [
        // Latin America (prioritized)
        'PE' => ['name' => 'Perú', 'phone_code' => '+51', 'flag' => '🇵🇪'],
        'MX' => ['name' => 'México', 'phone_code' => '+52', 'flag' => '🇲🇽'],
        'CO' => ['name' => 'Colombia', 'phone_code' => '+57', 'flag' => '🇨🇴'],
        'AR' => ['name' => 'Argentina', 'phone_code' => '+54', 'flag' => '🇦🇷'],
        'CL' => ['name' => 'Chile', 'phone_code' => '+56', 'flag' => '🇨🇱'],
        'EC' => ['name' => 'Ecuador', 'phone_code' => '+593', 'flag' => '🇪🇨'],
        'BO' => ['name' => 'Bolivia', 'phone_code' => '+591', 'flag' => '🇧🇴'],
        'VE' => ['name' => 'Venezuela', 'phone_code' => '+58', 'flag' => '🇻🇪'],
        'UY' => ['name' => 'Uruguay', 'phone_code' => '+598', 'flag' => '🇺🇾'],
        'PY' => ['name' => 'Paraguay', 'phone_code' => '+595', 'flag' => '🇵🇾'],
        'BR' => ['name' => 'Brasil', 'phone_code' => '+55', 'flag' => '🇧🇷'],
        'PA' => ['name' => 'Panamá', 'phone_code' => '+507', 'flag' => '🇵🇦'],
        'CR' => ['name' => 'Costa Rica', 'phone_code' => '+506', 'flag' => '🇨🇷'],
        'GT' => ['name' => 'Guatemala', 'phone_code' => '+502', 'flag' => '🇬🇹'],
        'HN' => ['name' => 'Honduras', 'phone_code' => '+504', 'flag' => '🇭🇳'],
        'SV' => ['name' => 'El Salvador', 'phone_code' => '+503', 'flag' => '🇸🇻'],
        'NI' => ['name' => 'Nicaragua', 'phone_code' => '+505', 'flag' => '🇳🇮'],
        'DO' => ['name' => 'República Dominicana', 'phone_code' => '+1', 'flag' => '🇩🇴'],
        'CU' => ['name' => 'Cuba', 'phone_code' => '+53', 'flag' => '🇨🇺'],
        'PR' => ['name' => 'Puerto Rico', 'phone_code' => '+1', 'flag' => '🇵🇷'],

        // North America & Europe
        'US' => ['name' => 'Estados Unidos', 'phone_code' => '+1', 'flag' => '🇺🇸'],
        'CA' => ['name' => 'Canadá', 'phone_code' => '+1', 'flag' => '🇨🇦'],
        'ES' => ['name' => 'España', 'phone_code' => '+34', 'flag' => '🇪🇸'],
        'PT' => ['name' => 'Portugal', 'phone_code' => '+351', 'flag' => '🇵🇹'],
        'FR' => ['name' => 'Francia', 'phone_code' => '+33', 'flag' => '🇫🇷'],
        'DE' => ['name' => 'Alemania', 'phone_code' => '+49', 'flag' => '🇩🇪'],
        'IT' => ['name' => 'Italia', 'phone_code' => '+39', 'flag' => '🇮🇹'],
        'GB' => ['name' => 'Reino Unido', 'phone_code' => '+44', 'flag' => '🇬🇧'],
        'NL' => ['name' => 'Países Bajos', 'phone_code' => '+31', 'flag' => '🇳🇱'],
        'BE' => ['name' => 'Bélgica', 'phone_code' => '+32', 'flag' => '🇧🇪'],
        'CH' => ['name' => 'Suiza', 'phone_code' => '+41', 'flag' => '🇨🇭'],
        'AT' => ['name' => 'Austria', 'phone_code' => '+43', 'flag' => '🇦🇹'],

        // Other common
        'AU' => ['name' => 'Australia', 'phone_code' => '+61', 'flag' => '🇦🇺'],
        'NZ' => ['name' => 'Nueva Zelanda', 'phone_code' => '+64', 'flag' => '🇳🇿'],
        'JP' => ['name' => 'Japón', 'phone_code' => '+81', 'flag' => '🇯🇵'],
        'CN' => ['name' => 'China', 'phone_code' => '+86', 'flag' => '🇨🇳'],
        'IN' => ['name' => 'India', 'phone_code' => '+91', 'flag' => '🇮🇳'],
        'KR' => ['name' => 'Corea del Sur', 'phone_code' => '+82', 'flag' => '🇰🇷'],
        'IL' => ['name' => 'Israel', 'phone_code' => '+972', 'flag' => '🇮🇱'],
        'AE' => ['name' => 'Emiratos Árabes', 'phone_code' => '+971', 'flag' => '🇦🇪'],
        'ZA' => ['name' => 'Sudáfrica', 'phone_code' => '+27', 'flag' => '🇿🇦'],
    ],

    // Default country if detection fails
    'default' => 'PE',

    // Priority countries to show at top of select
    'priority' => ['PE', 'MX', 'CO', 'AR', 'ES', 'US'],
];
