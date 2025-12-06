<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\UserRepository;
use App\Service\AuthService;

class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService(new UserRepository());
    }

    public function login(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Укажите e-mail и пароль.';
            } elseif ($this->auth->login($email, $password)) {
                header('Location: /?r=map/index');
                exit;
            } else {
                $error = 'Неверные учетные данные.';
            }
        }

        View::render('auth/login', [
            'template' => 'auth/login',
            'error' => $error,
        ]);
    }

    public function register(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            if ($password !== $confirm) {
                $error = 'Пароли не совпадают.';
            } else {
                try {
                    $this->auth->register($email, $password);
                    $this->auth->login($email, $password);
                    header('Location: /?r=map/index');
                    exit;
                } catch (\InvalidArgumentException $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('auth/register', [
            'template' => 'auth/register',
            'error' => $error,
        ]);
    }

    public function logout(): void
    {
        $this->auth->logout();
        header('Location: /?r=auth/login');
        exit;
    }
}
