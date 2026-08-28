<?php

namespace App\NovaDigital\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    /**
     * Retorna uma única instância ativa de conexão com o banco de dados (Pattern Singleton)
     */
    public static function connect(): PDO
    {
        if (self::$instance === null) {
            try {
                // Monta o DSN usando as constantes configuradas no index.php
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                die("<h3>Erro de Conexão com o Banco de Dados</h3>" . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
