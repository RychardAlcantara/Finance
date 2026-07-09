<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Pesquisar</h1>
        <p class="page-subtitle">Encontre lançamentos e compras por descrição, categoria, conta ou observações.</p>
    </div>
</div>

<form method="GET" action="<?= url('search') ?>" class="card-surface p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label mb-1">Buscar</label>
            <input type="text" name="q" class="form-control" placeholder="Descrição, categoria, conta, observações..." value="<?= e($q) ?>" autofocus>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Tipo</label>
            <select name="type" class="form-select">
                <option value="">Todos</option>
                <option value="receita" <?= ($filters['type'] ?? '') === 'receita' ? 'selected' : '' ?>>Receita</option>
                <option value="despesa" <?= ($filters['type'] ?? '') === 'despesa' ? 'selected' : '' ?>>Despesa</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Categoria</label>
            <select name="category_id" class="form-select">
                <option value="">Todas</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (string)($filters['category_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Conta</label>
            <select name="account_id" class="form-select">
                <option value="">Todas</option>
                <?php foreach ($accounts as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= (string)($filters['account_id'] ?? '') === (string)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i>Buscar</button>
        </div>
    </div>
</form>

<?php if ($q === '' && empty($filters)): ?>
    <div class="empty-state"><i class="fa-solid fa-magnifying-glass"></i><h5>Digite algo para pesquisar</h5><p class="small">Busque por descrição, categoria, conta ou observações.</p></div>
<?php else: ?>

<div class="card-surface p-4 mb-4" data-aos="fade-up">
    <h6 class="fw-bold mb-3">Lançamentos (<?= count($transactions) ?>)</h6>
    <?php if (empty($transactions)): ?>
        <div class="empty-state py-4"><i class="fa-solid fa-receipt"></i><p class="mb-0 small">Nenhum lançamento encontrado.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Descrição</th><th>Categoria</th><th>Conta</th><th>Data</th><th class="text-end">Valor</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= e($t['description']) ?></td>
                        <td><?= e($t['category_name'] ?? '—') ?></td>
                        <td><?= e($t['account_name'] ?? '—') ?></td>
                        <td><?= formatDate($t['date']) ?></td>
                        <td class="text-end fw-semibold <?= $t['type'] === 'receita' ? 'text-success' : 'text-danger' ?>"><?= formatMoney($t['amount']) ?></td>
                        <td class="text-end"><a href="<?= url('transactions/edit/' . $t['id']) ?>" class="btn-icon" style="width:32px;height:32px;"><i class="fa-solid fa-pen"></i></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card-surface p-4" data-aos="fade-up">
    <h6 class="fw-bold mb-3">Compras no cartão (<?= count($purchases) ?>)</h6>
    <?php if (empty($purchases)): ?>
        <div class="empty-state py-4"><i class="fa-solid fa-credit-card"></i><p class="mb-0 small">Nenhuma compra encontrada.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Descrição</th><th>Cartão</th><th>Categoria</th><th>Data</th><th class="text-end">Valor</th></tr></thead>
                <tbody>
                <?php foreach ($purchases as $p): ?>
                    <tr>
                        <td><?= e($p['description']) ?></td>
                        <td><span class="color-dot" style="background:<?= e($p['card_color']) ?>"></span> <?= e($p['card_name']) ?></td>
                        <td><?= e($p['category_name'] ?? '—') ?></td>
                        <td><?= formatDate($p['purchase_date']) ?></td>
                        <td class="text-end fw-semibold"><?= formatMoney($p['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php endif; ?>
