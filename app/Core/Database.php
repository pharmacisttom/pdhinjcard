<?php

namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $config = require __DIR__ . '/../../config/database.php';
        $dbConfig = $config['app'];
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 3,
        ];

        // Connection candidates: first try configured account, then fallback
        $connectionCandidates = [
            // 1. Configured dynamically in config/database.php (webtomdb on server, tomwebdbnavicat on dev)
            ['host' => $dbConfig['host'], 'user' => $dbConfig['user'], 'pass' => $dbConfig['pass']],
            // 2. Server 240 local account (webtomdb)
            ['host' => 'localhost', 'user' => 'webtomdb', 'pass' => '@TOM$DataBase10832'],
            ['host' => '127.0.0.1', 'user' => 'webtomdb', 'pass' => '@TOM$DataBase10832'],
            ['host' => '192.168.111.240', 'user' => 'webtomdb', 'pass' => '@TOM$DataBase10832'],
            // 3. Remote/LAN account (tomwebdbnavicat)
            ['host' => '192.168.111.240', 'user' => 'tomwebdbnavicat', 'pass' => '@TOM$NavicatDB10832'],
            ['host' => 'localhost', 'user' => 'tomwebdbnavicat', 'pass' => '@TOM$NavicatDB10832'],
            ['host' => '127.0.0.1', 'user' => 'tomwebdbnavicat', 'pass' => '@TOM$NavicatDB10832'],
        ];

        $lastException = null;
        $attempted = [];

        foreach ($connectionCandidates as $cand) {
            $key = "{$cand['user']}@{$cand['host']}";
            if (isset($attempted[$key])) continue;
            $attempted[$key] = true;

            try {
                $dsn = "mysql:host={$cand['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
                $this->pdo = new PDO($dsn, $cand['user'], $cand['pass'], $options);
                $this->pdo->exec("SET time_zone = '+07:00'");
                return; // Connected successfully!
            } catch (PDOException $e) {
                $lastException = $e;
            }
        }

        throw new PDOException("Database Connection Error: " . ($lastException ? $lastException->getMessage() : "Unable to connect"), (int)($lastException ? $lastException->getCode() : 0));
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
}
