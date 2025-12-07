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
    public function getAll(?int $onlyUserId = null): array
    {
        return $this->places->findAll($onlyUserId);
    }

    public function get(int $id): ?Place
    {
        return $this->places->findById($id);
    }

    public function create(array $data, int $userId): int
    {
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $lat = (float)($data['lat'] ?? 0);
        $lng = (float)($data['lng'] ?? 0);

        if ($title === '' || !$this->validCoords($lat, $lng)) {
            throw new \InvalidArgumentException('Некорректные данные для точки.');
        }

        return $this->places->create($title, $description ?: null, $lat, $lng, $userId);
    }

    public function update(Place $place, array $data, array $currentUser): void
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
}
