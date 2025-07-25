<?php

use App\Controllers\{HomeController, AboutController, ContactController};

use App\Controllers\Admin\{BrandController, CategoryController, SectionController, Dashboard};

use App\Controllers\Api\ApiController;
// use Controllers\Admin\Dashboard;

// Define routes
$router->get('', [HomeController::class, 'index']);
$router->get('about', [AboutController::class, 'index']);
$router->get('contact', [ContactController::class, 'index']);

$router->get('admin', [Dashboard::class, 'index']);

$router->get('admin/brands', [BrandController::class, 'index']);
$router->get('admin/brands/create', [BrandController::class, 'create']);
$router->post('admin/brands/store', [BrandController::class, 'store']);

// Define routes with parameters
$router->get('admin/brands/edit/{id}', [BrandController::class, 'edit']);
$router->post('admin/brands/update', [BrandController::class, 'update']);

$router->post('admin/brands/destroy/{id}', [BrandController::class, 'destroy']);



$router->get('admin/categories', [CategoryController::class, 'index']);
$router->get('admin/categories/create', [CategoryController::class, 'create']);
$router->post('admin/categories/store', [CategoryController::class, 'store']);
$router->get('admin/categories/edit/{id}', [CategoryController::class, 'edit']);
$router->post('admin/categories/update', [CategoryController::class, 'update']);
$router->post('admin/categories/destroy/{id}', [CategoryController::class, 'destroy']);


$router->get('admin/sections', [SectionController::class, 'index']);


$router->get('api/products', [ApiController::class, 'getProducts']);