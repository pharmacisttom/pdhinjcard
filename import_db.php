<?php
$config = require __DIR__ . '/config/database.php';
$db = $config['app'];

try {
    $pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}", $db['user'], $db['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = file_get_contents(__DIR__ . '/database/pdh_injection.sql');
    $pdo->exec($sql);
    
    echo "Import successful!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
