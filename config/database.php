<?php

// Server 192.168.111.240 uses local MySQL account (webtomdb)
// Developer/XAMPP machines connect to the server MySQL by IP (tomwebdbnavicat)
$server_ips = ['192.168.111.240'];
$current_host = $_SERVER['HTTP_HOST'] ?? '';
$current_server_addr = $_SERVER['SERVER_ADDR'] ?? ($_SERVER['LOCAL_ADDR'] ?? '');
$is_server = in_array($current_server_addr, $server_ips, true)
    || strpos($current_host, '192.168.111.240') === 0;

$app_db = 'pdhinjcard';
if ($is_server) {
    $app_host = 'localhost';
    $app_user = 'webtomdb';
    $app_pass = '@TOM$DataBase10832';
} else {
    $app_host = '192.168.111.240';
    $app_user = 'tomwebdbnavicat';
    $app_pass = '@TOM$NavicatDB10832';
}

return [
    'app' => [
        'host' => $app_host,
        'dbname' => $app_db,
        'user' => $app_user,
        'pass' => $app_pass,
        'charset' => 'utf8mb4'
    ],
    'himpro' => [
        'host' => '192.168.111.251',
        'dbname' => 'hos',
        'user' => 'web_ptom',
        'pass' => '@TOM$HimproDataBase10832',
        'charset' => 'tis620'
    ]
];
