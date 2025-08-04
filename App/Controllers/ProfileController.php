<?php
namespace App\Controllers;

// use Core\Interfaces\AuthInterface;
use App\Core\Http\{BaseController, Request, Response};
use App\Core\{Session};
use App\Models\{User};

class ProfileController extends BaseController //implements AuthInterface
{

    protected string $layout = 'app';    

    protected $model;
    private $response;
    private $userId;
    private $user;

    public function __construct(private Request $request){
        parent::__construct();
        $this->request = $request;
        $this->model = new User();

        $this->userId = Session::instance()->get('userId');

        $this->user = $this->model->get($this->userId);

        // $this->isGranted();
    }


    public function isGranted(string $name = 'customer'):bool
    {
        if (!$this->user) {
            $this->redirect('/login');
        }
        return true;
    }

    public function index()
    {
        $title = 'Your Profile';

        $content = $this->view()->render(
            'profile/index', 
            [
                "title"=>$title,
                "user"=>$this->user
                ]
            );
        $this->response = new Response($content);
        $this->response->send();
        
    }


    // public function orders()
    // {
    //     $uid = $this->user->id;
    //     $orders = (new Order)->select()->where("user_id='$uid'")->get();
    //     $this->render('profile/orders', ['user' => $this->user, 'orders'=>$orders]);
    // }

}