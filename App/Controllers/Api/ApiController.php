<?php declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Http\{Request, JsonResponse};
use App\Models\{Product, Category, Section};

class ApiController
{

    protected $model;

    public function __construct(private Request $request)
    {
        $this->model = new Product();
        $this->request = $request;
    }


    public function getProducts()
    {
        $products = $this->model->select([
            "products.*", 
            "categories.name as category", 
            "categories.id as categoryId", 
            "brands.name as brand", 
            "brands.id as brandId", 
            "badges.title"
        ])
        ->join([
            "categories"=>"category_id", "brands"=>"brand_id", 
            "badges"=>"badge_id"
        ])->all();

        $response = new JsonResponse($products);
        header('Content-Type: application/json; charset=utf-8');
        
        $response->send();
    }

    public function getCategories()
    {
        $item = new Category();
        $categories = $item->select([
            "categories.*", 
            "sections.name as section", 
            "sections.id as sectionId", 
            
        ])
        ->join([
            "sections"=>"section_id"
        ])->all();

        $response = new JsonResponse($categories);
        header('Content-Type: application/json; charset=utf-8');
        
        $response->send();
    }
}
