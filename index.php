<?php
/**
 * Front controller único da aplicação.
 * Todas as requisições (exceto arquivos reais em /public) passam por aqui via .htaccess.
 */

require_once __DIR__ . '/config/config.php';

// Autoloader simples (PSR-4-like) para o namespace App\.
spl_autoload_register(function (string $class) {
    if (strpos($class, 'App\\') !== 0) {
        return;
    }

    $relative = substr($class, strlen('App\\'));
    $map = [
        'Core\\'        => 'core/',
        'Controllers\\' => 'controllers/',
        'Models\\'      => 'models/',
        'Middleware\\'  => 'middleware/',
    ];

    foreach ($map as $prefix => $dir) {
        if (strpos($relative, $prefix) === 0) {
            $className = substr($relative, strlen($prefix));
            $file = APP_PATH . '/' . $dir . $className . '.php';
            if (is_file($file)) {
                require $file;
            }
            return;
        }
    }
});

require_once __DIR__ . '/app/helpers/functions.php';

App\Core\Session::start();

if (MAINTENANCE_MODE) {
    http_response_code(503);
    require APP_PATH . '/views/errors/maintenance.php';
    exit;
}

$url = $_GET['url'] ?? '';
(new App\Core\Router())->dispatch($url);
