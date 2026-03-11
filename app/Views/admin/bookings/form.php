<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$baseUrl = rtrim((string) config('App')->baseURL, '/');
$booking = (array) $booking;
$services = is_array($services ?? null) ? $services : [];
$selectedServiceId = (string) old('service_id', (string) ($booking['service_id'] ?? ''));
$selectedServiceName = (string) old('service', (string) ($booking['service'] ?? ''));
?>

<section class="surface">
    <div class="surface-head">
        <h2 class="surface-title"><?= esc($mode === 'create' ? 'Programare noua' : 'Editare programare') ?></h2>
        <p class="surface-subtitle">Completeaza datele clientului si detaliile rezervarii.</p>
    </div>
    <div class="surface-body">
        <div class="filters" style="margin-bottom:.8rem">
            <a class="btn-outline-soft" href="<?= esc($cancelAction) ?>">Inapoi</a>
        </div>

        <form method="post" action="<?= esc($formAction) ?>" class="admin-form-grid">
            <div class="span-4">
                <label class="admin-label" for="name">Nume client</label>
                <input class="admin-input" id="name" name="name" type="text" value="<?= esc((string) old('name', $booking['name'] ?? '')) ?>" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="email">Email</label>
                <input class="admin-input" id="email" name="email" type="email" value="<?= esc((string) old('email', $booking['email'] ?? '')) ?>" required>
            </div>
            <div class="span-4">
                <label class="admin-label" for="phone">Telefon</label>
                <input class="admin-input" id="phone" name="phone" type="text" value="<?= esc((string) old('phone', $booking['phone'] ?? '')) ?>" required>
            </div>

            <div class="span-4">
                <label class="admin-label" for="service_id">Serviciu</label>
                <select class="admin-select" id="service_id" name="service_id">
                    <option value="">Selecteaza serviciu</option>
                    <?php foreach ($services as $serviceRow) : ?>
                        <?php $serviceId = (string) ($serviceRow['id'] ?? ''); ?>
                        <option value="<?= esc($serviceId) ?>" <?= $selectedServiceId === $serviceId ? 'selected' : '' ?>>
                            <?= esc((string) ($serviceRow['name'] ?? '')) ?> (<?= esc((string) ($serviceRow['duration_minutes'] ?? 0)) ?> min)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="span-2">
                <label class="admin-label" for="service">Serviciu manual</label>
                <input class="admin-input" id="service" name="service" type="text" value="<?= esc($selectedServiceName) ?>" placeholder="Doar daca nu exista in lista">
            </div>
            <div class="span-2">
                <label class="admin-label" for="appointment_date">Data</label>
                <input class="admin-input" id="appointment_date" name="appointment_date" type="date" value="<?= esc((string) old('appointment_date', $booking['appointment_date'] ?? '')) ?>" required>
            </div>
            <div class="span-2">
                <label class="admin-label" for="appointment_time">Ora</label>
                <input class="admin-input" id="appointment_time" name="appointment_time" type="time" value="<?= esc((string) old('appointment_time', $booking['appointment_time'] ?? '')) ?>" required>
            </div>
            <div class="span-2">
                <label class="admin-label" for="status">Status</label>
                <select class="admin-select" id="status" name="status" required>
                    <?php foreach ($statusList as $s) : ?>
                        <option value="<?= esc($s) ?>" <?= old('status', $booking['status'] ?? 'new') === $s ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="span-2">
                <label class="admin-label" for="source">Sursa</label>
                <select class="admin-select" id="source" name="source" required>
                    <?php foreach ($sourceList as $s) : ?>
                        <option value="<?= esc($s) ?>" <?= old('source', $booking['source'] ?? 'admin') === $s ? 'selected' : '' ?>><?= esc($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="span-6">
                <label class="admin-label" for="message">Mesaj client</label>
                <textarea class="admin-textarea" id="message" name="message"><?= esc((string) old('message', $booking['message'] ?? '')) ?></textarea>
            </div>
            <div class="span-6">
                <label class="admin-label" for="internal_notes">Note interne</label>
                <textarea class="admin-textarea" id="internal_notes" name="internal_notes"><?= esc((string) old('internal_notes', $booking['internal_notes'] ?? '')) ?></textarea>
            </div>

            <div class="span-12">
                <div class="filters">
                    <button type="submit" class="btn-primary-soft"><?= esc($mode === 'create' ? 'Creeaza programarea' : 'Salveaza modificarile') ?></button>
                    <a class="btn-outline-soft" href="<?= esc($cancelAction) ?>">Renunta</a>
                </div>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
