<?php

declare(strict_types=1);

use App\Core\Router;
use App\Core\Database;
use App\Core\Session;
use App\Core\Config;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$config = require __DIR__ . '/../config/config.php';
Config::init($config);

$dbConfig = $config['db'] ?? [];
Database::init($dbConfig);
Session::start();

$route = $_GET['r'] ?? 'map/index';

$router = new Router();
$router->dispatch($route);
