<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\View;
use App\Repository\PlaceRepository;
use App\Service\PlaceService;
use InvalidArgumentException;

class PlaceController
{
    private PlaceService $places;

    public function __construct()
    {
        $this->places = new PlaceService(new PlaceRepository());
    }

    public function index(): void
    {
        $currentUser = Auth::user();
        $onlyMine = false;
        if ($currentUser && isset($_GET['mine']) && $_GET['mine'] === '1') {
            $onlyMine = true;
        }

        $items = $this->places->getAll($onlyMine ? (int)$currentUser->id : null);

        View::render('place/list', [
            'template' => 'place/list',
            'places' => $items,
            'currentUser' => $currentUser,
            'onlyMine' => $onlyMine,
        ]);
    }

    public function create(): void
    {
        $currentUser = Auth::requireLogin();
        $error = null;
        $prefillLat = isset($_GET['lat']) ? (float)$_GET['lat'] : '';
        $prefillLng = isset($_GET['lng']) ? (float)$_GET['lng'] : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->places->create($_POST, (int)$currentUser->id, $_FILES['photo'] ?? null);
                header('Location: /?r=place/index');
                exit;
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        View::render('place/form', [
            'template' => 'place/form',
            'error' => $error,
            'place' => null,
            'prefillLat' => $prefillLat,
            'prefillLng' => $prefillLng,
        ]);
    }

    public function edit(): void
    {
        $currentUser = Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $place = $this->places->get($id);

        if (!$place) {
            http_response_code(404);
            echo 'Точка не найдена';
            return;
        }

        if (!$this->canModify($place, $currentUser)) {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->places->update($place, $_POST, [
                    'id' => $currentUser->id,
                    'role' => $currentUser->role,
                ], $_FILES['photo'] ?? null);
                header('Location: /?r=place/index');
                exit;
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (\RuntimeException $e) {
                http_response_code(403);
                echo 'Forbidden';
                return;
            }
        }

        View::render('place/form', [
            'template' => 'place/form',
            'error' => $error,
            'place' => $place,
        ]);
    }

    public function delete(): void
    {
        $currentUser = Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method not allowed';
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        $place = $this->places->get($id);

        if (!$place) {
            http_response_code(404);
            echo 'Точка не найдена';
            return;
        }

        try {
            $this->places->delete($place, [
                'id' => $currentUser->id,
                'role' => $currentUser->role,
            ]);
            header('Location: /?r=place/index');
            exit;
        } catch (\RuntimeException $e) {
            http_response_code(403);
            echo 'Forbidden';
        }
    }

    private function canModify($place, $currentUser): bool
    {
        return $place->createdBy === $currentUser->id || $currentUser->role === 'admin';
    }

    public function show(): void
    {
        $currentUser = Auth::user();
        $id = (int)($_GET['id'] ?? 0);
        $place = $this->places->get($id);

        if (!$place) {
            http_response_code(404);
            echo 'Точка не найдена';
            return;
        }

        $canModify = $currentUser && ($currentUser->role === 'admin' || $place->createdBy === $currentUser->id);

        View::render('place/show', [
            'template' => 'place/show',
            'place' => $place,
            'currentUser' => $currentUser,
            'canModify' => $canModify,
        ]);
    }
}
