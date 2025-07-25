<?php

namespace App\Controllers;
use App\Core\Http\{Response, BaseController};
class AboutController extends BaseController
{
    protected $response;
    protected string $layout = "app";


    public function index()
    {
        $title = "Welcome to About Page!";

        $content = $this->view()->render('about/index', compact("title"));

        $this->response = new Response($content);
        $this->response->send();
       
    }
}