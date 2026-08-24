<?php
$config = require __DIR__ . '/config/database.php';
$dbConfig = $config['app'];
$dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
try {
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
    $stmt = $pdo->query("SHOW COLUMNS FROM drug_injection_master LIKE 'reference_link'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE drug_injection_master ADD COLUMN reference_link VARCHAR(255) NULL AFTER patient_instruction");
        echo "Added reference_link column.\n";
    } else {
        echo "reference_link already exists.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
