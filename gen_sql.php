<?php
    $sql = file_get_contents(__DIR__ . '/database/pdh_injection.sql');
    
    $lines = explode("\n", $sql);
    $newLines = [];
    
    foreach ($lines as $line) {
        // Skip constraint lines
        if (preg_match('/CONSTRAINT\s+`[^`]+`\s+FOREIGN\s+KEY/', $line)) {
            continue;
        }
        $newLines[] = rtrim($line, "\r");
    }
    
    $sqlFixed = implode("\n", $newLines);
    // Fix trailing comma before closing parenthesis of a table definition
    $sqlFixed = preg_replace('/,(\s*\n\s*\)\s*ENGINE=InnoDB)/m', '$1', $sqlFixed);
    
    file_put_contents(__DIR__ . '/database/pdh_injection_no_fk.sql', $sqlFixed);
    echo "Generated database/pdh_injection_no_fk.sql";
