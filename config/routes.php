<?php

// return [
//     "" => "HomeController",
//     "contact" => "ContactController",
//     "about" => "AboutController"
// ];

$router->get('', "App\Controllers\HomeController", 'index');
$router->get('about', "App\Controllers\AboutController", 'index');
$router->get('contact', "App\Controllers\ContactController", 'index');
$router->get('admin', "App\Controllers\Admin\Dashboard", 'index');