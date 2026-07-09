<?php
/** @var array $data */
$user = currentUser();
$activeUser = $user ?? ['name' => '', 'avatar' => null, 'theme' => 'light'];
$initials = mb_strtoupper(mb_substr($activeUser['name'] ?? 'U', 0, 1));

$flashMessages = [
    'success' => getFlash('success'),
    'error'   => getFlash('error'),
    'info'    => getFlash('info'),
    'warning' => getFlash('warning'),
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?= e($activeUser['theme'] ?? 'light') ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= isset($pageTitle) ? e($pageTitle) . ' · ' : '' ?><?= APP_NAME ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body data-user-theme="<?= e($activeUser['theme'] ?? 'light') ?>">

<div class="sidebar-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:99;"></div>

<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-badge"><i class="fa-solid fa-wallet"></i></span>
            <span><?= APP_NAME ?></span>
        </div>

        <nav class="flex-grow-1 overflow-auto">
            <div class="nav-section-title">Principal</div>
            <a href="<?= url('dashboard') ?>" class="nav-link-item"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="<?= url('calendar') ?>" class="nav-link-item"><i class="fa-solid fa-calendar-days"></i> Calendário</a>

            <div class="nav-section-title">Financeiro</div>
            <a href="<?= url('transactions') ?>" class="nav-link-item"><i class="fa-solid fa-arrow-right-arrow-left"></i> Receitas &amp; Despesas</a>
            <a href="<?= url('recurring') ?>" class="nav-link-item"><i class="fa-solid fa-rotate"></i> Despesas Fixas</a>
            <a href="<?= url('accounts') ?>" class="nav-link-item"><i class="fa-solid fa-building-columns"></i> Contas</a>
            <a href="<?= url('cards') ?>" class="nav-link-item"><i class="fa-solid fa-credit-card"></i> Cartões</a>
            <a href="<?= url('invoices') ?>" class="nav-link-item"><i class="fa-solid fa-file-invoice-dollar"></i> Faturas</a>
            <a href="<?= url('goals') ?>" class="nav-link-item"><i class="fa-solid fa-bullseye"></i> Metas</a>
            <a href="<?= url('categories') ?>" class="nav-link-item"><i class="fa-solid fa-tags"></i> Categorias</a>

            <div class="nav-section-title">Análises</div>
            <a href="<?= url('reports') ?>" class="nav-link-item"><i class="fa-solid fa-chart-line"></i> Relatórios</a>
            <a href="<?= url('search') ?>" class="nav-link-item"><i class="fa-solid fa-magnifying-glass"></i> Pesquisar</a>

            <div class="nav-section-title">Conta</div>
            <a href="<?= url('notifications') ?>" class="nav-link-item"><i class="fa-solid fa-bell"></i> Notificações</a>
            <a href="<?= url('profile') ?>" class="nav-link-item"><i class="fa-solid fa-user"></i> Perfil</a>
            <a href="<?= url('settings') ?>" class="nav-link-item"><i class="fa-solid fa-gear"></i> Configurações</a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= url('auth/logout') ?>" class="nav-link-item text-danger"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-icon d-lg-none" onclick="toggleSidebar()" type="button"><i class="fa-solid fa-bars"></i></button>
                <div class="d-none d-md-block">
                    <div class="fw-semibold"><?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?></div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button class="theme-toggle" onclick="toggleTheme()" type="button" title="Alternar tema">
                    <i class="fa-solid fa-moon" data-theme-icon></i>
                </button>
                <a href="<?= url('notifications') ?>" class="btn-icon position-relative" title="Notificações">
                    <i class="fa-solid fa-bell"></i>
                    <?php if (!empty($unreadNotifications)): ?>
                        <span class="position-absolute top-0 end-0 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    <?php endif; ?>
                </a>
                <a href="<?= url('profile') ?>" class="avatar-circle" title="<?= e($activeUser['name'] ?? '') ?>">
                    <?php if (!empty($activeUser['avatar'])): ?>
                        <img src="<?= asset('uploads/avatars/' . e($activeUser['avatar'])) ?>" alt="">
                    <?php else: ?>
                        <?= e($initials) ?>
                    <?php endif; ?>
                </a>
            </div>
        </header>

        <main class="page-container">
            <?= renderFlashAlerts($flashMessages) ?>
            <?= $content ?>
        </main>
    </div>
</div>

<nav class="bottom-nav">
    <div class="bottom-nav-inner">
        <a href="<?= url('dashboard') ?>" class="bottom-nav-item"><i class="fa-solid fa-house"></i> Início</a>
        <a href="<?= url('transactions') ?>" class="bottom-nav-item"><i class="fa-solid fa-arrow-right-arrow-left"></i> Movimentos</a>
        <a href="<?= url('cards') ?>" class="bottom-nav-item"><i class="fa-solid fa-credit-card"></i> Cartões</a>
        <a href="<?= url('reports') ?>" class="bottom-nav-item"><i class="fa-solid fa-chart-line"></i> Relatórios</a>
        <a href="<?= url('profile') ?>" class="bottom-nav-item"><i class="fa-solid fa-user"></i> Perfil</a>
    </div>
</nav>

<button class="fab d-lg-none" type="button" onclick="window.location.href='<?= url('transactions/create') ?>'" title="Novo lançamento">
    <i class="fa-solid fa-plus"></i>
</button>

<script>
    window.APP_URL = <?= json_encode(rtrim(APP_URL, '/')) ?>;
    window.CSRF_TOKEN = <?= json_encode(csrf_token_value()) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<script src="<?= asset('assets/js/charts.js') ?>"></script>
<?= $pageScripts ?? '' ?>
</body>
</html>
