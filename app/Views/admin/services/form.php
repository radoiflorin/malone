<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $service = (array) $service; ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title"><?= esc($mode === 'create' ? 'Adauga serviciu' : 'Editeaza serviciu') ?></h2>
        <p class="surface-subtitle">Seteaza durata de lucru in minute. Acest timp va fi folosit la programari.</p>
    </div>
    <div class="surface-body">
        <div class="filters" style="margin-bottom:.8rem">
            <a class="btn-outline-soft" href="<?= esc($cancelAction) ?>">Inapoi</a>
        </div>

        <form method="post" action="<?= esc($formAction) ?>" class="admin-form-grid">
            <div class="span-6">
                <label class="admin-label" for="name">Nume serviciu</label>
                <input class="admin-input" id="name" name="name" type="text" value="<?= esc((string) old('name', $service['name'] ?? '')) ?>" required>
            </div>
            <div class="span-6">
                <label class="admin-label" for="slug">Slug (optional)</label>
                <input class="admin-input" id="slug" name="slug" type="text" value="<?= esc((string) old('slug', $service['slug'] ?? '')) ?>" placeholder="ex: detailing-int-textil-complet">
            </div>
            <div class="span-4">
                <label class="admin-label" for="duration_minutes">Durata (minute)</label>
                <input class="admin-input" id="duration_minutes" name="duration_minutes" type="number" min="15" max="1440" step="15" value="<?= esc((string) old('duration_minutes', $service['duration_minutes'] ?? '60')) ?>" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="display_order">Ordine afisare</label>
                <input class="admin-input" id="display_order" name="display_order" type="number" min="0" step="1" value="<?= esc((string) old('display_order', $service['display_order'] ?? '0')) ?>">
            </div>
            <div class="span-4">
                <label class="admin-label" for="is_active">Status</label>
                <select class="admin-select" id="is_active" name="is_active">
                    <option value="1" <?= (string) old('is_active', (string) ($service['is_active'] ?? '1')) === '1' ? 'selected' : '' ?>>Activ</option>
                    <option value="0" <?= (string) old('is_active', (string) ($service['is_active'] ?? '1')) === '0' ? 'selected' : '' ?>>Inactiv</option>
                </select>
            </div>

            <div class="span-12">
                <div class="filters">
                    <button type="submit" class="btn-primary-soft"><?= esc($mode === 'create' ? 'Adauga serviciul' : 'Salveaza modificarile') ?></button>
                    <a class="btn-outline-soft" href="<?= esc($cancelAction) ?>">Renunta</a>
                </div>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
