<?php

// 1. Ativa a exibição de erros no ambiente local para nos ajudar a programar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Inicializa o Autoloader do Composer para carregar as classes do MVC
require_once __DIR__ . '/../vendor/autoload.php';

// 3. Lê o arquivo .env e isola as configurações
$envPath = __DIR__ . '/../.env';
$config = [];
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // Ignora comentários
        list($name, $value) = explode('=', $line, 2);
        $config[trim($name)] = trim($value, '"\' ');
    }
}

// 4. 🔥 A MÁGICA BI-AMBIENTE: Detecta se está rodando no PC ou na Hostinger
$isLocal = ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1');

if ($isLocal) {
    define('URL_BASE', $config['LOCAL_URL'] ?? 'http://localhost/novadigital/public/');
    define('DB_HOST',  $config['LOCAL_DB_HOST'] ?? 'localhost');
    define('DB_NAME',  $config['LOCAL_DB_NAME'] ?? '');
    define('DB_USER',  $config['LOCAL_DB_USER'] ?? 'root');
    define('DB_PASS',  $config['LOCAL_DB_PASS'] ?? '');
} else {
    define('URL_BASE', $config['PROD_URL'] ?? 'https://8ou80.com');
    define('DB_HOST',  $config['PROD_DB_HOST'] ?? 'localhost');
    define('DB_NAME',  $config['PROD_DB_NAME'] ?? 'u738627255_marketing');
    define('DB_USER',  $config['PROD_DB_USER'] ?? 'u738627255_yato_marketing');
    define('DB_PASS',  $config['PROD_DB_PASS'] ?? 'iGui2026@');
}

// No final do seu public/index.php, adicione:
require_once __DIR__ . '/../routes/web.php';

