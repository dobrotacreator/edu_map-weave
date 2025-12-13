<?php
$template = 'about/index';
?>
<div class="row gy-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-uppercase text-muted small mb-1">Добро пожаловать в</p>
                <h1 class="display-5 fw-bold mb-3">MapWeave</h1>
                <p class="lead">Лёгкое веб-приложение на чистом PHP для создания интерактивных карт местности с точками интереса, фото и правами доступа.</p>
                <ul class="list-unstyled mt-4 mb-4">
                    <li class="mb-2">• Интерактивная карта на Leaflet + OSM</li>
                    <li class="mb-2">• Добавление точек с фото и координатами с клика</li>
                    <li class="mb-2">• Роли user/admin: владельцы управляют своими точками, админы — всеми</li>
                    <li class="mb-2">• Фильтры по тексту и датам, «Мои/Все», пагинация</li>
                    <li class="mb-2">• Детальная страница точки с большим фото</li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="/?r=map/index" class="btn btn-primary btn-lg">Открыть карту</a>
                    <a href="/?r=place/index" class="btn btn-outline-secondary btn-lg">Список точек</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Стек и особенности</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">PHP 8 + MySQL без фреймворков</li>
                    <li class="list-group-item">Leaflet + OpenStreetMap</li>
                    <li class="list-group-item">Bootstrap 5 UI</li>
                    <li class="list-group-item">Docker Compose для dev-окружения</li>
                </ul>
                <h2 class="h5 mt-4 mb-2">Как начать</h2>
                <ol class="mb-0 ps-3">
                    <li>Зарегистрируйтесь или войдите</li>
                    <li>Кликните на карту, чтобы подставить координаты</li>
                    <li>Добавьте точку с описанием и фото</li>
                </ol>
            </div>
        </div>
    </div>
</div>

