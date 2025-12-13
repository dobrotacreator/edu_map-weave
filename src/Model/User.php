<?php

declare(strict_types=1);

namespace App\Model;

class User
{
    public function __construct(
        public ?int $id,
        public string $email,
        public string $passwordHash,
        public string $role,
        public bool $emailVerified,
        public ?string $verificationToken,
        public string $createdAt
    ) {
    }
}
