<?php declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Http\{Response, BaseController};


class Dashboard extends BaseController
{
    protected string $layout = "admin";
    protected $response;
    public function index()
    {
        $title = "Admin panel";
        

        $content = $this->view()->render('admin/index', compact("title"));

        $this->response = new Response($content);
        $this->response->send();
    
    } 
}
