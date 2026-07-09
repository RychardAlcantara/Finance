<?php
$flashMessages = [
    'success' => getFlash('success'),
    'error'   => getFlash('error'),
    'info'    => getFlash('info'),
    'warning' => getFlash('warning'),
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle) . ' · ' : '' ?><?= APP_NAME ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>

<div class="auth-shell">
    <div class="auth-card fade-in" data-aos="fade-up">
        <div class="text-center mb-4">
            <span class="brand-badge d-inline-flex mb-2" style="width:48px;height:48px;">
                <i class="fa-solid fa-wallet"></i>
            </span>
            <h4 class="fw-bold mb-0 mt-2"><?= APP_NAME ?></h4>
            <p class="text-muted small mb-0">Seu controle financeiro pessoal</p>
        </div>

        <?= renderFlashAlerts($flashMessages) ?>
        <?= $content ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
