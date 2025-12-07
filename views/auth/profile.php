<?php
$template = 'auth/profile';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="mb-4">Профиль</h1>

        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-1"><strong>E-mail:</strong> <?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></p>
                <p class="mb-0"><strong>Роль:</strong> <?= htmlspecialchars($user->role, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Смена пароля</h5>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success" role="alert">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="/?r=auth/profile">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Текущий пароль</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Новый пароль</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirm" class="form-label">Подтверждение нового пароля</label>
                        <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Обновить пароль</button>
                </form>
            </div>
        </div>
    </div>
</div>

