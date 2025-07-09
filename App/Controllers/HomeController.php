<?php

// $title = "Home page";
// echo render("index", compact("title"));

class HomeController
{
    public $title = "Home page";

    // public function __construct()
    // {
    //     echo render("index", ["title"=>$this->title]);
    // }

    public function index()
    {
        echo render("index", ["title"=>$this->title]);
    }
}