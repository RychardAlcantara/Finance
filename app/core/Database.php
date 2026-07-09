<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Conexão PDO única (singleton) compartilhada por toda a aplicação.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES    => false,
                ]);
            } catch (PDOException $e) {
                if (APP_ENV === 'local') {
                    die('Erro de conexão com o banco de dados: ' . $e->getMessage());
                }
                die('Não foi possível conectar ao banco de dados. Tente novamente mais tarde.');
            }
        }

        return self::$instance;
    }
}
