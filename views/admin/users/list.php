<?php
$template = 'admin/users/list';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Пользователи</h1>
</div>

<form class="card card-body mb-3" method="get" action="/?r=adminUser/index">
    <input type="hidden" name="r" value="adminUser/index">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Поиск по email</label>
            <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($filters['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата регистрации от</label>
            <input type="date" class="form-control" name="date_from" value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Дата регистрации до</label>
            <input type="date" class="form-control" name="date_to" value="<?= htmlspecialchars($filters['date_to'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-2 d-grid gap-2">
            <button type="submit" class="btn btn-outline-primary">Применить</button>
            <a class="btn btn-outline-secondary" href="/?r=adminUser/index">Сбросить</a>
        </div>
    </div>
</form>

<?php if (empty($users)): ?>
    <div class="alert alert-info">Пользователей не найдено.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Дата регистрации</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$user->id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->role, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->createdAt, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="post" action="/?r=adminUser/delete" onsubmit="return confirm('Удалить пользователя?');">
                            <input type="hidden" name="id" value="<?= (int)$user->id ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                        </form>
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
                $queryBase['r'] = 'adminUser/index';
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

