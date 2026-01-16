<?php
class User extends Model{
public function getUserByUsername($username){
    $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


    public function createUser($username,$email,$password,$role='admin'){
$hashed = password_hash($password,PASSWORD_BCRYPT);
$stmt=$this->db->prepare("INSERT INTO users (username,email,password,role) VALUES (:username,:email,:password,:role)");    
return $stmt->execute([
       'username'=>$username,
       'email'=>$email,
       'password'=>$password,
       'role'=>$role
    ]);
    
    }
}