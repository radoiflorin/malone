<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Contul meu</h2>
        <p class="surface-subtitle">Informatii cont curent.</p>
    </div>
    <div class="surface-body">
        <div class="admin-form-grid">
            <div class="span-6"><strong>Nume:</strong> <?= esc((string) $user['name']) ?></div>
            <div class="span-6"><strong>Email:</strong> <?= esc((string) $user['email']) ?></div>
            <div class="span-6"><strong>Status:</strong> <?= (int) $user['is_active'] === 1 ? 'Activ' : 'Inactiv' ?></div>
            <div class="span-6"><strong>Ultimul login:</strong> <?= esc((string) ($user['last_login_at'] ?? '-')) ?></div>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Schimba parola</h2>
        <p class="surface-subtitle">Seteaza o parola noua sigura.</p>
    </div>
    <div class="surface-body">
        <form method="post" action="<?= esc($baseUrl) ?>/admin/cont/parola" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="current_password">Parola curenta</label>
                <input class="admin-input" id="current_password" name="current_password" type="password" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="new_password">Parola noua</label>
                <input class="admin-input" id="new_password" name="new_password" type="password" minlength="8" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="new_password_confirm">Confirma parola noua</label>
                <input class="admin-input" id="new_password_confirm" name="new_password_confirm" type="password" minlength="8" required>
            </div>
            <div class="span-12">
                <button type="submit" class="btn-primary-soft">Actualizeaza parola</button>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
