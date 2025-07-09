<?php


// $title = "Welcome to Contact Page!";
// echo render("contact", compact("title"));

class ContactController
{
    public $title = "Contact page";

    public function __construct()
    {
        echo render("contact", ["title"=>$this->title]);
    }

    public function index()
    {
       
    }
}