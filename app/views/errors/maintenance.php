<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Em manutenção · <?= defined('APP_NAME') ? APP_NAME : 'Finanças+' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<?php if (function_exists('asset')): ?><link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet"><?php endif; ?>
</head>
<body style="font-family:'Inter',sans-serif;">
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:100vh;padding:24px;">
    <i class="fa-solid fa-screwdriver-wrench" style="font-size:3.2rem;color:#F59E0B;"></i>
    <h4 class="fw-bold mt-3">Estamos em manutenção</h4>
    <p class="text-muted">Voltamos em breve. Obrigado pela paciência!</p>
</div>
</body>
</html>
