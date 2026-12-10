<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class ReservationModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function estDisponible(int $espaceId, string $date): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM reservations
            WHERE espace_id = :espace AND date_reservation = :date'
        );
        $stmt->execute([':espace' => $espaceId, ':date' => $date]);

        return (int) $stmt->fetchColumn() === 0;
    }

    public function create(int $espaceId, int $userId, string $date, int $duree, string $options, float $prix): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO reservations (espace_id, utilisateur_id, date_reservation, duree, options, prix_total)
            VALUES (:espace, :user, :date, :duree, :options, :prix)'
        );

        $stmt->execute([
            ':espace' => $espaceId,
            ':user' => $userId,
            ':date' => $date,
            ':duree' => $duree,
            ':options' => $options,
            ':prix' => $prix,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT r.*, e.nom AS espace_nom
            FROM reservations r
            JOIN espaces e ON e.id = r.espace_id
            WHERE r.utilisateur_id = :user
            ORDER BY r.date_reservation DESC'
        );

        $stmt->execute([':user' => $userId]);
        return $stmt->fetchAll();
    }

    public function deleteOwned(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM reservations WHERE id = :id AND utilisateur_id = :user'
        );
        $stmt->execute([':id' => $id, ':user' => $userId]);

        return $stmt->rowCount() > 0;
    }
}
