<?php
$template = 'place/show';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0"><?= htmlspecialchars($place->title, ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="d-flex gap-2">
                <?php if (!empty($canModify)): ?>
                    <a class="btn btn-outline-primary btn-sm" href="/?r=place/edit&id=<?= (int)$place->id ?>">Редактировать</a>
                <?php endif; ?>
                <a class="btn btn-outline-secondary btn-sm" href="/?r=place/index">К списку</a>
            </div>
        </div>

        <?php if (!empty($place->photoPath)): ?>
            <div class="mb-3">
                <img src="<?= htmlspecialchars($place->photoPath, ENT_QUOTES, 'UTF-8') ?>" alt="Фото точки" class="img-fluid rounded shadow-sm" style="max-height: 420px; object-fit: cover;">
            </div>
        <?php endif; ?>

        <?php if (!empty($place->description)): ?>
            <p class="lead"><?= nl2br(htmlspecialchars($place->description, ENT_QUOTES, 'UTF-8')) ?></p>
        <?php endif; ?>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Координаты:</strong> <?= htmlspecialchars($place->lat, ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($place->lng, ENT_QUOTES, 'UTF-8') ?></li>
            <li class="list-group-item"><strong>Автор:</strong> <?= htmlspecialchars($place->authorEmail ?? '—', ENT_QUOTES, 'UTF-8') ?></li>
            <li class="list-group-item"><strong>Создано:</strong> <?= htmlspecialchars($place->createdAt, ENT_QUOTES, 'UTF-8') ?></li>
            <?php if (!empty($place->updatedAt)): ?>
                <li class="list-group-item"><strong>Обновлено:</strong> <?= htmlspecialchars($place->updatedAt, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endif; ?>
        </ul>

        <div class="d-flex gap-2">
            <a class="btn btn-secondary" href="/?r=map/index">На карту</a>
            <a class="btn btn-outline-primary" href="/?r=place/index">К списку</a>
        </div>
    </div>
</div>

