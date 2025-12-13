<?php

declare(strict_types=1);

namespace App\Service;

use App\Core\AuthServiceConstants;
use App\Core\Mailer;
use App\Core\Session;
use App\Model\User;
use App\Repository\UserRepository;

class AuthService
{
    private ?Mailer $mailer = null;
    private ?string $lastError = null;

    public function __construct(private UserRepository $users, array $mailConfig = [])
    {
        if (!empty($mailConfig)) {
            $this->mailer = new Mailer($mailConfig);
        }
    }

    public function login(string $email, string $password): bool
    {
        $this->lastError = null;

        $user = $this->users->findByEmail($email);
        if (!$user) {
            $this->lastError = 'Неверные учетные данные.';
            return false;
        }

        if (!password_verify($password, $user->passwordHash)) {
            $this->lastError = 'Неверные учетные данные.';
            return false;
        }

        if (!$user->emailVerified) {
            $this->lastError = 'Email не подтверждён. Проверьте почту.';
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
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Некорректный email.');
        }

        $this->validatePassword($password);

        if ($this->users->findByEmail($email)) {
            throw new \InvalidArgumentException('Пользователь с таким e-mail уже существует.');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(16));
        $this->users->create($email, $hash, 'user', $token);

        $this->sendVerification($email, $token);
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

    private function validatePassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new \InvalidArgumentException('Пароль должен быть не короче 8 символов.');
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\\d/', $password)) {
            throw new \InvalidArgumentException('Пароль должен содержать буквы и цифры.');
        }
    }

    private function sendVerification(string $email, string $token): void
    {
        if ($this->mailer === null) {
            return;
        }

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $link = $scheme . $host . '/?r=auth/verify&token=' . urlencode($token);
        $subject = 'Подтверждение email';
        $body = "Здравствуйте!\n\nДля завершения регистрации подтвердите email по ссылке:\n{$link}\n\nЕсли вы не регистрировались, просто игнорируйте это письмо.";

        try {
            if (!$this->mailer->send($email, $subject, $body)) {
                $err = $this->mailer->getLastError() ?? 'Не удалось отправить письмо подтверждения.';
                throw new \InvalidArgumentException($err);
            }
        } catch (\Throwable $e) {
            throw new \InvalidArgumentException($e->getMessage());
        }
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    public function verifyEmail(string $token): void
    {
        $user = $this->users->findByToken($token);
        if (!$user) {
            throw new \InvalidArgumentException('Неверная или устаревшая ссылка подтверждения.');
        }

        $this->users->markVerified($user->id ?? 0);
    }
}
