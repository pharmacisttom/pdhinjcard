<?php
$config = require __DIR__ . '/config/database.php';
$db = $config['himpro'];

try {
    $pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}", $db['user'], $db['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SHOW COLUMNS FROM opd.opd");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "opd.opd:\n" . implode(", ", $cols) . "\n\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
