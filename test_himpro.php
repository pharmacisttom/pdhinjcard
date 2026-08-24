<?php
$config = require __DIR__ . '/config/database.php';
$dbConfig = $config['himpro'];
$dsn = "mysql:host={$dbConfig['host']};charset={$dbConfig['charset']}";
$pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec("SET NAMES {$dbConfig['charset']}");

$keyword = "จตุพล";
$keywordTis = @iconv("UTF-8", "TIS-620//IGNORE", $keyword);

$stmt = $pdo->prepare("
    SELECT hn, cardid, pttitle, ptfname, ptlname 
    FROM pt.pt 
    WHERE ptfname LIKE :kw 
    LIMIT 20
");
$stmt->execute(['kw' => '%' . $keywordTis . '%']);
$results = $stmt->fetchAll();

foreach ($results as $row) {
    echo $row['hn'] . " - " . iconv("TIS-620", "UTF-8", $row['pttitle']) . iconv("TIS-620", "UTF-8", $row['ptfname']) . " " . iconv("TIS-620", "UTF-8", $row['ptlname']) . "\n";
}
echo "Total: " . count($results) . "\n";
