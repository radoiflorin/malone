<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Mesaj #<?= esc((string) $messageRow['id']) ?></h2>
        <p class="surface-subtitle">Detalii complete + update status.</p>
    </div>
    <div class="surface-body">
        <div class="filters" style="margin-bottom:.8rem">
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/mesaje">Inapoi la lista</a>
        </div>

        <div class="admin-form-grid">
            <div class="span-6"><strong>Nume:</strong> <?= esc((string) $messageRow['name']) ?></div>
            <div class="span-6"><strong>Email:</strong> <?= esc((string) $messageRow['email']) ?></div>
            <div class="span-6"><strong>Telefon:</strong> <?= esc((string) $messageRow['phone']) ?></div>
            <div class="span-6"><strong>Status:</strong> <span class="status-pill <?= esc((string) $messageRow['status']) ?>"><?= esc((string) $messageRow['status']) ?></span></div>
            <div class="span-6"><strong>IP:</strong> <?= esc((string) ($messageRow['ip_address'] ?? '-')) ?></div>
            <div class="span-6"><strong>Data:</strong> <?= esc((string) $messageRow['created_at']) ?></div>
            <div class="span-12">
                <label class="admin-label">Mesaj</label>
                <div class="surface" style="background:#f9fbff">
                    <div class="surface-body"><?= nl2br(esc((string) $messageRow['message'])) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Actualizeaza status</h2>
    </div>
    <div class="surface-body">
        <form method="post" action="<?= esc($baseUrl) ?>/admin/mesaje/<?= esc((string) $messageRow['id']) ?>/status" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="status">Status</label>
                <select id="status" name="status" class="admin-select" required>
                    <?php foreach ($statusList as $s) : ?>
                        <option value="<?= esc($s) ?>" <?= $s === $messageRow['status'] ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="span-3" style="display:flex;align-items:end">
                <button type="submit" class="btn-primary-soft">Salveaza</button>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
