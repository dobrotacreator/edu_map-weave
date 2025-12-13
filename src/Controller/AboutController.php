<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class AboutController
{
    public function index(): void
    {
        View::render('about/index', [
            'template' => 'about/index',
        ]);
    }
}

