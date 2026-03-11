<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Adauga utilizator admin</h2>
        <p class="surface-subtitle">Creeaza rapid conturi noi de administrare.</p>
    </div>
    <div class="surface-body">
        <form method="post" action="<?= esc($baseUrl) ?>/admin/utilizatori" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="name">Nume</label>
                <input class="admin-input" id="name" name="name" type="text" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="email">Email</label>
                <input class="admin-input" id="email" name="email" type="email" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="password">Parola</label>
                <input class="admin-input" id="password" name="password" type="password" minlength="8" required>
            </div>
            <div class="span-12">
                <button type="submit" class="btn-primary-soft">Creeaza utilizator</button>
            </div>
        </form>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Lista utilizatori</h2>
    </div>
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nume</th>
                <th>Email</th>
                <th>Status</th>
                <th>Ultimul login</th>
                <th>Schimba status</th>
                <th>Reset parola</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($users)) : ?>
                <tr><td colspan="7">Nu exista utilizatori.</td></tr>
            <?php else : ?>
                <?php foreach ($users as $row) : ?>
                    <tr>
                        <td>#<?= esc((string) $row['id']) ?></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><?= esc((string) $row['email']) ?></td>
                        <td>
                            <?php if ((int) $row['is_active'] === 1) : ?>
                                <span class="status-pill completed">activ</span>
                            <?php else : ?>
                                <span class="status-pill archived">inactiv</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc((string) ($row['last_login_at'] ?? '-')) ?></td>
                        <td>
                            <form method="post" action="<?= esc($baseUrl) ?>/admin/utilizatori/<?= esc((string) $row['id']) ?>/status">
                                <input type="hidden" name="is_active" value="<?= (int) $row['is_active'] === 1 ? '0' : '1' ?>">
                                <button type="submit" class="<?= (int) $row['is_active'] === 1 ? 'btn-danger-soft' : 'btn-primary-soft' ?>">
                                    <?= (int) $row['is_active'] === 1 ? 'Dezactiveaza' : 'Activeaza' ?>
                                </button>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="<?= esc($baseUrl) ?>/admin/utilizatori/<?= esc((string) $row['id']) ?>/parola" class="admin-form-grid">
                                <div class="span-12">
                                    <input class="admin-input" name="password" type="password" placeholder="Parola noua" minlength="8" required>
                                </div>
                                <div class="span-12">
                                    <input class="admin-input" name="password_confirm" type="password" placeholder="Confirma parola" minlength="8" required>
                                </div>
                                <div class="span-12">
                                    <button type="submit" class="btn-outline-soft">Salveaza</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
