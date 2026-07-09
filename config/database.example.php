<?php
/**
 * Credenciais de conexão com o banco de dados.
 *
 * Este é um arquivo de EXEMPLO (versionado no git, sem dados sensíveis).
 * Copie para "database.php" (mesma pasta) e preencha com as credenciais reais.
 * O arquivo "database.php" nunca deve ser commitado — ele já está no .gitignore.
 *
 * Local (Laragon): normalmente host=localhost, user=root, senha vazia.
 * InfinityFree: use os dados fornecidos no painel (Account Details > MySQL Databases).
 *               O host geralmente NÃO é "localhost", e sim algo como sqlXXX.infinityfree.com
 */

if (APP_ENV === 'local') {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'financas');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8mb4');
} else {
    define('DB_HOST', 'sqlXXX.infinityfree.com');
    define('DB_NAME', 'if0_00000000_financas');
    define('DB_USER', 'if0_00000000');
    define('DB_PASS', 'SUA_SENHA_AQUI');
    define('DB_CHARSET', 'utf8mb4');
}
