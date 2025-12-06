<?php

declare(strict_types=1);

namespace App\Controller;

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
        $items = $this->places->getAll();

        View::render('place/list', [
            'template' => 'place/list',
            'places' => $items,
        ]);
    }

    public function create(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->places->create($_POST, null);
                header('Location: /?r=place/index');
                exit;
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        View::render('place/form', [
            'template' => 'place/form',
            'error' => $error,
        ]);
    }
}

