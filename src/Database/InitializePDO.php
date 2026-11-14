<?php

namespace App\Database;

use PDO;
use PDOException;

class InitializePDO{
    private static ?PDO $instance = null;
    function __construct(){}
   static function getInstance():PDO {
        if (SELF::$instance === null) {
            $config = require __DIR__ . '/../config/config.php';
            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ];
            try {
                SELF::$instance = new PDO($dsn, $config['username'], $config['password'], $options);
            } catch (PDOException $e) {
                throw new PDOException("Database connection failed : ". $e->getMessage());
            }
        }
        return SELF::$instance;
    }
}
