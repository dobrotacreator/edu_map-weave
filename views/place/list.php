<?php
$template = 'place/list';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Точки</h1>
    <div class="d-flex gap-2">
        <?php if (!empty($currentUser)): ?>
            <a class="btn btn-primary" href="/?r=place/create">Добавить точку</a>
            <a class="btn btn-<?= !empty($onlyMine) ? 'success' : 'outline-success' ?>" href="/?r=place/index&mine=1">Мои</a>
            <a class="btn btn-<?= empty($onlyMine) ? 'secondary' : 'outline-secondary' ?>" href="/?r=place/index">Все</a>
        <?php else: ?>
            <a class="btn btn-outline-secondary" href="/?r=auth/login">Войдите, чтобы добавить</a>
        <?php endif; ?>
    </div>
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
                <th>Автор</th>
                <th>Создано</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($places as $place): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$place->id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="/?r=place/show&id=<?= (int)$place->id ?>">
                            <?= htmlspecialchars($place->title, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($place->description ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->lat . ', ' . $place->lng, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->authorEmail ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($place->createdAt, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php
                        $canModify = false;
                        if (!empty($currentUser)) {
                            $canModify = ($currentUser->role === 'admin') || ($place->createdBy === $currentUser->id);
                        }
                        ?>
                        <?php if ($canModify): ?>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="/?r=place/edit&id=<?= (int)$place->id ?>">Редактировать</a>
                                <form method="post" action="/?r=place/delete" onsubmit="return confirm('Удалить точку?');">
                                    <input type="hidden" name="id" value="<?= (int)$place->id ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
