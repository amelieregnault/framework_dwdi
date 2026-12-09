<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\User;
use Framework\Repository;
use PDO;

class UserRepository extends Repository
{
     protected string $associatedClass = User::class; 

     public function authenticate(string $email, string $password): User | false
     {
          $conn = $this->database->getConnection();
          $sql = "SELECT * FROM user WHERE email = :email";
          $stmt = $conn->prepare($sql);
          $stmt->bindParam(':email', $email);
          $stmt->execute();
          $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);
          $result = $stmt->fetch(PDO::FETCH_CLASS);
          if (!$result || !password_verify($password, $result->getPassword())) {
               return false;
          }
          return $result;
     }
}