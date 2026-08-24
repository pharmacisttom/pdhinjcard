<?php
$_GET['q'] = 'จตุพล';

// Simulate the PatientController::searchApi logic
require __DIR__ . '/vendor/autoload.php';
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) { return; }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) { require $file; }
});

$himpro = new \App\Services\HimproAdapter();
$patients = $himpro->searchPatient($_GET['q']);

$results = array_map(function($p) {
    return [
        'id' => $p['hn'],
        'text' => $p['hn'] . ' - ' . $p['prefix'] . $p['fname'] . ' ' . $p['lname']
    ];
}, $patients);

echo "Found: " . count($results) . "\n";
$json = json_encode(['results' => $results]);
if ($json === false) {
    echo "JSON Encode Error: " . json_last_error_msg() . "\n";
} else {
    echo "JSON OK\n";
}
