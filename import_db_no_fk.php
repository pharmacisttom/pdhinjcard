<?php
$config = require __DIR__ . '/config/database.php';
$db = $config['app'];

try {
    $pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}", $db['user'], $db['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop all tables first
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

    // Read the SQL file
    $sql = file_get_contents(__DIR__ . '/database/pdh_injection.sql');
    
    // Remove lines that start with CONSTRAINT ... FOREIGN KEY ...
    // e.g. CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
    // We also need to remove the trailing comma on the previous line if it was the last column before constraints.
    // A simpler way: turn off foreign key checks for the session. But wait, if they don't have the REFERENCES privilege, even turning off foreign key checks won't allow creating tables with foreign keys defined in them.
    // So we must remove them.
    
    $lines = explode("\n", $sql);
    $newLines = [];
    $isCreatingTable = false;
    
    for ($i = 0; $i < count($lines); $i++) {
        $line = $lines[$i];
        if (preg_match('/CONSTRAINT\s+`[^`]+`\s+FOREIGN\s+KEY/', $line)) {
            // It's a constraint line. Do not add to $newLines.
            // Also, we need to remove the trailing comma from the previous line if this was the last constraint.
            // Let's just remove commas from the last line that was actually added if the next line is `) ENGINE`
            continue;
        }
        $newLines[] = $line;
    }
    
    // Now fix trailing commas before `) ENGINE=InnoDB`
    $sqlFixed = implode("\n", $newLines);
    $sqlFixed = preg_replace('/,\s*\n\s*\)\s*ENGINE=InnoDB/m', "\n) ENGINE=InnoDB", $sqlFixed);
    
    // Execute the modified SQL
    $pdo->exec($sqlFixed);
    
    echo "Import successful without Foreign Keys!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
