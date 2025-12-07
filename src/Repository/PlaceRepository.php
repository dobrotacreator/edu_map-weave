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
    public function findAll(?int $onlyUserId = null, array $filters = [], ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT p.*, u.email AS author_email, pm.file_path AS photo_path
                FROM places p
                LEFT JOIN users u ON u.id = p.created_by
                LEFT JOIN place_media pm ON pm.place_id = p.id
                WHERE 1=1';
        $params = [];

        if ($onlyUserId !== null) {
            $sql .= ' AND p.created_by = :uid';
            $params['uid'] = $onlyUserId;
        }

        if (!empty($filters['q'])) {
            $sql .= ' AND (p.title LIKE :q OR p.description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $sql .= ' AND p.created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= ' AND p.created_at <= :date_to';
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        $sql .= ' ORDER BY p.id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }

        $stmt->execute();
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

    public function findById(int $id): ?Place
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.email AS author_email, pm.file_path AS photo_path
             FROM places p 
             LEFT JOIN users u ON u.id = p.created_by 
             LEFT JOIN place_media pm ON pm.place_id = p.id
             WHERE p.id = :id 
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function update(int $id, string $title, ?string $description, float $lat, float $lng): void
    {
        $stmt = $this->db->prepare(
            'UPDATE places SET title = :title, description = :description, lat = :lat, lng = :lng WHERE id = :id'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'lat' => $lat,
            'lng' => $lng,
            'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM places WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function upsertPhoto(int $placeId, string $filePath, string $type): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO place_media (place_id, file_path, type) 
             VALUES (:place_id, :file_path, :type)
             ON DUPLICATE KEY UPDATE file_path = VALUES(file_path), type = VALUES(type)'
        );
        $stmt->execute([
            'place_id' => $placeId,
            'file_path' => $filePath,
            'type' => $type,
        ]);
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
            $row['author_email'] ?? null,
            $row['photo_path'] ?? null,
            $row['created_at'],
            $row['updated_at']
        );
    }

    public function countAll(?int $onlyUserId = null, array $filters = []): int
    {
        $sql = 'SELECT COUNT(*) as cnt FROM places p WHERE 1=1';
        $params = [];

        if ($onlyUserId !== null) {
            $sql .= ' AND p.created_by = :uid';
            $params['uid'] = $onlyUserId;
        }

        if (!empty($filters['q'])) {
            $sql .= ' AND (p.title LIKE :q OR p.description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $sql .= ' AND p.created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= ' AND p.created_at <= :date_to';
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }
}
