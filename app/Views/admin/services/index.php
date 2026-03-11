<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-label">Total servicii</div>
        <div class="stat-value"><?= esc((string) ($stats['total'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Servicii active</div>
        <div class="stat-value"><?= esc((string) ($stats['active'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Servicii inactive</div>
        <div class="stat-value"><?= esc((string) ($stats['inactive'] ?? 0)) ?></div>
    </article>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Filtre servicii</h2>
        <p class="surface-subtitle">Administreaza lista de servicii si duratele de lucru.</p>
    </div>
    <div class="surface-body">
        <form method="get" action="<?= esc($baseUrl) ?>/admin/servicii" class="admin-form-grid">
            <div class="span-6">
                <label class="admin-label" for="q">Cautare</label>
                <input class="admin-input" id="q" name="q" type="text" placeholder="Nume serviciu" value="<?= esc((string) $query) ?>">
            </div>
            <div class="span-3">
                <label class="admin-label" for="active">Status</label>
                <select class="admin-select" id="active" name="active">
                    <option value="">Toate</option>
                    <option value="1" <?= $active === '1' ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $active === '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="span-3" style="display:flex;align-items:end">
                <button type="submit" class="btn-primary-soft" style="width:100%">Filtreaza</button>
            </div>
            <div class="span-12">
                <div class="filters">
                    <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/servicii">Reset</a>
                    <a class="btn-primary-soft" href="<?= esc($createAction) ?>">Adauga serviciu</a>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Lista servicii</h2>
    </div>
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Serviciu</th>
                <th>Durata</th>
                <th>Ordine</th>
                <th>Status</th>
                <th>Slug</th>
                <th>Actiuni</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($services)) : ?>
                <tr><td colspan="7">Nu exista servicii.</td></tr>
            <?php else : ?>
                <?php foreach ($services as $row) : ?>
                    <tr>
                        <td>#<?= esc((string) $row['id']) ?></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><?= esc((string) $row['duration_minutes']) ?> min</td>
                        <td><?= esc((string) $row['display_order']) ?></td>
                        <td>
                            <span class="status-pill <?= (int) $row['is_active'] === 1 ? 'completed' : 'cancelled' ?>">
                                <?= (int) $row['is_active'] === 1 ? 'activ' : 'inactiv' ?>
                            </span>
                        </td>
                        <td><?= esc((string) $row['slug']) ?></td>
                        <td>
                            <div class="filters">
                                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/servicii/<?= esc((string) $row['id']) ?>/edit">Edit</a>
                                <form method="post" action="<?= esc($baseUrl) ?>/admin/servicii/<?= esc((string) $row['id']) ?>/status">
                                    <button type="submit" class="btn-outline-soft"><?= (int) $row['is_active'] === 1 ? 'Dezactiveaza' : 'Activeaza' ?></button>
                                </form>
                                <form method="post" action="<?= esc($baseUrl) ?>/admin/servicii/<?= esc((string) $row['id']) ?>/delete" onsubmit="return confirm('Stergi acest serviciu?');">
                                    <button type="submit" class="btn-danger-soft">Sterge</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if ($pager) : ?>
    <section class="surface">
        <div class="surface-body">
            <?= $pager->links() ?>
        </div>
    </section>
<?php endif; ?>
<?= $this->endSection() ?>
