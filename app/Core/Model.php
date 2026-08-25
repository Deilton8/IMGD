<?php
namespace App\Core;

use PDO;
use PDOException;

class Model
{
    protected PDO $database;
    private static ?PDO $sharedConnection = null;

    public function __construct()
    {
        $this->database = $this->getConnection();
    }

    /**
     * Reutiliza uma única conexão PDO por processo (singleton)
     */
    private function getConnection(): PDO
    {
        if (self::$sharedConnection !== null) {
            return self::$sharedConnection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            Config::get('db_host'),
            Config::get('db_port'),
            Config::get('db_name')
        );

        try {
            self::$sharedConnection = new PDO($dsn, Config::get('db_user'), Config::get('db_pass'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Erro de conexão com o banco de dados: ' . $e->getMessage());
            throw new \RuntimeException('Erro ao conectar ao banco de dados. Tente novamente mais tarde.');
        }

        return self::$sharedConnection;
    }
}
