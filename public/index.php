<?php 
spl_autoload_register(function($class){
    $prefix='App\\';
    $base_dir=__DIR__."/../src/";
    $len=strlen($prefix);
    if(strncmp($prefix,$class,$len)!==0){return;}
    $relative_class=substr($class,$len);
    $file=$base_dir.str_replace('\\','/',$relative_class) . '.php';
    if(file_exists($file)){
        require_once $file;
    }
});
session_start();
use App\Database\InitializePDO;
use App\DAO\UserDAO;
use App\Controllers\AuthController;
use App\Services\UserService;
$pdo=InitializePDO::getInstance();
$userDAO=new UserDAO($pdo);
$userService=new UserService($userDAO);
$authController=new AuthController($userService);
$requestUri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$method=$_SERVER['REQUEST_METHOD'];
switch($requestUri){
    case '/':
        require_once __DIR__ . "/../Views/home.php";
        break;
    case '/posts':
    case '/posts/create':
    case '/posts/show':
    case '/posts/edit':
    case '/posts/delete':
        $postDAO = new App\DAO\PostDAO($pdo);
        $postService = new App\Services\PostService($postDAO);
        $postController = new App\Controllers\PostController($postService);
        $postController->handle($requestUri, $method);
        break;
    case '/login':
        if ($method === 'GET') {
            $authController->showLoginForm();
        } elseif ($method === 'POST') {
            $authController->login();
        }
        break;
    case '/register':
        if ($method === 'GET') {
            $authController->showRegisterationForm();
        } elseif ($method === 'POST') {
            $authController->register();
        }
        break;
    case '/logout':
        $authController->logout();
        break;
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
?>