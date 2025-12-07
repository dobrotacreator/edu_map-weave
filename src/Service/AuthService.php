<?php

declare(strict_types=1);

namespace App\Service;

use App\Core\AuthServiceConstants;
use App\Core\Session;
use App\Model\User;
use App\Repository\UserRepository;

class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user->passwordHash)) {
            return false;
        }

        $this->storeUser($user);
        return true;
    }

    public function logout(): void
    {
        Session::forget(AuthServiceConstants::SESSION_USER_ID);
        Session::forget(AuthServiceConstants::SESSION_USER_EMAIL);
        Session::forget(AuthServiceConstants::SESSION_USER_ROLE);
    }

    public function currentUser(): ?array
    {
        $id = Session::get(AuthServiceConstants::SESSION_USER_ID);
        $email = Session::get(AuthServiceConstants::SESSION_USER_EMAIL);
        $role = Session::get(AuthServiceConstants::SESSION_USER_ROLE);

        if ($id === null) {
            return null;
        }

        return [
            'id' => $id,
            'email' => $email,
            'role' => $role,
        ];
    }

    public function register(string $email, string $password): bool
    {
        $email = trim($email);
        if ($email === '' || $password === '') {
            throw new \InvalidArgumentException('Укажите e-mail и пароль.');
        }

        if ($this->users->findByEmail($email)) {
            throw new \InvalidArgumentException('Пользователь с таким e-mail уже существует.');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->users->create($email, $hash);
        return true;
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): void
    {
        $user = $this->users->findById($userId);
        if (!$user) {
            throw new \RuntimeException('Пользователь не найден.');
        }

        if (!password_verify($currentPassword, $user->passwordHash)) {
            throw new \InvalidArgumentException('Текущий пароль неверен.');
        }

        if (trim($newPassword) === '') {
            throw new \InvalidArgumentException('Новый пароль не должен быть пустым.');
        }

        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $this->users->updatePassword($userId, $hash);
    }

    private function storeUser(User $user): void
    {
        Session::set(AuthServiceConstants::SESSION_USER_ID, $user->id);
        Session::set(AuthServiceConstants::SESSION_USER_EMAIL, $user->email);
        Session::set(AuthServiceConstants::SESSION_USER_ROLE, $user->role);
    }
}
