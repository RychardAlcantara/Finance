<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Relatório financeiro · <?= APP_NAME ?></title>
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #14161A; padding: 32px; }
    .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #635BFF; padding-bottom: 16px; margin-bottom: 24px; }
    .header h1 { font-size: 1.3rem; margin: 0; }
    .header .brand { font-weight: 800; color: #635BFF; }
    .summary { display: flex; gap: 16px; margin-bottom: 24px; }
    .summary div { flex: 1; border: 1px solid #EBEDF2; border-radius: 10px; padding: 12px 16px; }
    .summary .label { font-size: .75rem; color: #6B7280; }
    .summary .value { font-size: 1.1rem; font-weight: 700; }
    table { width: 100%; border-collapse: collapse; font-size: .85rem; }
    th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #EBEDF2; }
    th { background: #F7F8FA; font-size: .72rem; text-transform: uppercase; color: #6B7280; }
    .text-end { text-align: right; }
    .text-success { color: #10B981; }
    .text-danger { color: #EF4444; }
    .no-print { margin-top: 20px; }
    @media print { .no-print { display: none; } body { padding: 0; } }
</style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Relatório financeiro</h1>
            <div style="font-size:.85rem;color:#6B7280;">
                Período: <?= formatDate($filters['date_from'] ?? null) ?> a <?= formatDate($filters['date_to'] ?? null) ?>
                &middot; Gerado em <?= date('d/m/Y H:i') ?> por <?= e($user['name']) ?>
            </div>
        </div>
        <div class="brand"><?= APP_NAME ?></div>
    </div>

    <div class="summary">
        <div><div class="label">Receitas</div><div class="value text-success"><?= formatMoney($totalReceitas) ?></div></div>
        <div><div class="label">Despesas</div><div class="value text-danger"><?= formatMoney($totalDespesas) ?></div></div>
        <div><div class="label">Saldo</div><div class="value"><?= formatMoney($totalReceitas - $totalDespesas) ?></div></div>
        <div><div class="label">Lançamentos</div><div class="value"><?= count($transactions) ?></div></div>
    </div>

    <table>
        <thead><tr><th>Data</th><th>Tipo</th><th>Descrição</th><th>Categoria</th><th>Conta</th><th class="text-end">Valor</th></tr></thead>
        <tbody>
        <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= formatDate($t['date']) ?></td>
                <td><?= $t['type'] === 'receita' ? 'Receita' : 'Despesa' ?></td>
                <td><?= e($t['description']) ?></td>
                <td><?= e($t['category_name'] ?? '—') ?></td>
                <td><?= e($t['account_name'] ?? '—') ?></td>
                <td class="text-end <?= $t['type'] === 'receita' ? 'text-success' : 'text-danger' ?>"><?= formatMoney($t['amount']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="no-print">
        <button onclick="window.print()">Imprimir / Salvar como PDF</button>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
