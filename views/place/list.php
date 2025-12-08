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

<form class="card card-body mb-3" method="get" action="/?r=place/index">
    <input type="hidden" name="r" value="place/index">
    <?php if (!empty($onlyMine)): ?>
        <input type="hidden" name="mine" value="1">
    <?php endif; ?>
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Поиск (название/описание)</label>
            <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($filters['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата от</label>
            <input type="date" class="form-control" name="date_from" value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата до</label>
            <input type="date" class="form-control" name="date_to" value="<?= htmlspecialchars($filters['date_to'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-outline-primary">Применить</button>
            <?php
            $resetQuery = ['r' => 'place/index'];
            if (!empty($onlyMine)) {
                $resetQuery['mine'] = '1';
            }
            ?>
            <a class="btn btn-outline-secondary mt-2" href="/?<?= http_build_query($resetQuery) ?>">Сбросить</a>
        </div>
    </div>
</form>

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
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted small">Всего: <?= (int)$total ?> | Страница <?= (int)$page ?> из <?= (int)$totalPages ?></div>
        <nav>
            <ul class="pagination mb-0">
                <?php
                $queryBase = $_GET;
                $queryBase['r'] = 'place/index';
                if (!empty($onlyMine)) {
                    $queryBase['mine'] = '1';
                }
                $prevPage = max(1, $page - 1);
                $nextPage = min($totalPages, $page + 1);
                ?>
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <?php $queryBase['page'] = $prevPage; ?>
                    <a class="page-link" href="/?<?= http_build_query($queryBase) ?>">«</a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php $queryBase['page'] = $p; ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="/?<?= http_build_query($queryBase) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <?php $queryBase['page'] = $nextPage; ?>
                    <a class="page-link" href="/?<?= http_build_query($queryBase) ?>">»</a>
                </li>
            </ul>
        </nav>
    </div>
<?php endif; ?>
