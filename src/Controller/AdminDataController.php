<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\View;
use App\Repository\PlaceRepository;
use App\Service\PlaceService;

class AdminDataController
{
    private PlaceService $places;

    public function __construct()
    {
        $this->places = new PlaceService(new PlaceRepository());
    }

    public function index(): void
    {
        $currentUser = Auth::requireLogin();
        if ($currentUser->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        View::render('admin/data/index', [
            'template' => 'admin/data/index',
            'status' => $status,
            'message' => $message,
        ]);
    }

    public function export(): void
    {
        $currentUser = Auth::requireLogin();
        if ($currentUser->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $items = $this->places->getAll(null, [], null, 0);
        $filename = 'places_export_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['id', 'title', 'description', 'lat', 'lng', 'author_email', 'created_at']);

        foreach ($items as $place) {
            fputcsv($output, [
                $place->id,
                $place->title,
                $place->description,
                $place->lat,
                $place->lng,
                $place->authorEmail,
                $place->createdAt,
            ]);
        }

        fclose($output);
        exit;
    }

    public function import(): void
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

        if (empty($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            header('Location: /?r=adminData/index&status=error&message=Не удалось загрузить файл');
            exit;
        }

        $file = $_FILES['csv']['tmp_name'];
        $handle = fopen($file, 'r');
        if ($handle === false) {
            header('Location: /?r=adminData/index&status=error&message=Не удалось открыть файл');
            exit;
        }

        $header = fgetcsv($handle);
        $expected = ['title', 'description', 'lat', 'lng'];
        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            if (!$data) {
                $skipped++;
                continue;
            }
            try {
                $this->places->create([
                    'title' => $data['title'] ?? '',
                    'description' => $data['description'] ?? '',
                    'lat' => $data['lat'] ?? '',
                    'lng' => $data['lng'] ?? '',
                ], (int)$currentUser->id);
                $imported++;
            } catch (\Throwable) {
                $skipped++;
            }
        }

        fclose($handle);

        $msg = sprintf('Импорт завершён. Добавлено: %d, пропущено: %d', $imported, $skipped);
        header('Location: /?r=adminData/index&status=success&message=' . urlencode($msg));
        exit;
    }
}

