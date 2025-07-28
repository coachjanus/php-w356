<?php

namespace App\Controllers;
use App\Core\Http\{Response, BaseController};


class ContactController extends BaseController
{
    protected $response;
    protected string $layout = "app";

    public function index()
    {
        $title = "Welcome to Contact page!";

        $content = $this->view()->render('contact/index', compact("title"));

        $this->response = new Response($content);
        $this->response->send();
       
    }
}