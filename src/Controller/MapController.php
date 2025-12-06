<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class MapController
{
    public function index(): void
    {
        View::render('map/index', [
            'template' => 'map/index',
        ]);
    }
}

