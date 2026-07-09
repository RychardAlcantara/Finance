<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Olá, <?= e(explode(' ', currentUser()['name'])[0]) ?> 👋</h1>
        <p class="page-subtitle">Aqui está um resumo da sua vida financeira em <?= monthName((int) date('n')) ?>.</p>
    </div>
    <a href="<?= url('transactions/create') ?>" class="btn btn-primary d-none d-lg-inline-flex align-items-center gap-2">
        <i class="fa-solid fa-plus"></i> Novo lançamento
    </a>
</div>

<!-- Cards principais -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card">
            <div class="stat-icon bg-soft-primary"><i class="fa-solid fa-wallet"></i></div>
            <div class="stat-label">Saldo atual</div>
            <div class="stat-value"><?= formatMoney($saldoAtual) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <div class="stat-icon bg-soft-success"><i class="fa-solid fa-arrow-trend-up"></i></div>
            <div class="stat-label">Receitas do mês</div>
            <div class="stat-value text-success"><?= formatMoney($receitasMes) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card">
            <div class="stat-icon bg-soft-danger"><i class="fa-solid fa-arrow-trend-down"></i></div>
            <div class="stat-label">Despesas do mês</div>
            <div class="stat-value text-danger"><?= formatMoney($despesasMes) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
        <div class="stat-card">
            <div class="stat-icon bg-soft-info"><i class="fa-solid fa-scale-balanced"></i></div>
            <div class="stat-label">Saldo previsto</div>
            <div class="stat-value"><?= formatMoney($saldoPrevisto) ?></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3" data-aos="fade-up">
        <div class="stat-card">
            <div class="stat-icon bg-soft-warning"><i class="fa-solid fa-credit-card"></i></div>
            <div class="stat-label">Gasto no cartão (mês)</div>
            <div class="stat-value"><?= formatMoney($gastoCartaoMes) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <div class="stat-icon bg-soft-primary"><i class="fa-solid fa-piggy-bank"></i></div>
            <div class="stat-label">Restante para gastar</div>
            <div class="stat-value">
                <?= $valorRestante !== null ? formatMoney($valorRestante) : '—' ?>
            </div>
            <?php if ($valorRestante === null): ?>
                <div class="stat-trend text-muted"><a href="<?= url('settings') ?>" class="text-decoration-none">Definir orçamento mensal</a></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card">
            <div class="stat-icon bg-soft-success"><i class="fa-solid fa-chart-line"></i></div>
            <div class="stat-label">Total investido</div>
            <div class="stat-value"><?= formatMoney($totalInvestido) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
        <div class="stat-card">
            <div class="stat-icon <?= $economiaMes >= 0 ? 'bg-soft-success' : 'bg-soft-danger' ?>"><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="stat-label">Economia do mês</div>
            <div class="stat-value <?= $economiaMes >= 0 ? 'text-success' : 'text-danger' ?>"><?= formatMoney($economiaMes) ?></div>
        </div>
    </div>
</div>

<!-- Meta financeira -->
<?php if ($metaAtiva): ?>
<div class="card-surface p-4 mb-4" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="d-flex align-items-center gap-2">
            <span class="stat-icon bg-soft-primary" style="width:36px;height:36px;"><i class="fa-solid <?= e($metaAtiva['icon']) ?>"></i></span>
            <div>
                <div class="fw-semibold"><?= e($metaAtiva['name']) ?></div>
                <div class="small text-muted"><?= formatMoney($metaAtiva['current_amount']) ?> de <?= formatMoney($metaAtiva['target_amount']) ?></div>
            </div>
        </div>
        <div class="fw-bold"><?= $metaProgress ?>%</div>
    </div>
    <div class="progress"><div class="progress-bar" style="width: <?= $metaProgress ?>%"></div></div>
</div>
<?php endif; ?>

<!-- Gráficos -->
<div class="row g-3 mb-4">
    <div class="col-lg-4" data-aos="fade-up">
        <div class="card-surface p-4 h-100">
            <h6 class="fw-bold mb-3">Despesas por categoria</h6>
            <?php if (empty($categoriaDespesas)): ?>
                <div class="empty-state py-4"><i class="fa-solid fa-chart-pie"></i><p class="mb-0 small">Sem despesas este mês ainda.</p></div>
            <?php else: ?>
                <canvas id="chartCategorias" height="220"></canvas>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="50">
        <div class="card-surface p-4 h-100">
            <h6 class="fw-bold mb-3">Receitas x Despesas (últimos 12 meses)</h6>
            <canvas id="chartReceitasDespesas" height="180"></canvas>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6" data-aos="fade-up">
        <div class="card-surface p-4 h-100">
            <h6 class="fw-bold mb-3">Evolução do saldo mensal</h6>
            <canvas id="chartEvolucao" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="50">
        <div class="card-surface p-4 h-100">
            <h6 class="fw-bold mb-3">Comparativo anual (<?= $anoAtual ?> x <?= $anoAtual - 1 ?>)</h6>
            <canvas id="chartComparativo" height="220"></canvas>
        </div>
    </div>
</div>

<!-- Últimas transações -->
<div class="card-surface p-4" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Últimos lançamentos</h6>
        <a href="<?= url('transactions') ?>" class="small text-decoration-none">Ver todos</a>
    </div>

    <?php if (empty($ultimasTransacoes)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-receipt"></i>
            <h5>Nenhum lançamento ainda</h5>
            <p class="small">Comece cadastrando sua primeira receita ou despesa.</p>
            <a href="<?= url('transactions/create') ?>" class="btn btn-primary btn-sm">Novo lançamento</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Descrição</th><th>Categoria</th><th>Data</th><th class="text-end">Valor</th></tr></thead>
                <tbody>
                <?php foreach ($ultimasTransacoes as $t): ?>
                    <tr>
                        <td><?= e($t['description']) ?></td>
                        <td>
                            <?php if ($t['category_name']): ?>
                                <span class="color-dot" style="background:<?= e($t['category_color']) ?>"></span>
                                <?= e($t['category_name']) ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= formatDate($t['date']) ?></td>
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

<?php ob_start(); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($categoriaDespesas)): ?>
    FinanceCharts.pieCategorias(
        'chartCategorias',
        <?= json_encode(array_column($categoriaDespesas, 'name')) ?>,
        <?= json_encode(array_map('floatval', array_column($categoriaDespesas, 'total'))) ?>,
        <?= json_encode(array_column($categoriaDespesas, 'color')) ?>
    );
    <?php endif; ?>

    FinanceCharts.barReceitasDespesas(
        'chartReceitasDespesas',
        <?= json_encode(array_column($ultimos12, 'label')) ?>,
        <?= json_encode(array_map('floatval', array_column($ultimos12, 'receita'))) ?>,
        <?= json_encode(array_map('floatval', array_column($ultimos12, 'despesa'))) ?>
    );

    FinanceCharts.linhaEvolucao(
        'chartEvolucao',
        <?= json_encode(array_column($ultimos12, 'label')) ?>,
        <?= json_encode(array_map('floatval', array_column($ultimos12, 'saldo'))) ?>
    );

    FinanceCharts.comparativoAnual(
        'chartComparativo',
        <?= json_encode(array_map('monthName', range(1, 12))) ?>,
        <?= json_encode(array_map('floatval', $comparativoAtual)) ?>,
        <?= json_encode(array_map('floatval', $comparativoAnterior)) ?>
    );
});
</script>
<?php $pageScripts = ob_get_clean(); ?>
