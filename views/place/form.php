<?php
$template = 'place/form';
$isEdit = !empty($place);
$actionUrl = $isEdit ? '/?r=place/edit&id=' . (int)$place->id : '/?r=place/create';
$latValue = $place->lat ?? ($prefillLat ?? '');
$lngValue = $place->lng ?? ($prefillLng ?? '');
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="h3 mb-4"><?= $isEdit ? 'Редактировать точку' : 'Добавить точку' ?></h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $actionUrl ?>" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Название</label>
                <input type="text" class="form-control" id="title" name="title" required value="<?= htmlspecialchars($place->title ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($place->description ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lat" class="form-label">Широта</label>
                    <input type="number" step="0.000001" class="form-control" id="lat" name="lat" required value="<?= htmlspecialchars($latValue, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lng" class="form-label">Долгота</label>
                    <input type="number" step="0.000001" class="form-control" id="lng" name="lng" required value="<?= htmlspecialchars($lngValue, ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Фото (jpg, png, gif, webp, до 2 МБ)</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <?php if (!empty($place?->photoPath)): ?>
                    <div class="mt-2">
                        <span class="text-muted">Текущее фото:</span><br>
                        <img src="<?= htmlspecialchars($place->photoPath, ENT_QUOTES, 'UTF-8') ?>" alt="Фото точки" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-success">Сохранить</button>
            <a href="/?r=place/index" class="btn btn-link">Назад</a>
        </form>
    </div>
</div>
