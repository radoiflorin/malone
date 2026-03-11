<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $baseUrl = rtrim((string) config('App')->baseURL, '/'); ?>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-label">Programari luna</div>
        <div class="stat-value"><?= esc((string) ($monthStats['total'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Zile ocupate</div>
        <div class="stat-value"><?= esc((string) ($monthStats['busy_days'] ?? 0)) ?></div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Luna</div>
        <div class="stat-value" style="font-size:1.15rem"><?= esc((string) $monthLabel) ?></div>
    </article>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Mini-calendar programari</h2>
        <p class="surface-subtitle">Vedere rapida pe zile ocupate si intervale blocate.</p>
    </div>
    <div class="surface-body">
        <div class="filters" style="justify-content:space-between;margin-bottom:.8rem">
            <div class="filters">
                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari">Inapoi la lista</a>
                <a class="btn-primary-soft" href="<?= esc($baseUrl) ?>/admin/programari/nou">Programare noua</a>
            </div>
            <div class="filters">
                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/calendar?month=<?= esc($prevMonth) ?>">&larr; Luna anterioara</a>
                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/calendar?month=<?= esc(date('Y-m')) ?>">Luna curenta</a>
                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/calendar?month=<?= esc($nextMonth) ?>">Luna urmatoare &rarr;</a>
            </div>
        </div>

        <div class="calendar-scroll">
            <div class="mini-calendar">
                <div class="mini-calendar-head">Luni</div>
                <div class="mini-calendar-head">Marti</div>
                <div class="mini-calendar-head">Miercuri</div>
                <div class="mini-calendar-head">Joi</div>
                <div class="mini-calendar-head">Vineri</div>
                <div class="mini-calendar-head">Sambata</div>
                <div class="mini-calendar-head">Duminica</div>

                <?php foreach ($calendarCells as $cell) : ?>
                    <?php
                    $date = (string) ($cell['date'] ?? '');
                    $summary = $daySummary[$date] ?? null;
                    $isSelected = $date === $selectedDate;
                    ?>
                    <a class="mini-calendar-day <?= ! ($cell['in_month'] ?? false) ? 'outside' : '' ?> <?= ($cell['is_today'] ?? false) ? 'today' : '' ?> <?= $isSelected ? 'selected' : '' ?>"
                       href="<?= esc($baseUrl) ?>/admin/programari/calendar?month=<?= esc($month) ?>&day=<?= esc($date) ?>">
                        <div class="day-top">
                            <span class="day-num"><?= esc((string) ($cell['day'] ?? '')) ?></span>
                            <?php if ($summary !== null) : ?>
                                <span class="day-total"><?= esc((string) ($summary['total'] ?? 0)) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php if ($summary !== null) : ?>
                        <?php if (! empty($summary['day_window'])) : ?>
                            <div class="day-window"><?= esc((string) $summary['day_window']) ?></div>
                        <?php endif; ?>
                        <div class="day-meta">
                            <?php if (! empty($summary['new'])) : ?><span class="dot-pill new">N <?= esc((string) $summary['new']) ?></span><?php endif; ?>
                            <?php if (! empty($summary['confirmed'])) : ?><span class="dot-pill confirmed">C <?= esc((string) $summary['confirmed']) ?></span><?php endif; ?>
                            <?php if (! empty($summary['completed'])) : ?><span class="dot-pill completed">F <?= esc((string) $summary['completed']) ?></span><?php endif; ?>
                            <?php if (! empty($summary['cancelled'])) : ?><span class="dot-pill cancelled">A <?= esc((string) $summary['cancelled']) ?></span><?php endif; ?>
                        </div>
                        <?php if (! empty($summary['booking_preview']) && is_array($summary['booking_preview'])) : ?>
                            <div class="day-bookings">
                                <?php foreach ($summary['booking_preview'] as $bookingLine) : ?>
                                    <?php
                                    $tone = (string) ($bookingLine['tone'] ?? 'unconfirmed');
                                    $toneClass = $tone === 'confirmed' ? 'confirmed' : 'unconfirmed';
                                    ?>
                                    <span class="booking-mini <?= esc($toneClass) ?>"><?= esc((string) ($bookingLine['label'] ?? '')) ?></span>
                                <?php endforeach; ?>
                                <?php if (! empty($summary['booking_more'])) : ?>
                                    <span class="booking-mini more">+<?= esc((string) $summary['booking_more']) ?> programari</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title">Detalii zi: <?= esc($selectedDate) ?></h2>
        <p class="surface-subtitle">Intervale blocate si lista programarilor din ziua selectata.</p>
    </div>
    <div class="surface-body">
        <div class="calendar-intervals">
            <?php if (empty($selectedDayBusyIntervals)) : ?>
                <span class="muted">Nu exista intervale ocupate (status nou/confirmat).</span>
            <?php else : ?>
                <?php foreach ($selectedDayBusyIntervals as $interval) : ?>
                    <span class="interval-chip">
                        <?= esc(substr((string) ($interval['start_at'] ?? ''), 11, 5)) ?>
                        -
                        <?= esc(substr((string) ($interval['end_at'] ?? ''), 11, 5)) ?>
                        | <?= esc((string) ($interval['service'] ?? '')) ?>
                    </span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="table-wrap" style="margin-top:.9rem">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Ora</th>
                    <th>Client</th>
                    <th>Serviciu</th>
                    <th>Durata</th>
                    <th>Status</th>
                    <th>Actiune</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($selectedDayBookings)) : ?>
                    <tr><td colspan="6">Nu exista programari in aceasta zi.</td></tr>
                <?php else : ?>
                    <?php foreach ($selectedDayBookings as $row) : ?>
                        <tr>
                            <td><?= esc((string) ($row['display_time'] ?? '--:--')) ?></td>
                            <td>
                                <div><?= esc((string) ($row['name'] ?? '')) ?></div>
                                <div class="muted"><?= esc((string) ($row['phone'] ?? '')) ?></div>
                            </td>
                            <td><?= esc((string) ($row['service'] ?? '')) ?></td>
                            <td><?= esc((string) ($row['service_duration_minutes'] ?? 60)) ?> min</td>
                            <td><span class="status-pill <?= esc((string) ($row['status'] ?? 'new')) ?>"><?= esc((string) ($row['status'] ?? 'new')) ?></span></td>
                            <td>
                                <a class="btn-outline-soft" href="<?= esc($baseUrl) ?>/admin/programari/<?= esc((string) ($row['id'] ?? 0)) ?>">Detalii</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
