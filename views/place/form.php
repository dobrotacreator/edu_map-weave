<?php
$template = 'place/form';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="h3 mb-4">Добавить точку</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/?r=place/create">
            <div class="mb-3">
                <label for="title" class="form-label">Название</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lat" class="form-label">Широта</label>
                    <input type="number" step="0.000001" class="form-control" id="lat" name="lat" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lng" class="form-label">Долгота</label>
                    <input type="number" step="0.000001" class="form-control" id="lng" name="lng" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Сохранить</button>
            <a href="/?r=place/index" class="btn btn-link">Назад</a>
        </form>
    </div>
</div>

