<?php


// $title = "Welcome to About Page!";
// echo render("about", compact("title"));

class AboutController
{
    public $title = "Welcome to About Page!";

    public function __construct()
    {
        echo render("about", ["title"=>$this->title]);
    }

    private function index()
    {
       
    }
}