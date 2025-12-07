<?php

declare(strict_types=1);

namespace App\Core;

use App\Model\User;
use App\Repository\UserRepository;

class Auth
{
    private static ?User $cachedUser = null;

    public static function user(): ?User
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }

        $userId = Session::get(AuthServiceConstants::SESSION_USER_ID);
        if ($userId === null) {
            return null;
        }

        $repo = new UserRepository();
        self::$cachedUser = $repo->findById((int)$userId);

        return self::$cachedUser;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && $user->role === 'admin';
    }

    public static function requireLogin(): User
    {
        $user = self::user();
        if ($user === null) {
            header('Location: /?r=auth/login');
            exit;
        }

        return $user;
    }
}
