<?php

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

$routes = require_once dirname(__DIR__, 1)."/config/routes.php";


// $request = uri();
$request = trim(uri(), '/');

// if (array_key_exists($request, $routes)) {
//     require_once dirname(__DIR__, 1) . "/App/Controllers/$routes[$request].php";
// }else{  
//     require_once dirname(__DIR__, 1) . "/App/Controllers/ErrorController.php";
// }

if (array_key_exists($request, $routes)) {
    require_once dirname(__DIR__)."/App/Controllers/$routes[$request].php";
    $controller = new $routes[$request]();
    $controller->index();
} else {
    require_once dirname(__DIR__)."/App/Controllers/ErrorController.php";
    $controller = new ErrorController();$controller->index();

}
