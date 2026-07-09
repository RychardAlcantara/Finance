<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Receitas &amp; Despesas</h1>
        <p class="page-subtitle">Gerencie todos os seus lançamentos financeiros.</p>
    </div>
    <a href="<?= url('transactions/create') ?>" class="btn btn-primary d-inline-flex align-items-center gap-2">
        <i class="fa-solid fa-plus"></i> Novo lançamento
    </a>
</div>

<!-- Filtros -->
<form method="GET" action="<?= url('transactions') ?>" class="card-surface p-3 mb-4">
    <div class="row g-2 align-items-end">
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
            <label class="form-label mb-1">De</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label mb-1">Até</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($filters['date_to'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-2">
            <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Pesquisar..." value="<?= e($filters['q'] ?? '') ?>">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </div>
    </div>
</form>

<?php if (empty($transactions)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-receipt"></i>
        <h5>Nenhum lançamento encontrado</h5>
        <p class="small">Ajuste os filtros ou cadastre um novo lançamento.</p>
        <a href="<?= url('transactions/create') ?>" class="btn btn-primary btn-sm">Novo lançamento</a>
    </div>
<?php else: ?>
<div class="card-surface p-3" data-aos="fade-up">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
            <tr>
                <th>Descrição</th><th>Categoria</th><th>Conta</th><th>Data</th><th>Status</th><th class="text-end">Valor</th><th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td>
                        <?= e($t['description']) ?>
                        <?php if ($t['installments_total'] > 1): ?>
                            <span class="badge-status bg-soft-info"><?= $t['installment_number'] ?>/<?= $t['installments_total'] ?></span>
                        <?php endif; ?>
                        <?php if ($t['receipt_path']): ?>
                            <a href="<?= asset('uploads/receipts/' . e($t['receipt_path'])) ?>" target="_blank" class="ms-1" title="Ver comprovante"><i class="fa-solid fa-paperclip text-muted"></i></a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($t['category_name']): ?>
                            <span class="color-dot" style="background:<?= e($t['category_color']) ?>"></span> <?= e($t['category_name']) ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= e($t['account_name'] ?? '—') ?></td>
                    <td><?= formatDate($t['date']) ?></td>
                    <td>
                        <?php if ($t['is_paid']): ?>
                            <span class="badge-status bg-soft-success"><?= $t['type'] === 'receita' ? 'Recebido' : 'Pago' ?></span>
                        <?php else: ?>
                            <form method="POST" action="<?= url('transactions/markPaid/' . $t['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="badge-status bg-soft-warning border-0" type="submit">Marcar como pago</button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="text-end fw-semibold <?= $t['type'] === 'receita' ? 'text-success' : 'text-danger' ?>">
                        <?= $t['type'] === 'receita' ? '+' : '-' ?> <?= formatMoney($t['amount']) ?>
                    </td>
                    <td class="text-end">
                        <a href="<?= url('transactions/edit/' . $t['id']) ?>" class="btn-icon" style="width:32px;height:32px;"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="<?= url('transactions/delete/' . $t['id']) ?>" class="d-inline" onsubmit="return confirmDelete(this)">
                            <?= csrf_field() ?>
                            <button class="btn-icon" style="width:32px;height:32px;" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
