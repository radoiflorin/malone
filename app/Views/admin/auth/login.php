<?php
$baseUrl = rtrim((string) config('App')->baseURL, '/');
$adminCssPath = FCPATH . 'css/admin-modern.css';
?>
<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Rural Detailing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php if (is_file($adminCssPath)) : ?>
        <style><?= file_get_contents($adminCssPath) ?></style>
    <?php endif; ?>
</head>
<body class="admin-auth-body">
<div class="admin-auth-wrap">
    <section class="auth-shell">
        <aside class="auth-aside">
            <h2>Admin Rural Detailing</h2>
            <p>Controleaza cererile, programarile si conturile dintr-un panou rapid, clar si optimizat pentru mobil.</p>
            <div class="auth-bullets">
                <div>• flux simplu pentru mesaje si programari</div>
                <div>• control utilizatori admin</div>
                <div>• interfata responsive pentru telefon</div>
            </div>
        </aside>
        <main class="auth-main">
            <h1 class="auth-title">Autentificare</h1>
            <p class="auth-subtitle">Introdu datele contului de administrare.</p>

            <?php if (session()->getFlashdata('error') || session()->getFlashdata('success')) : ?>
                <div class="flash-stack">
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="flash error"><?= esc((string) session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="flash success"><?= esc((string) session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= esc($baseUrl) ?>/admin/login" class="admin-form-grid">
                <div class="span-12">
                    <label class="admin-label" for="email">Email</label>
                    <input class="admin-input" type="email" id="email" name="email" placeholder="admin@ruraldetailing.ro" required>
                </div>
                <div class="span-12">
                    <label class="admin-label" for="password">Parola</label>
                    <input class="admin-input" type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="span-12">
                    <button type="submit" class="btn-primary-soft" style="width:100%">Intra in admin</button>
                </div>
            </form>
        </main>
    </section>
</div>
</body>
</html>
