<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class EspaceModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
    {
        return $this->pdo->query('SELECT * FROM espaces ORDER BY nom')->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM espaces WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }
}
