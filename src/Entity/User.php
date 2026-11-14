<?php 
namespace App\Entity;
Use DateTimeImmutable;
class User{
private ?int $id=null;
private String $username;
private String $passwordHash;
private String $email;
private DateTimeImmutable $createdAt;
public function __construct(String $username,String $email,String $passwordHash){
    $this->username=$username;
    $this->passwordHash=$passwordHash;
    $this->email=$email;
    $this->createdAt=new DateTimeImmutable("now");
}
public static function hydrateFromDatabase(array $row) : self {
    $user=new self($row['username'],$row['email'],$row['password_hash']);
    $user->id=$row['id'];
    $user->createdAt=new DateTimeImmutable($row['created_at']);
    return $user;
}
public function getId(): ?int { return $this->id; }
public function getUserName():String{return $this->username;}
public function getEmail(): string { return $this->email; }
public function getPasswordHash(): string { return $this->passwordHash; }
public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}
?>