<?php
/**
 * Bootstrap del sitio Eiso Sport
 * Carga config + clases core. Inclúyelo al inicio de cada entry-point.
 */

// =====================================================
// PATHS
// =====================================================
define('APP_ROOT', dirname(__DIR__));
define('CONFIG_PATH', APP_ROOT . '/config/config.php');
define('INCLUDES_PATH', __DIR__);

// =====================================================
// CONFIG
// =====================================================
if (!file_exists(CONFIG_PATH)) {
    http_response_code(500);
    die('Falta el archivo config/config.php. Copia config/config.example.php y rellénalo con tus credenciales.');
}
$config = require CONFIG_PATH;

date_default_timezone_set($config['site']['timezone'] ?? 'America/Lima');

define('APP_DEBUG', (bool)($config['site']['debug'] ?? false));

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', '0');
}

// =====================================================
// AUTOLOAD MANUAL
// =====================================================
require INCLUDES_PATH . '/Database.php';
require INCLUDES_PATH . '/Settings.php';
require INCLUDES_PATH . '/Auth.php';
require INCLUDES_PATH . '/Upload.php';
require INCLUDES_PATH . '/helpers.php';

// =====================================================
// INIT
// =====================================================
Database::init($config['db']);
Auth::startSession($config['security']);

// Hacer config global por si algún módulo lo necesita
$GLOBALS['config'] = $config;
