<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\View;
use App\Repository\UserRepository;

class AdminUserController
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function index(): void
    {
        $currentUser = Auth::requireLogin();
        if ($currentUser->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
        ];

        $perPage = 10;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        $items = $this->users->findAll($filters, $perPage, $offset);
        $total = $this->users->countAll($filters);
        $totalPages = max(1, (int)ceil($total / $perPage));

        View::render('admin/users/list', [
            'template' => 'admin/users/list',
            'users' => $items,
            'filters' => $filters,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function delete(): void
    {
        $currentUser = Auth::requireLogin();
        if ($currentUser->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method not allowed';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id === $currentUser->id) {
            http_response_code(400);
            echo 'Нельзя удалить себя';
            return;
        }

        $this->users->deleteById($id);
        header('Location: /?r=adminUser/index');
        exit;
    }
}

