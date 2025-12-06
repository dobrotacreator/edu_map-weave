<?php
$template = 'map/index';
?>
<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Interactive Map App</h1>
        <p class="col-md-8 fs-4">
            Здесь будет карта с точками интереса. Сейчас показываем пустую карту.
        </p>
        <p class="text-muted">Стек: PHP + MySQL + Bootstrap + Leaflet.</p>
    </div>
</div>

<div id="map" class="mb-4"></div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Что дальше?</h5>
        <p class="card-text">Добавьте точки в БД (таблица <code>places</code>), чтобы увидеть их на карте.</p>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="/assets/js/map.js"></script>

