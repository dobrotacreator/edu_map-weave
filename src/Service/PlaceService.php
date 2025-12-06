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
    public function getAll(): array
    {
        return $this->places->findAll();
    }

    public function create(array $data, ?int $userId): int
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

    private function validCoords(float $lat, float $lng): bool
    {
        return $lat <= 90 && $lat >= -90 && $lng <= 180 && $lng >= -180;
    }
}

