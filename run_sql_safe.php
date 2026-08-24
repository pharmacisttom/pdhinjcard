<?php
$config = require __DIR__ . '/config/database.php';
$db = $config['app'];

try {
    $pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}", $db['user'], $db['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    foreach($tables as $table) {
        $pdo->exec("DROP TABLE `$table`");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

    $sql = file_get_contents(__DIR__ . '/database/pdh_injection_no_fk.sql');
    
    // Quick and dirty split by ; for execution, avoiding ; inside strings is hard but our schema doesn't have ; in values mostly except maybe patient instruction but let's just use PDO multi-query but fetch errors
    
    // Instead of splitting, we can use PDO to execute and then check if all tables were created.
    // To properly catch errors in multi-statements with PDO:
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    do {
        // Iterate through all rowsets to catch any errors that happened after the first statement
    } while ($stmt->nextRowset());
    
    echo "Done executing. Let's verify tables:\n";
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    print_r($tables);
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
