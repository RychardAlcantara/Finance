<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Faturas</h1>
        <p class="page-subtitle">Acompanhe as faturas dos seus cartões de crédito.</p>
    </div>
</div>

<form method="GET" action="<?= url('invoices') ?>" class="card-surface p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
            <label class="form-label mb-1">Cartão</label>
            <select name="card_id" class="form-select form-select-sm">
                <option value="">Todos</option>
                <?php foreach ($cards as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (string)($filters['card_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="aberta" <?= ($filters['status'] ?? '') === 'aberta' ? 'selected' : '' ?>>Aberta</option>
                <option value="paga" <?= ($filters['status'] ?? '') === 'paga' ? 'selected' : '' ?>>Paga</option>
                <option value="atrasada" <?= ($filters['status'] ?? '') === 'atrasada' ? 'selected' : '' ?>>Atrasada</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <button class="btn btn-primary btn-sm w-100" type="submit">Filtrar</button>
        </div>
    </div>
</form>

<?php if (empty($invoices)): ?>
    <div class="empty-state"><i class="fa-solid fa-file-invoice-dollar"></i><h5>Nenhuma fatura encontrada</h5><p class="small">As faturas são geradas automaticamente ao registrar compras no cartão.</p></div>
<?php else: ?>
<div class="card-surface p-3" data-aos="fade-up">
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th>Mês/Ano</th><th>Cartão</th><th class="text-end">Valor</th><th class="text-end">Pago</th><th class="text-end">Pendente</th><th>Vencimento</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($invoices as $inv): $pendente = $inv['total_amount'] - $inv['paid_amount']; ?>
                <tr>
                    <td><?= monthName((int)$inv['month']) ?>/<?= $inv['year'] ?></td>
                    <td><span class="color-dot" style="background:<?= e($inv['card_color']) ?>"></span> <?= e($inv['card_name']) ?></td>
                    <td class="text-end"><?= formatMoney($inv['total_amount']) ?></td>
                    <td class="text-end"><?= formatMoney($inv['paid_amount']) ?></td>
                    <td class="text-end fw-semibold"><?= formatMoney($pendente) ?></td>
                    <td><?= formatDate($inv['due_date']) ?></td>
                    <td>
                        <?php $statusMap = ['aberta' => ['Aberta', 'bg-soft-info'], 'paga' => ['Paga', 'bg-soft-success'], 'atrasada' => ['Atrasada', 'bg-soft-danger']]; ?>
                        <span class="badge-status <?= $statusMap[$inv['status']][1] ?>"><?= $statusMap[$inv['status']][0] ?></span>
                    </td>
                    <td class="text-end">
                        <a href="<?= url('invoices/show/' . $inv['id']) ?>" class="btn-icon" style="width:32px;height:32px;" title="Ver detalhes"><i class="fa-solid fa-eye"></i></a>
                        <?php if ($inv['status'] !== 'paga'): ?>
                        <form method="POST" action="<?= url('invoices/markPaid/' . $inv['id']) ?>" class="d-inline" onsubmit="return confirmDelete(this, 'Confirmar pagamento total desta fatura?')">
                            <?= csrf_field() ?>
                            <button class="btn-icon" style="width:32px;height:32px;" type="submit" title="Marcar como paga"><i class="fa-solid fa-check"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
