<?php

namespace App\Controllers\Admin;

// use Core\{BaseController, Request, Rule, Validator};

use App\Core\Http\{Request, BaseController, Response};
use App\Models\{Role, User};

use App\Core\Traits\Helpers;
use App\Core\{Session};
class UserController extends BaseController
{
    use Helpers;

    protected string $layout = "admin";
    protected $model;
    
    private $response;

    public function __construct(private Request $request)
    {
        parent::__construct();
        $this->request = $request;
        $this->model = new User();
    }

    public function index()
    {

        $title = "All users";

        $users = $this->model->select([
            "users.*", 
            "roles.name as role", 
            "roles.id as roleId", 
            
        ])
        ->join([
            "roles"=>"role_id"
        ])->all();

        $content = $this->view()->render(view: 'admin/users/index', context: compact( 'title', 'users'));
        $this->response = new Response($content);
        $this->response->send();
        
    }

    public function create()
    {
        $title = "New user";
        $roles = (new Role())->selectAll();

        $content = $this->view()->render(view: 'admin/users/create', context: compact( 'title', 'roles'));
        $this->response = new Response($content);
        $this->response->send();

        
    }

    public function store()
    {
        $status = $this->request->get('status') ? 1 : 0;
        $password = $this->getHash($this->request->get('password'));

        try{
            $this->model->insert([
            'name' => $this->request->get('name'), 
            'email' => $this->request->get('email'), 
            'role_id' => $this->request->get('role_id'),
            'status' => $status,
            'password' => $password,
        ]);
        Session::instance()->message('success', 'User created successfully!');
        }catch(\Exception $e){
            Session::instance()->message('error', $e->getMessage());
        }
        
        
        return $this->redirect('/admin/users');

    }

    public function edit($params)
    {
        extract($params);
        
        $user = $this->model->get(id: $id);
        $roles = (new Role())->selectAll();

        $content = $this->view()->render(view: 'admin/users/edit', context: compact( 'title', 'roles', 'user'));
        $this->response = new Response($content);
        $this->response->send();

       
    }

    public function update()
    {
        $status = $this->request->get('status')? 1: 0;
        try{
            $this->model->update([
            'id' => $this->request->get('id'),
            'name' => $this->request->get('name'),
            'email' => $this->request->get('email'), 
            'role_id' => $this->request->get('role_id'),
            'status' => $status
        ]);
        Session::instance()->message('success', 'User updated successfully!');
        }
        catch(\Exception $e){
            Session::instance()->message('error', $e->getMessage());
        }
        
        $this->redirect('/admin/users');

        
    }
}
