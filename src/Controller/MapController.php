<?php

declare(strict_types=1);

namespace App\Controller;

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
        ]);
    }

    public function markers(): void
    {
        $items = $this->places->getAll();
        $data = array_map(static fn($place) => [
            'id' => $place->id,
            'title' => $place->title,
            'description' => $place->description,
            'lat' => $place->lat,
            'lng' => $place->lng,
        ], $items);

        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
