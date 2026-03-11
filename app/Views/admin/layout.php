<?php
$baseUrl = rtrim((string) config('App')->baseURL, '/');
$adminName = (string) session()->get('admin_user_name');
$title = (string) ($title ?? 'Admin');
$adminCssPath = FCPATH . 'css/admin-modern.css';
$currentPath = ltrim((string) service('uri')->getPath(), '/');
$normalizedPath = preg_replace('#^malone(?:/public)?/#', '', $currentPath) ?? $currentPath;

$adminLink = static function (string $path = '') use ($baseUrl): string {
    $path = ltrim($path, '/');
    if ($path === '') {
        return $baseUrl . '/admin';
    }

    return $baseUrl . '/admin/' . $path;
};

$isActive = static function (array $prefixes) use ($normalizedPath): bool {
    foreach ($prefixes as $prefix) {
        $prefix = trim($prefix, '/');
        if ($prefix === '') {
            if ($normalizedPath === 'admin' || $normalizedPath === '') {
                return true;
            }
            continue;
        }
        if ($normalizedPath === $prefix || str_starts_with($normalizedPath, $prefix . '/')) {
            return true;
        }
    }

    return false;
};
?>
<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - Rural Detailing Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php if (is_file($adminCssPath)) : ?>
        <style><?= file_get_contents($adminCssPath) ?></style>
    <?php endif; ?>
</head>
<body class="admin-body">
<div class="admin-shell" id="adminShell">
    <div class="mobile-sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="admin-sidebar">
        <div class="brand-wrap">
            <span class="brand-chip">RD</span>
            <div class="brand-copy">
                <div class="sub">Control Center</div>
                <div class="title">Rural Detailing</div>
            </div>
        </div>

        <div class="menu-title">Navigare</div>
        <nav class="nav-stack">
            <a class="admin-nav-link <?= $isActive(['admin']) ? 'active' : '' ?>" href="<?= esc($adminLink()) ?>">
                <span class="dot"></span> Dashboard
            </a>
            <a class="admin-nav-link <?= $isActive(['admin/mesaje']) ? 'active' : '' ?>" href="<?= esc($adminLink('mesaje')) ?>">
                <span class="dot"></span> Mesaje contact
            </a>
            <a class="admin-nav-link <?= $isActive(['admin/programari']) ? 'active' : '' ?>" href="<?= esc($adminLink('programari')) ?>">
                <span class="dot"></span> Programari
            </a>
            <a class="admin-nav-link <?= $isActive(['admin/servicii']) ? 'active' : '' ?>" href="<?= esc($adminLink('servicii')) ?>">
                <span class="dot"></span> Servicii
            </a>
            <a class="admin-nav-link <?= $isActive(['admin/utilizatori']) ? 'active' : '' ?>" href="<?= esc($adminLink('utilizatori')) ?>">
                <span class="dot"></span> Utilizatori admin
            </a>
            <a class="admin-nav-link <?= $isActive(['admin/cont']) ? 'active' : '' ?>" href="<?= esc($adminLink('cont')) ?>">
                <span class="dot"></span> Contul meu
            </a>
        </nav>

        <div class="menu-title">Shortcut</div>
        <nav class="nav-stack">
            <a class="admin-nav-link" href="<?= esc($baseUrl) ?>" target="_blank" rel="noopener">
                <span class="dot"></span> Vezi site-ul
            </a>
            <a class="admin-nav-link" href="<?= esc($adminLink('logout')) ?>">
                <span class="dot"></span> Logout
            </a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <div>
                <h1><?= esc($title) ?></h1>
                <div class="muted">Panou de administrare modern</div>
            </div>
            <div class="topbar-right">
                <button type="button" class="btn-soft mobile-only" id="menuToggle">Menu</button>
                <span class="chip"><?= esc($adminName !== '' ? $adminName : 'Administrator') ?></span>
                <a class="btn-outline-soft" href="<?= esc($adminLink('logout')) ?>">Iesire</a>
            </div>
        </header>

        <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')) : ?>
            <div class="flash-stack">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="flash success"><?= esc((string) session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="flash error"><?= esc((string) session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="content-grid">
            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>

<script>
(() => {
    const shell = document.getElementById('adminShell');
    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');
    if (!shell || !toggle || !overlay) return;

    const close = () => shell.classList.remove('sidebar-open');
    toggle.addEventListener('click', () => shell.classList.toggle('sidebar-open'));
    overlay.addEventListener('click', close);
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) close();
    });
})();
</script>
</body>
</html>
