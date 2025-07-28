<?php
declare(strict_types=1);

namespace App\Controllers\Admin;
 
use App\Core\Http\{Request, BaseController, Response};
use App\Models\Section;

class SectionController extends BaseController
{
    protected string $layout = "admin";
    protected $model;
    private Response $response;

    public function __construct(private Request $request)
    {
        parent::__construct();
        $this->request = $request;
        $this->model = new Section();
    }

    public function index()
    {
        $sections = $this->model->select()->all();
        $title = "All sections";

        $content = $this->view()->render('admin/sections/index', compact("title",'sections'));
        $this->response = new Response($content);
        $this->response->send();
    }
    
    public function create()
    {
        $title = "New section";
        

        $content = $this->view()->render('admin/sections/create', compact("title"));
        $this->response = new Response($content);
        $this->response->send();
    }

    public function store()
    {
        $this->model->insert(['name' => $this->request->get('name')]);

        // return $this->redirect('/admin/sections');
        return Request::redirect('/admin/sections');

    }

    public function show($params)
    {
        extract($params);
    }

    public function edit($params)
    {
        extract($params);
        $section = $this->section->first($id);
        return $this->render('admin/sections/edit', ['section' => $section ]);
       
    }

    public function update1($params)
    {
        extract($params);
        $this->section->id = $id;
        $this->section->name = $this->request->name;
        $this->section->save();  
        $this->redirect('admin/sections');
    }

    public function update()
    {
        
        $this->section->id = $this->request->id;
        $this->section->name = $this->request->name;
        $this->section->save();  
    }


    public function destroy($params)
    {
        extract($params);
        $this->section->delete($id);
    }

}