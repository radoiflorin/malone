<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Mesaje de contact</h2>
        <p class="surface-subtitle">Filtreaza si deschide rapid orice mesaj.</p>
    </div>
    <div class="surface-body">
        <div class="filters">
            <a class="btn-outline-soft <?= $status === '' ? 'active' : '' ?>" href="<?= esc($baseUrl) ?>/admin/mesaje">Toate</a>
            <?php foreach ($statusList as $s) : ?>
                <a class="btn-outline-soft <?= $status === $s ? 'active' : '' ?>" href="<?= esc($baseUrl) ?>/admin/mesaje?status=<?= esc($s) ?>"><?= esc(ucfirst($s)) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nume</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($messages)) : ?>
                <tr><td colspan="6">Nu exista inregistrari.</td></tr>
            <?php else : ?>
                <?php foreach ($messages as $row) : ?>
                    <tr>
                        <td><a href="<?= esc($baseUrl) ?>/admin/mesaje/<?= esc((string) $row['id']) ?>">#<?= esc((string) $row['id']) ?></a></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><?= esc((string) $row['email']) ?></td>
                        <td><?= esc((string) $row['phone']) ?></td>
                        <td><span class="status-pill <?= esc((string) $row['status']) ?>"><?= esc((string) $row['status']) ?></span></td>
                        <td><?= esc((string) $row['created_at']) ?></td>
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
