<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Service\PlaceService;
use App\Core\View;
use App\Repository\PlaceRepository;

class MapController
{
    private PlaceService $places;

    public function __construct()
    {
        $this->places = new PlaceService(new PlaceRepository());
    }

    public function index(): void
    {
        View::render('map/index', [
            'template' => 'map/index',
            'currentUser' => Auth::user(),
        ]);
    }

    public function markers(): void
    {
        $currentUser = Auth::user();
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
        ];

        $onlyMine = false;
        if ($currentUser && isset($_GET['mine']) && $_GET['mine'] === '1') {
            $onlyMine = true;
        }

        $items = $this->places->getAll($onlyMine ? (int)$currentUser->id : null, $filters);
        $data = array_map(static fn($place) => [
            'id' => $place->id,
            'title' => $place->title,
            'description' => $place->description,
            'lat' => $place->lat,
            'lng' => $place->lng,
            'author' => $place->authorEmail,
            'photo' => $place->photoPath,
            'can_edit' => $currentUser ? ($currentUser->role === 'admin' || $place->createdBy === $currentUser->id) : false,
            'can_delete' => $currentUser ? ($currentUser->role === 'admin' || $place->createdBy === $currentUser->id) : false,
        ], $items);

        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
