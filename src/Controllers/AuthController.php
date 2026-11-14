<?php 
namespace App\Controllers;
use App\Services\UserService;
use Exception;

class AuthController{
    private UserService $userService;
    public function __construct(UserService $userService){
       $this->userService=$userService;
    }
    public function showLoginForm(){
        require_once __DIR__."../../../Views/auth/login.php";
    }
    public function showRegisterationForm(){
        require_once __DIR__."../../../Views/auth/register.php";
    }
    public function register(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            try{
                $username=$_POST['username']??'';
                $email=$_POST['email']??'';
                $password=$_POST['password']??'';
                if(empty($username)||empty($email)||empty($password)){
                    throw new \Exception("All fields must be filled");
                }
                if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                    throw new \Exception("Incorrect email format");
                }
                $passwordHash=password_hash($password,PASSWORD_BCRYPT);
                $userDTO=[
                    'username'=>$username,
                    'email'=>$email,
                    'passwordHash'=>$passwordHash
                ];
                $this->userService->registerUser($userDTO);
                header("Location: /login");
                exit;
            }catch(\Exception $e){
                $error=$e->getMessage();
                require_once __DIR__."/../../Views/auth/register.php";
            }
        }
    }
    public function login(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            try{
                $email=$_POST['email']??'';
                $password=$_POST['password']??'';
                $user=$this->userService->login($email,$password);
                session_start();
                $_SESSION['user_id']=$user->getId();
                $_SESSION['username']=$user->getUserName();
                header("Location: /");
                exit;
            }catch(\Exception $e){
                $error = $e->getMessage();
                require_once __DIR__ . '/../../Views/auth/login.php';
            }
        }
    }
    public function logout(){
        if(session_status()===PHP_SESSION_NONE){
            session_start();
        }
        $_SESSION=[];
        if(ini_get("session.use_cookies")){
            $params=session_get_cookie_params();
            setcookie(
            session_name(),
            '', 
            time()-42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']);
        }
        session_destroy();
        header("Location: /");
        exit;
    }
}
?>