<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Http\{Response, BaseController};
// use App\Core\Renderer\View;

class HomeController extends BaseController
{
    protected $response;
    protected string $layout = "app";
    
    // private View $view;
    public function __construct()
    {
        // $templates = dirname(__DIR__, 2)."/views";
        // $this->view = new View(path: $templates, layout: $this->layout);
        parent::__construct();
    }

    public function index()
    {
        $title = "Welcome to Home Page!";
        
        $content = $this->view()->render('home/index', compact("title"));

        $this->response = new Response($content);
        $this->response->send();
    }
}
