<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $template, array $params = []): void
    {
        $viewFile = __DIR__ . '/../../views/' . $template . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo 'View not found';
            return;
        }

        extract($params, EXTR_SKIP);

        require __DIR__ . '/../../views/layout/base.php';
    }

    public static function renderPartial(string $template, array $params = []): void
    {
        $viewFile = __DIR__ . '/../../views/' . $template . '.php';
        if (!file_exists($viewFile)) {
            return;
        }

        extract($params, EXTR_SKIP);
        require $viewFile;
    }
}

