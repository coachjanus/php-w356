<?php 

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Http\BaseController;
use App\Models\Brand;

use App\Core\Http\{Request, Response};
use App\Core\Database\Connection;

class BrandController extends BaseController
{
    protected string $layout = "admin";
    protected $model;
    private Response $response;

    public function __construct(private Request $request)
    {
        parent::__construct();
        $this->model = new Brand();
        $this->request = $request;
    }

    public function index()
    {
        $title = "All brands";

        // $db = Connection::connect();
        // $sql = "INSERT INTO brands(name, description) values (:name, :description)";

        // $data = array('name' => 'Black dog', 'description' =>  'Black dog description');

        // $stmt = $db->prepare($sql);
        // $res = $stmt->execute($data);
        // var_dump($db);

        // $sql = "SELECT * FROM brands";
        // $statement = $db->prepare($sql);
        // $statement->execute();
        // $brands = $statement->fetchAll(\PDO::FETCH_CLASS);
        // $this->model = new Brand();

 
        $brands = $this->model->select(['id', 'name'])->all();

        $content = $this->view()->render(view: 'admin/brands/index', context: compact('title',  'brands'));

        $this->response = new Response($content);
        $this->response->send();
        
    } 

    public function create()
    {
        $title = "New brand";
        $content = $this->view()->render(view: 'admin/brands/create', context: compact(var_name: 'title'));
        $this->response = new Response($content);
        $this->response->send();
    }


    /**
     * Store a new user in the database.
     */
    public function store()
    {
        // $db = Connection::connect();
        // $sql = "INSERT INTO brands(name, description) values (:name, :description)";

        // $data = array('name' => $this->request->get('name'), 'description' =>  $this->request->get('description'));

        // $stmt = $db->prepare($sql);
        // $res = $stmt->execute($data);

        $this->model->insert(['name' => $this->request->get('name'), 'description' => $this->request->get('description')]);

        return Request::redirect('/admin/brands');
    }

    public function edit($params)
    {
        extract($params);
        $title = "Edit brand";
        $brand = $this->model->get(id: $id);
        $content = $this->view()->render(view: 'admin/brands/edit', context: compact( 'title', 'brand'));
        $this->response = new Response($content);
        $this->response->send();
    }

    public function update()
    {
        $this->model->update(['id' => $this->request->get('id'), 'name' => $this->request->get('name'), 'description' => $this->request->get('description')]);

        $this->redirect('/admin/brands');
    }

    public function destroy($params)
    {
        extract($params);
        $this->model->delete($id);
        return $this->redirect('/admin/brands');
    }

}