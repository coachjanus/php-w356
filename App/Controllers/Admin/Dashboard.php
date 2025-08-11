<?php declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Http\{Response, Request, BaseController};


use App\Models\{User, Role};
use App\Core\Session;


class Dashboard extends BaseController
{
    protected string $layout = "admin";
    protected $response;
    protected $user;
    protected $role;
    
    public function __construct(private Request $request) {
        parent::__construct();
        $this->request = $request;
        $this->user = new User();
        $this->isGranted();
    }

    public function isGranted()
    {
        $userId = Session::instance()->get('userId');

        if($userId) {
            $user = $this->user->get($userId);
            $role = (new Role())->get($user->role_id); 
            if ($role->name == 'admin') {
                return true;
            }
            return $this->redirect('/profile');
        } 
        return $this->redirect('/login');
    }

    public function index()
    {
        $title = "Admin panel";
        
        $content = $this->view()->render('admin/index', compact("title"));

        $this->response = new Response($content);
        $this->response->send();
    
    } 
}
