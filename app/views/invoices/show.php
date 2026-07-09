<?php $pendente = $invoice['total_amount'] - $invoice['paid_amount']; ?>
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Fatura <?= monthName((int) $invoice['month']) ?>/<?= $invoice['year'] ?></h1>
        <p class="page-subtitle"><?= e($card['name']) ?> · Vencimento em <?= formatDate($invoice['due_date']) ?></p>
    </div>
    <a href="<?= url('invoices') ?>" class="btn btn-light"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="stat-label">Valor total</div><div class="stat-value"><?= formatMoney($invoice['total_amount']) ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="stat-label">Pago</div><div class="stat-value text-success"><?= formatMoney($invoice['paid_amount']) ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="stat-label">Pendente</div><div class="stat-value text-danger"><?= formatMoney($pendente) ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Status</div>
            <?php $statusMap = ['aberta' => ['Aberta', 'bg-soft-info'], 'paga' => ['Paga', 'bg-soft-success'], 'atrasada' => ['Atrasada', 'bg-soft-danger']]; ?>
            <div class="stat-value"><span class="badge-status <?= $statusMap[$invoice['status']][1] ?>"><?= $statusMap[$invoice['status']][0] ?></span></div>
        </div>
    </div>
</div>

<div class="card-surface p-4" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Itens da fatura</h6>
        <?php if ($invoice['status'] !== 'paga'): ?>
        <form method="POST" action="<?= url('invoices/markPaid/' . $invoice['id']) ?>" onsubmit="return confirmDelete(this, 'Confirmar pagamento total desta fatura?')">
            <?= csrf_field() ?>
            <button class="btn btn-primary btn-sm" type="submit"><i class="fa-solid fa-check me-1"></i>Marcar como paga</button>
        </form>
        <?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state py-4"><i class="fa-solid fa-receipt"></i><p class="mb-0 small">Nenhum item nesta fatura.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Descrição</th><th>Categoria</th><th>Parcela</th><th class="text-end">Valor</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['description']) ?></td>
                        <td>
                            <?php if ($item['category_name']): ?>
                                <span class="color-dot" style="background:<?= e($item['category_color']) ?>"></span> <?= e($item['category_name']) ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= $item['installment_number'] ?>/<?= $item['installments_total'] ?></td>
                        <td class="text-end fw-semibold"><?= formatMoney($item['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
