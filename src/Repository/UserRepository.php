<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\User;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function create(string $email, string $passwordHash, string $role = 'user', ?string $verificationToken = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (email, password_hash, role, email_verified, verification_token, verification_sent_at) 
             VALUES (:email, :password_hash, :role, :email_verified, :verification_token, NOW())'
        );
        $stmt->execute([
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role,
            'email_verified' => 0,
            'verification_token' => $verificationToken,
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
        $stmt->execute([
            'password_hash' => $passwordHash,
            'id' => $id,
        ]);
    }

    /**
     * @return User[]
     */
    public function findAll(array $filters = [], ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT * FROM users WHERE 1=1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND email LIKE :q';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $sql .= ' AND created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= ' AND created_at <= :date_to';
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        $sql .= ' ORDER BY id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => $this->hydrate($row), $rows);
    }

    public function countAll(array $filters = []): int
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE 1=1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND email LIKE :q';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $sql .= ' AND created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= ' AND created_at <= :date_to';
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    private function hydrate(array $row): User
    {
        return new User(
            (int)$row['id'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            (bool)($row['email_verified'] ?? false),
            $row['verification_token'] ?? null,
            $row['created_at']
        );
    }

    public function findByToken(string $token): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE verification_token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function markVerified(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET email_verified = 1, verification_token = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
