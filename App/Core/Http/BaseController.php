<?php declare(strict_types=1);

namespace App\Core\Http;

use App\Core\Kernel;
use App\Core\Renderer\View;

class BaseController
{
    private View $view;
    protected string $layout;

    private Response $response;

    public function __construct() 
    {
        $templates = Kernel::projectDir()."/views";
        $this->view = new View(path: $templates, layout: $this->layout);
    }

    public static function redirect($location)
    {
        header('Location: http://'.$_SERVER['HTTP_HOST'].$location);
        exit();
    }
    protected function view(): View
    {
        return $this->view;
    }

    protected function render($path, $context)
    {
        $content = $this->view->render($path, $context);
        return $content;
    }
    
}
