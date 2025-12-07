<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Place;
use App\Repository\PlaceRepository;

class PlaceService
{
    public function __construct(private PlaceRepository $places)
    {
    }

    /**
     * @return Place[]
     */
    public function getAll(?int $onlyUserId = null, array $filters = [], ?int $limit = null, int $offset = 0): array
    {
        return $this->places->findAll($onlyUserId, $filters, $limit, $offset);
    }

    public function countAll(?int $onlyUserId = null, array $filters = []): int
    {
        return $this->places->countAll($onlyUserId, $filters);
    }

    public function get(int $id): ?Place
    {
        return $this->places->findById($id);
    }

    public function create(array $data, int $userId, ?array $file = null): int
    {
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $lat = (float)($data['lat'] ?? 0);
        $lng = (float)($data['lng'] ?? 0);

        if ($title === '' || !$this->validCoords($lat, $lng)) {
            throw new \InvalidArgumentException('Некорректные данные для точки.');
        }

        $placeId = $this->places->create($title, $description ?: null, $lat, $lng, $userId);

        if ($file && $this->hasUpload($file)) {
            $this->savePhoto($placeId, $file);
        }

        return $placeId;
    }

    public function update(Place $place, array $data, array $currentUser, ?array $file = null): void
    {
        $this->ensureCanModify($place, $currentUser);

        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $lat = (float)($data['lat'] ?? 0);
        $lng = (float)($data['lng'] ?? 0);

        if ($title === '' || !$this->validCoords($lat, $lng)) {
            throw new \InvalidArgumentException('Некорректные данные для точки.');
        }

        $this->places->update($place->id ?? 0, $title, $description ?: null, $lat, $lng);

        if ($file && $this->hasUpload($file)) {
            $this->savePhoto($place->id ?? 0, $file);
        }
    }

    public function delete(Place $place, array $currentUser): void
    {
        $this->ensureCanModify($place, $currentUser);
        $this->places->delete($place->id ?? 0);
    }

    private function validCoords(float $lat, float $lng): bool
    {
        return $lat <= 90 && $lat >= -90 && $lng <= 180 && $lng >= -180;
    }

    private function ensureCanModify(Place $place, array $currentUser): void
    {
        $isOwner = $place->createdBy !== null && $place->createdBy === $currentUser['id'];
        $isAdmin = ($currentUser['role'] ?? '') === 'admin';

        if (!$isOwner && !$isAdmin) {
            throw new \RuntimeException('Forbidden');
        }
    }

    private function hasUpload(array $file): bool
    {
        return isset($file['error']) && $file['error'] === UPLOAD_ERR_OK && !empty($file['tmp_name']);
    }

    private function savePhoto(int $placeId, array $file): void
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2 MB

        if (!in_array($file['type'], $allowedTypes, true)) {
            throw new \InvalidArgumentException('Недопустимый тип файла. Разрешены: jpg, png, gif, webp.');
        }

        if ($file['size'] > $maxSize) {
            throw new \InvalidArgumentException('Файл слишком большой. Максимум 2 МБ.');
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'place_' . $placeId . '_' . uniqid('', true) . '.' . $ext;
        $targetPath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new \RuntimeException('Не удалось сохранить файл.');
        }

        $publicPath = '/uploads/' . $fileName;
        $this->places->upsertPhoto($placeId, $publicPath, $file['type']);
    }
}
