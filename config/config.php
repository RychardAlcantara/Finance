<?php
/**
 * Configuração geral da aplicação.
 * Ajuste estes valores conforme o ambiente (Laragon local ou InfinityFree).
 */

// Ambiente: detectado automaticamente pelo domínio da requisição, para que o
// mesmo arquivo funcione tanto no Laragon quanto no InfinityFree sem precisar
// alternar manualmente antes de cada deploy. Rodando via CLI (linha de comando),
// assume-se 'local'.
$__host = $_SERVER['HTTP_HOST'] ?? '';
$__isLocalHost = in_array($__host, ['finance.test', 'localhost'], true)
    || str_ends_with($__host, '.test')
    || str_ends_with($__host, '.local')
    || PHP_SAPI === 'cli';
define('APP_ENV', $__isLocalHost ? 'local' : 'production');
unset($__host, $__isLocalHost);

// Nome da aplicação
define('APP_NAME', 'Finanças+');

// URL base da aplicação (sem barra no final).
if (APP_ENV === 'local') {
    define('APP_URL', 'http://finance.test');
} else {
    define('APP_URL', 'https://finance.freedev.app');
}

// Modo de manutenção: quando true, exibe página de manutenção para todos os acessos.
define('MAINTENANCE_MODE', false);

// Fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Exibição de erros (nunca deixar 'display_errors' ligado em produção)
if (APP_ENV === 'local') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Caminhos absolutos
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_UPLOAD_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'webp']);

// Segurança
define('SESSION_NAME', 'financas_session');
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);

// Moeda / formato padrão (pode ser sobrescrito pelas preferências do usuário)
define('DEFAULT_CURRENCY', 'BRL');
define('DEFAULT_DATE_FORMAT', 'd/m/Y');

require_once __DIR__ . '/database.php';
