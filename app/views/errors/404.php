<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Página não encontrada · <?= defined('APP_NAME') ? APP_NAME : 'Finanças+' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<?php if (function_exists('asset')): ?><link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet"><?php endif; ?>
</head>
<body style="font-family:'Inter',sans-serif;">
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:100vh;padding:24px;">
    <div style="font-size:5rem;font-weight:800;color:#635BFF;line-height:1;">404</div>
    <h4 class="fw-bold mt-3">Página não encontrada</h4>
    <p class="text-muted">O endereço acessado não existe ou foi movido.</p>
    <a href="<?= function_exists('url') ? url('dashboard') : '/' ?>" class="btn btn-primary mt-2 px-4">Voltar ao início</a>
</div>
</body>
</html>
