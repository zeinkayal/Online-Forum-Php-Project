<?php
namespace App\DAO;
use PDO;
use PDOException;
use App\Entity\User;
class UserDAO{
    private PDO $db;
    public function __construct(PDO $db){
        $this->db=$db;
    }
    public function findUserById(int $id):?User{
       $stmt= $this->db->prepare("SELECT * FROM users WHERE id=:id ");
       $stmt->execute(['id'=>$id]);
       $row=$stmt->fetch();
       if(!$row){return null;}
       return User::hydrateFromDatabase($row);
    }
    public function findUserByEmail(String $email):?User{
        $stmt=$this->db->prepare("SELECT * FROM users WHERE email=:email");
        $stmt->execute(['email'=>$email]);
        $row=$stmt->fetch();
        if(!$row){return null;}
        return User::hydrateFromDatabase($row);
    }
    public function findUserByUserName(String $username){
        $stmt=$this->db->prepare("SELECT * FROM users WHERE username=:username");
        $stmt->execute(['username'=>$username]);
        $row=$stmt->fetch();
        if(!$row){return null;}
        return User::hydrateFromDatabase($row);
    }

    public function saveUserToDatabase(User $user){
        try{
        $this->db->beginTransaction();
        $stmt=$this->db->prepare("INSERT INTO users (username,email,password_hash,created_at) 
        VALUES(:username,:email,:password_hash,:created_at)");
            $stmt->execute([
                'username'=> $user->getUserName(),
                'email'=> $user->getEmail(),
                'password_hash'=>$user->getPasswordHash(),
                'created_at'=>$user->getCreatedAt()->format("Y-m-d H:i:s")
            ]);
            $this->db->commit();
        }catch(PDOException $e){
            $this->db->rollBack();
            if ($e->getCode() === '23000') {
            throw new \Exception($e->getMessage());
            }
            throw $e;

        }
    }
} 
?>