<?php

declare(strict_types=1);

namespace App\Model;

class Place
{
    public function __construct(
        public ?int $id,
        public string $title,
        public ?string $description,
        public float $lat,
        public float $lng,
        public ?int $createdBy,
        public ?string $authorEmail,
        public ?string $photoPath,
        public string $createdAt,
        public ?string $updatedAt
    ) {
    }
}
