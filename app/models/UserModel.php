<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class UserModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    public function create(string $nom, string $email, string $hash): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (nom, email, password) VALUES (:nom, :email, :password)'
        );
        $stmt->execute([':nom' => $nom, ':email' => $email, ':password' => $hash]);

        return (int) $this->pdo->lastInsertId();
    }
}
