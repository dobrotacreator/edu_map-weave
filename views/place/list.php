<?php
$template = 'place/list';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Точки</h1>
    <a class="btn btn-primary" href="/?r=place/create">Добавить точку</a>
</div>

<?php if (empty($places)): ?>
    <div class="alert alert-info">Пока нет точек. Добавьте первую.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Координаты</th>
                <th>Создано</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($places as $place): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$place->id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->title, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->description ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->lat . ', ' . $place->lng, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->createdAt, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
