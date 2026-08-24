<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $protocol . $host . '/pdhinjcard';

return [
    'base_url' => $baseUrl,
    'app_name' => 'PDH Injection Card',
    'hospital_name' => 'Pluakdaeng Hospital',
    'timezone' => 'Asia/Bangkok'
];
