<?php
/** @var string $template */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Interactive Map App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="/?r=map/index">Map App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/?r=map/index">Карта</a></li>
                <li class="nav-item"><a class="nav-link" href="/?r=place/index">Точки</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-light btn-sm" href="/?r=auth/login">Вход</a>
                <a class="btn btn-light btn-sm" href="/?r=auth/register">Регистрация</a>
            </div>
        </div>
    </div>
</nav>
<main class="container">
    <?php \App\Core\View::renderPartial($template, get_defined_vars()); ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
