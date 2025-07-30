<?php
namespace App\Controllers\Admin;

use App\Core\Http\{Request, BaseController, Response};

use App\Models\{Product, Brand, Badge, Category};
use App\Core\Traits\{Upload};

class ProductController extends BaseController
{
    use Upload;

    protected string $layout = "admin";
    protected $model;
    private Response $response;

    public function __construct(private Request $request)
    {
        parent::__construct();
        $this->request = $request;
        $this->model = new Product();
    }

    public function index()
    {

        $title = "All products";

        $products = $this->model->select(['id', 'name', 'price', 'status'])->all();
        var_export($products);

        $content = $this->view()->render(view: 'admin/products/index', context: compact('title',  'products'));

        $this->response = new Response($content);
        $this->response->send();
        
    }

    public function create()
    {
        $title = "New product";
        $categories = (new Category())->selectAll();    
        $badges = (new Badge())->selectAll();
        $brands = (new Brand())->selectAll();
        

        $content = $this->view()->render(view: 'admin/products/create', context: compact('title','categories', 'badges', 'brands'));

        $this->response = new Response($content);
        $this->response->send();

    }
    public function store()
    {
        $cover = $this->request->get('image');
        $cover = $this->upload($cover, "storage/products");

        $status = $this->request->get('status')? 1 : 0;

        $this->model->insert([
            'name' => $this->request->get('name'), 
            'price' => $this->request->get('price'), 
            'description' => $this->request->get('description'), 
            'category_id' => $this->request->get('category_id'),
            'brand_id' => $this->request->get('brand_id'),
            'badge_id' => $this->request->get('badge_id'),
            'status' => $status,
            'image' => $cover 
        ]);
        return Request::redirect('/admin/products');

    }

    public function edit($params)
    {
        extract($params);
        $title = "Edit product";
        $categories = (new Category())->selectAll();
        
        $badges = (new Badge())->selectAll();
        $brands = (new Brand())->selectAll();

        $product = $this->model->get($id);
        return $this->view()->render(view: 'admin/products/edit', context: compact( 'title', 'product', 'categories', 'badges', 'brands'));
    }

    public function update()
    {
    
        if (!$this->request->get('cover')) {
            $cover = $this->request->get('_cover');
        } else {

            $cover = $this->request->get('cover');

            $cover = $this->upload($cover, "storage/products");

            $segment = explode("/", $this->request->get('_cover'));

            $filename = array_pop($segment);
            
            $path = $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR."storage/products/".$filename;
            unlink($path);

        }

         $this->model->update([
            'id' => $this->request->get('id'),
            'name' => $this->request->get('name'), 
            'category_id' => $this->request->get('category_id'), 
            'cover' => $cover
        ]);

        $this->redirect('/admin/products');

    }
    public function show()
    {

    }
    public function destroy($params)
    {
        extract($params);
        $this->model->delete($id);
        
        $this->redirect('/admin/products');

    }
}