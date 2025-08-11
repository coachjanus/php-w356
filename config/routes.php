<?php

use App\Controllers\{HomeController, AboutController, ContactController, ProfileController, CartController};

use App\Controllers\Admin\{BrandController, BadgeController, CategoryController, SectionController, Dashboard, ProductController, RoleController, UserController};


use App\Controllers\RegisterController;
use App\Controllers\LoginController;
use App\Models\Role;
use App\Controllers\Api\ApiController;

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

// BadgeController
$router->get('admin/badges', [BadgeController::class, 'index']);
$router->get('admin/badges/create', [BadgeController::class, 'create']);
$router->post('admin/badges/store', [BadgeController::class, 'store']);

$router->get('admin/categories', [CategoryController::class, 'index']);
$router->get('admin/categories/create', [CategoryController::class, 'create']);
$router->post('admin/categories/store', [CategoryController::class, 'store']);
$router->get('admin/categories/edit/{id}', [CategoryController::class, 'edit']);
$router->post('admin/categories/update', [CategoryController::class, 'update']);
$router->post('admin/categories/destroy/{id}', [CategoryController::class, 'destroy']);

// ProductController
$router->get('admin/products', [ProductController::class, 'index']);
$router->get('admin/products/create', [ProductController::class, 'create']);
$router->post('admin/products/store', [ProductController::class, 'store']);

$router->get('admin/products/edit/{id}', [ProductController::class, 'edit']);
$router->post('admin/products/update', [ProductController::class, 'update']);
$router->post('admin/products/destroy/{id}', [ProductController::class, 'destroy']);

$router->get('admin/sections', [SectionController::class, 'index']);
$router->get('admin/sections/create', [SectionController::class, 'create']);
$router->post('admin/sections/store', [SectionController::class, 'store']);

$router->get('admin/roles', [RoleController::class, 'index']);
$router->get('admin/roles/create', [RoleController::class, 'create']);
$router->post('admin/roles/store', [RoleController::class, 'store']);


$router->get('admin/users', [UserController::class, 'index']);
$router->get('admin/users/create', [UserController::class, 'create']);
$router->post('admin/users/store', [UserController::class, 'store']);

$router->get('admin/users/edit/{id}', [UserController::class, 'edit']);
$router->post('admin/users/update', [UserController::class, 'update']);

$router->post('admin/users/destroy/{id}', [UserController::class, 'destroy']);



$router->get('api/products', [ApiController::class, 'getProducts']);
$router->get('api/categories', [ApiController::class, 'getCategories']);

$router->get('cart', [CartController::class, 'index']);
$router->post('api/checkout', [CartController::class, 'checkout']);
$router->get('orders', [CartController::class, 'orders']);



$router->get('auth/register', [RegisterController::class, 'index']);
$router->post('auth/signup', [RegisterController::class, 'signup']);

$router->get('auth/login', [LoginController::class, 'index']);
$router->post('auth/signin', [LoginController::class, 'signin']);
$router->get('auth/logout', [LoginController::class, 'logout']);

$router->get('profile', [ProfileController::class, 'index']);