<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Programare #<?= esc((string) $bookingRow['id']) ?></h2>
        <p class="surface-subtitle">Vezi toate detaliile si gestioneaza statusul.</p>
    </div>
    <div class="surface-body">
        <div class="filters" style="margin-bottom:.8rem">
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari">Inapoi la lista</a>
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $bookingRow['id']) ?>/edit">Editeaza</a>
            <form method="post" action="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $bookingRow['id']) ?>/delete" onsubmit="return confirm('Stergi aceasta programare?');">
                <button type="submit" class="btn-danger-soft">Sterge</button>
            </form>
        </div>

        <div class="admin-form-grid">
            <div class="span-6"><strong>Nume:</strong> <?= esc((string) $bookingRow['name']) ?></div>
            <div class="span-6"><strong>Email:</strong> <?= esc((string) $bookingRow['email']) ?></div>
            <div class="span-6"><strong>Telefon:</strong> <?= esc((string) $bookingRow['phone']) ?></div>
            <div class="span-6"><strong>Serviciu:</strong> <?= esc((string) $bookingRow['service']) ?></div>
            <div class="span-6">
                <strong>Durata serviciu:</strong>
                <?= ! empty($bookingRow['service_duration_minutes']) ? esc((string) $bookingRow['service_duration_minutes']) . ' min' : '-' ?>
            </div>
            <div class="span-6">
                <strong>Data/ora programarii:</strong>
                <?php if (! empty($bookingRow['appointment_at'])) : ?>
                    <?= esc((string) $bookingRow['appointment_at']) ?>
                <?php else : ?>
                    <?= esc((string) ($bookingRow['appointment_date'] ?? '')) ?> <?= esc((string) ($bookingRow['appointment_time'] ?? '')) ?>
                <?php endif; ?>
            </div>
            <div class="span-6"><strong>Sursa:</strong> <?= esc((string) ($bookingRow['source'] ?? 'website')) ?></div>
            <div class="span-6"><strong>Status:</strong> <span class="status-pill <?= esc((string) $bookingRow['status']) ?>"><?= esc((string) $bookingRow['status']) ?></span></div>
            <div class="span-6"><strong>Data crearii:</strong> <?= esc((string) $bookingRow['created_at']) ?></div>
            <div class="span-6"><strong>IP:</strong> <?= esc((string) ($bookingRow['ip_address'] ?? '-')) ?></div>
            <div class="span-6"><strong>Actualizat de admin ID:</strong> <?= esc((string) ($bookingRow['updated_by_admin_id'] ?? '-')) ?></div>
            <div class="span-12">
                <label class="admin-label">Mesaj client</label>
                <div class="surface" style="background:#f9fbff">
                    <div class="surface-body"><?= nl2br(esc((string) ($bookingRow['message'] ?? ''))) ?></div>
                </div>
            </div>
            <div class="span-12">
                <label class="admin-label">Note interne</label>
                <div class="surface" style="background:#f9fbff">
                    <div class="surface-body"><?= nl2br(esc((string) ($bookingRow['internal_notes'] ?? ''))) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Actualizeaza rapid statusul</h2>
    </div>
    <div class="surface-body">
        <form method="post" action="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $bookingRow['id']) ?>/status" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="status">Status</label>
                <select id="status" name="status" class="admin-select" required>
                    <?php foreach ($statusList as $s) : ?>
                        <option value="<?= esc($s) ?>" <?= $s === $bookingRow['status'] ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="span-3" style="display:flex;align-items:end">
                <button type="submit" class="btn-primary-soft">Salveaza statusul</button>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
