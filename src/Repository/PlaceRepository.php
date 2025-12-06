<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Place;
use PDO;

class PlaceRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * @return Place[]
     */
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM places ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => $this->hydrate($row), $rows);
    }

    public function create(string $title, ?string $description, float $lat, float $lng, ?int $userId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO places (title, description, lat, lng, created_by) VALUES (:title, :description, :lat, :lng, :created_by)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'lat' => $lat,
            'lng' => $lng,
            'created_by' => $userId,
        ]);

        return (int)$this->db->lastInsertId();
    }

    private function hydrate(array $row): Place
    {
        return new Place(
            (int)$row['id'],
            $row['title'],
            $row['description'] ?? null,
            (float)$row['lat'],
            (float)$row['lng'],
            isset($row['created_by']) ? (int)$row['created_by'] : null,
            $row['created_at'],
            $row['updated_at']
        );
    }
}

