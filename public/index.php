<!-- <ul>
    <li><a href="/">Home</a></li>
    <li><a href="/contact">Contact</a></li>
</ul> -->
<?php
require_once dirname(__DIR__)."/bootstrap/app.php";

// $uri = $_SERVER['REQUEST_URI'];
// function uri() {
//     return trim($_SERVER['REQUEST_URI'], '/');
// }
// $request = $uri;
// $request = uri();
// echo $request;
// $routes = require_once dirname(__DIR__)."/config/routes.php";

// if (array_key_exists($request, $routes)) {
//     require_once dirname(__DIR__, 1) . "/App/Controllers/$routes[$request].php";
// }else{
//     require_once dirname(__DIR__, 1) . "/App/Controllers/ErrorController.php";
// }

// function render($view) {
//     ob_start();
//     // file_get_contents($filename);

//     $result = ob_get_clean();
//     return $result;
// }


// switch($request) {
//     case "":
//         // Code to be executed if n=label1
//         // echo "<h1>Home page</h1>";
//         require_once dirname(__DIR__)."/App/Controllers/HomeController.php";
//         break;
//     case "contact":
//         // Code to be executed if n=label2
//         // echo "<h1>Contact page</h1>";
//         require_once dirname(__DIR__)."/App/Controllers/ContactController.php";
//         break;
//     default:
//         // Code to be executed if n is different from all label
//         echo "<h1>404</h1>";
//     }