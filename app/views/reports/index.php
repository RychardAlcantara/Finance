<?php
$queryString = http_build_query($filters);
?>
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Relatórios</h1>
        <p class="page-subtitle">Analise suas movimentações por período, categoria, conta ou tipo.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('reports/exportCsv?' . $queryString) ?>" class="btn btn-light"><i class="fa-solid fa-file-csv me-1"></i> CSV</a>
        <a href="<?= url('reports/print?' . $queryString) ?>" target="_blank" class="btn btn-primary"><i class="fa-solid fa-file-pdf me-1"></i> PDF</a>
    </div>
</div>

<form method="GET" action="<?= url('reports') ?>" class="card-surface p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">De</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Até</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($filters['date_to'] ?? '') ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Tipo</label>
            <select name="type" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="receita" <?= ($filters['type'] ?? '') === 'receita' ? 'selected' : '' ?>>Receita</option>
                <option value="despesa" <?= ($filters['type'] ?? '') === 'despesa' ? 'selected' : '' ?>>Despesa</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Categoria</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Todas</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (string)($filters['category_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Conta</label>
            <select name="account_id" class="form-select form-select-sm">
                <option value="">Todas</option>
                <?php foreach ($accounts as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= (string)($filters['account_id'] ?? '') === (string)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <button class="btn btn-primary btn-sm w-100" type="submit">Filtrar</button>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="stat-label">Total de receitas</div><div class="stat-value text-success"><?= formatMoney($totalReceitas) ?></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="stat-label">Total de despesas</div><div class="stat-value text-danger"><?= formatMoney($totalDespesas) ?></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="stat-label">Saldo do período</div><div class="stat-value"><?= formatMoney($totalReceitas - $totalDespesas) ?></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="stat-label">Lançamentos</div><div class="stat-value"><?= count($transactions) ?></div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card-surface p-4 h-100">
            <h6 class="fw-bold mb-3">Despesas por categoria</h6>
            <?php if (empty($categoriaDespesas)): ?>
                <div class="empty-state py-4"><i class="fa-solid fa-chart-pie"></i><p class="mb-0 small">Sem dados no período.</p></div>
            <?php else: ?>
                <canvas id="chartReportCategorias" height="220"></canvas>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-surface p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Lançamentos do período</h6>
            </div>
            <?php if (empty($transactions)): ?>
                <div class="empty-state py-4"><i class="fa-solid fa-receipt"></i><p class="mb-0 small">Nenhum lançamento no período selecionado.</p></div>
            <?php else: ?>
                <div class="table-responsive" style="max-height:420px;">
                    <table class="table-modern">
                        <thead><tr><th>Data</th><th>Descrição</th><th>Categoria</th><th class="text-end">Valor</th></tr></thead>
                        <tbody>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?= formatDate($t['date']) ?></td>
                                <td><?= e($t['description']) ?></td>
                                <td><?= e($t['category_name'] ?? '—') ?></td>
                                <td class="text-end fw-semibold <?= $t['type'] === 'receita' ? 'text-success' : 'text-danger' ?>">
                                    <?= $t['type'] === 'receita' ? '+' : '-' ?> <?= formatMoney($t['amount']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($categoriaDespesas)): ?>
    FinanceCharts.pieCategorias(
        'chartReportCategorias',
        <?= json_encode(array_column($categoriaDespesas, 'name')) ?>,
        <?= json_encode(array_map('floatval', array_column($categoriaDespesas, 'total'))) ?>,
        <?= json_encode(array_column($categoriaDespesas, 'color')) ?>
    );
    <?php endif; ?>
});
</script>
<?php $pageScripts = ob_get_clean(); ?>
