<?php
$template = 'admin/data/index';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Импорт / Экспорт точек</h1>
</div>

<?php if (!empty($status) && !empty($message)): ?>
    <div class="alert alert-<?= $status === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Экспорт</h5>
                <p class="card-text">Скачайте все текущие точки в формате CSV.</p>
                <a class="btn btn-outline-primary" href="/?r=adminData/export">Скачать CSV</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Импорт</h5>
                <p class="card-text">Загрузите CSV со столбцами: <code>title,description,lat,lng</code>. Новые точки будут привязаны к вашему аккаунту.</p>
                <form method="post" action="/?r=adminData/import" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="csv" class="form-label">CSV файл</label>
                        <input type="file" class="form-control" id="csv" name="csv" accept=".csv,text/csv" required>
                    </div>
                    <button type="submit" class="btn btn-success">Импортировать</button>
                </form>
            </div>
        </div>
    </div>
</div>

