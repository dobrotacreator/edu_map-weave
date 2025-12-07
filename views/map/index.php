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
        <h5 class="card-title">Добавление точки</h5>
        <p class="card-text">Кликните по карте — координаты подставятся ниже, можно перейти к созданию точки.</p>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div id="selected-coords" class="fw-semibold text-primary">Координаты не выбраны</div>
            <a id="go-to-create-btn" class="btn btn-success disabled" href="#">Создать точку</a>
        </div>
    </div>
</div>

<form id="map-filter-form" class="card card-body mt-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Поиск (название/описание)</label>
            <input type="text" class="form-control" name="q" id="map-filter-q">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата от</label>
            <input type="date" class="form-control" name="date_from" id="map-filter-date-from">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата до</label>
            <input type="date" class="form-control" name="date_to" id="map-filter-date-to">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-outline-primary">Применить</button>
        </div>
    </div>
</form>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="/assets/js/map.js?v=3"></script>
