<?php
/**
 * Configuración del sitio Eiso Sport
 * --------------------------------------------
 * COPIA este archivo como `config.php` y rellena los valores reales.
 * Nunca subas `config.php` al repositorio.
 */
return [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'db9d32undkvnuj',
        'user'    => 'u2majltflksdt',
        'pass'    => 'p5e4ligpyfz8',
        'charset' => 'utf8mb4',
    ],
    'site' => [
        'url'      => 'https://www.eisosport.com',
        'env'      => 'production',
        'timezone' => 'America/Lima',
        'debug'    => false,
    ],
    'security' => [
        'session_name'     => 'eisosport_sess',
        'cookie_secure'    => true,
        'cookie_samesite'  => 'Lax',
        'session_lifetime' => 7200,
    ],
];
