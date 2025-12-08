<?php
$template = 'map/index';
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-2">Интерактивная карта</h1>
                <p class="text-muted mb-3">Кликните по карте, чтобы выбрать координаты и добавить новую точку. Фильтры справа помогут отфильтровать существующие маркеры.</p>
                <div id="map" class="mb-3"></div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div id="selected-coords" class="fw-semibold text-primary">Координаты не выбраны</div>
                    <a id="go-to-create-btn" class="btn btn-success disabled" href="#">Создать точку</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card sticky-top shadow-sm" style="top: 1rem;">
            <div class="card-body">
                <h2 class="h5 mb-3">Фильтры</h2>
                <form id="map-filter-form">
                    <div class="mb-3">
                        <label class="form-label">Поиск (название/описание)</label>
                        <input type="text" class="form-control" name="q" id="map-filter-q">
                    </div>
                    <?php if (!empty($currentUser)): ?>
                        <div class="mb-3">
                            <label class="form-label">Диапазон</label>
                            <select class="form-select" name="mine" id="map-filter-mine">
                                <option value="0" selected>Все точки</option>
                                <option value="1">Только мои</option>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Дата от</label>
                        <input type="date" class="form-control" name="date_from" id="map-filter-date-from">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Дата до</label>
                        <input type="date" class="form-control" name="date_to" id="map-filter-date-to">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Применить</button>
                        <button type="button" id="map-filter-reset" class="btn btn-outline-secondary">Сбросить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="/assets/js/map.js?v=3"></script>
