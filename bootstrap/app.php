<?php

function uri() {
    return trim($_SERVER['REQUEST_URI'], '/');
}
// $request = $uri;
$request = uri();
// echo $request;
$routes = require_once dirname(__DIR__, 1)."/config/routes.php";

if (array_key_exists($request, $routes)) {
    require_once dirname(__DIR__, 1) . "/App/Controllers/$routes[$request].php";
}else{
    require_once dirname(__DIR__, 1) . "/App/Controllers/ErrorController.php";
}

function render($view) {
    ob_start();
    // file_get_contents($filename);

    $result = ob_get_clean();
    return $result;
}