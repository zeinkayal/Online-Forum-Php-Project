<?php 
namespace App\Services;
use App\DAO\UserDAO;
use App\Entity\User;
use Exception;

class UserService{
    private UserDAO $userDAO;
    public function __construct (UserDAO $userDAO){
     $this->userDAO=$userDAO;
    }
    public function registerUser(Array $userDTO){
    $user = new User($userDTO['username'],$userDTO['email'],$userDTO['passwordHash']);
    $this->userDAO->saveUserToDatabase($user);
    }
    public function login(String $email , String $password):User{
    
    $user=$this->userDAO->findUserByEmail($email);
    if(!$user){
        throw new \Exception("email not registered");
    }
    if(!password_verify($password,$user->getPasswordHash())){
        throw new \Exception("Password not correct");
    }
    return $user;
    }
    
}
?>