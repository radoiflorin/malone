<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-label">Noi</div>
        <div class="stat-value"><?= esc((string) ($statusStats['new'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Confirmate</div>
        <div class="stat-value"><?= esc((string) ($statusStats['confirmed'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Finalizate</div>
        <div class="stat-value"><?= esc((string) ($statusStats['completed'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Anulate</div>
        <div class="stat-value"><?= esc((string) ($statusStats['cancelled'] ?? 0)) ?></div>
    </article>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Filtre programari</h2>
        <p class="surface-subtitle">Cautare rapida dupa client, serviciu, status si perioada.</p>
    </div>
    <div class="surface-body">
        <form method="get" action="<?= esc($baseUrl) ?>/admin/programari" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="q">Cautare</label>
                <input class="admin-input" id="q" name="q" type="text" placeholder="Nume, email, telefon, serviciu" value="<?= esc($query) ?>">
            </div>
            <div class="span-3">
                <label class="admin-label" for="status">Status</label>
                <select class="admin-select" id="status" name="status">
                    <option value="">Toate</option>
                    <?php foreach ($statusList as $s) : ?>
                        <option value="<?= esc($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="span-2">
                <label class="admin-label" for="date_from">De la</label>
                <input class="admin-input" id="date_from" name="date_from" type="date" value="<?= esc($dateFrom) ?>">
            </div>
            <div class="span-2">
                <label class="admin-label" for="date_to">Pana la</label>
                <input class="admin-input" id="date_to" name="date_to" type="date" value="<?= esc($dateTo) ?>">
            </div>
            <div class="span-1" style="display:flex;align-items:end">
                <button type="submit" class="btn-primary-soft" style="width:100%">Filtreaza</button>
            </div>
            <div class="span-12">
                <div class="filters">
                    <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari">Reset</a>
                    <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/calendar">Mini-calendar</a>
                    <a class="btn-primary-soft" href="<?= esc($baseUrl) ?>/admin/programari/nou">Programare noua</a>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Lista programari</h2>
    </div>
    <div class="surface-body table-wrap">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Contact</th>
                <th>Serviciu</th>
                <th>Durata</th>
                <th>Programare</th>
                <th>Status</th>
                <th>Sursa</th>
                <th>Actiuni</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($bookings)) : ?>
                <tr><td colspan="9">Nu exista programari pentru filtrele selectate.</td></tr>
            <?php else : ?>
                <?php foreach ($bookings as $row) : ?>
                    <tr>
                        <td>#<?= esc((string) $row['id']) ?></td>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td>
                            <div><?= esc((string) $row['email']) ?></div>
                            <div class="muted"><?= esc((string) $row['phone']) ?></div>
                        </td>
                        <td><?= esc((string) $row['service']) ?></td>
                        <td>
                            <?php if (! empty($row['service_duration_minutes'])) : ?>
                                <?= esc((string) $row['service_duration_minutes']) ?> min
                            <?php else : ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (! empty($row['appointment_at'])) : ?>
                                <?= esc((string) $row['appointment_at']) ?>
                            <?php else : ?>
                                <?= esc((string) ($row['appointment_date'] ?? '')) ?> <?= esc((string) ($row['appointment_time'] ?? '')) ?>
                            <?php endif; ?>
                        </td>
                        <td><span class="status-pill <?= esc((string) $row['status']) ?>"><?= esc((string) $row['status']) ?></span></td>
                        <td><?= esc((string) ($row['source'] ?? 'website')) ?></td>
                        <td>
                            <div class="filters">
                                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $row['id']) ?>">Detalii</a>
                                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $row['id']) ?>/edit">Edit</a>
                                <form method="post" action="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) $row['id']) ?>/delete" onsubmit="return confirm('Stergi aceasta programare?');">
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
