<?php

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