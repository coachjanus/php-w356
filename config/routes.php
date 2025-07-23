<?php

$router->get('', "App\Controllers\HomeController", 'index');
$router->get('about', "App\Controllers\AboutController", 'index');
$router->get('contact', "App\Controllers\ContactController", 'index');
$router->get('admin', "App\Controllers\Admin\Dashboard", 'index');
$router->get('admin/brands', "App\Controllers\Admin\BrandController", 'index');