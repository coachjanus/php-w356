<?php
class ErrorController
{
    public $title = "404: Page not found!";

    // public function __construct()
    // {
    //     echo render("about", ["title"=>$this->title]);
    // }

    public function index()
    {
       echo render("error", ["title"=>$this->title]);
    }
}
