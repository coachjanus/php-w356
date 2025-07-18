<?php declare(strict_types=1);

require_once 'Autoloader.php';

use App\Core\Http\{Request, Response};

use App\Core\DotEnv;

use App\Core\Kernel;


(new DotEnv(dirname(__DIR__) . '/.env'))->load();


function uri() {
    return trim($_SERVER['REQUEST_URI'], '/');
}


function render($view, $context = []) {
    ob_start();
    $content = template($view, $context);
    $layout = dirname(__DIR__)."/views/layouts/app.php";
    require_once($layout);
    return str_replace("{{ content }}", $content, ob_get_clean());
}
function template($view, $context) {
    $file = dirname(__DIR__)."/views/$view.php";
    ob_start();
    extract($context);
    include($file);
    return ob_get_clean();
}

// $routes = require_once dirname(__DIR__, 1)."/config/routes.php";



// // $request = trim(uri(), '/');

// $request = new Request();
// $req = $request->uri();
// if (array_key_exists($req, $routes)) {
//     require_once dirname(__DIR__)."/App/Controllers/$routes[$req].php";
//     $controller = new $routes[$req]();
//     $controller->index();
// } else {
//     require_once dirname(__DIR__)."/App/Controllers/ErrorController.php";
//     $controller = new ErrorController();$controller->index();
// }


$kernel = new Kernel(enviroment: getenv(name: 'APP_ENV'));

$request = new Request();
$response = $kernel->handler($request);