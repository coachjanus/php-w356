<?php declare(strict_types=1);

require_once 'Autoloader.php';

use App\Core\Router\Router;
use App\Core\DotEnv;
use App\Core\Kernel;

(new DotEnv(filename: dirname(path: __DIR__) . '/.env'))->load();

define('ROOT', dirname(__DIR__));
const MEDIA = '/storage';
define('STORAGE', $_SERVER['DOCUMENT_ROOT'].MEDIA);

$kernel = new Kernel(environment: getenv(name: 'APP_ENV'));

if (php_sapi_name() != 'cli') {
    $kernel->run();
}
