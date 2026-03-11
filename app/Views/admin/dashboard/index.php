<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-label">Mesaje total</div>
        <div class="stat-value"><?= esc((string) $stats['messages_total']) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Mesaje noi</div>
        <div class="stat-value"><?= esc((string) $stats['messages_new']) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Programari total</div>
        <div class="stat-value"><?= esc((string) $stats['bookings_total']) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Programari noi</div>
        <div class="stat-value"><?= esc((string) $stats['bookings_new']) ?></div>
    </article>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Actiuni rapide</h2>
        <p class="surface-subtitle">Navigheaza rapid catre zonele esentiale.</p>
    </div>
    <div class="surface-body">
        <div class="filters">
            <a class="btn-primary-soft" href="<?= esc($baseUrl) ?>/admin/mesaje">Mesaje</a>
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari">Programari</a>
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/utilizatori">Utilizatori</a>
            <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/cont">Contul meu</a>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Ultimele mesaje</h2>
        <p class="surface-subtitle">Ultimele 5 intrari primite din formularul de contact.</p>
    </div>
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nume</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($recentMessages)) : ?>
                <tr><td colspan="4">Nu exista mesaje.</td></tr>
            <?php else : ?>
                <?php foreach ($recentMessages as $row) : ?>
                    <tr>
                        <td><a href="<?= esc($baseUrl) ?>/admin/mesaje/<?= esc((string) $row['id']) ?>">#<?= esc((string) $row['id']) ?></a></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><span class="status-pill <?= esc((string) $row['status']) ?>"><?= esc((string) $row['status']) ?></span></td>
                        <td><?= esc((string) $row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Ultimele programari</h2>
        <p class="surface-subtitle">Ultimele 5 cereri de programare.</p>
    </div>
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nume</th>
                <th>Serviciu</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($recentBookings)) : ?>
                <tr><td colspan="5">Nu exista programari.</td></tr>
            <?php else : ?>
                <?php foreach ($recentBookings as $row) : ?>
                    <tr>
                        <td><a href="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $row['id']) ?>">#<?= esc((string) $row['id']) ?></a></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><?= esc((string) $row['service']) ?></td>
                        <td><span class="status-pill <?= esc((string) $row['status']) ?>"><?= esc((string) $row['status']) ?></span></td>
                        <td><?= esc((string) $row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
