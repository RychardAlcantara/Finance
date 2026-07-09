<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Despesas Fixas</h1>
        <p class="page-subtitle">Aluguel, condomínio, internet, financiamento e outras contas que se repetem todo mês.</p>
    </div>
    <button class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#recurringModal" onclick="resetRecurringModal()">
        <i class="fa-solid fa-plus"></i> Nova despesa fixa
    </button>
</div>

<?php if (empty($recurring)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-rotate"></i>
        <h5>Nenhuma despesa fixa cadastrada</h5>
        <p class="small">Cadastre contas recorrentes como aluguel, condomínio ou internet para que sejam lançadas automaticamente todo mês.</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#recurringModal" onclick="resetRecurringModal()">Nova despesa fixa</button>
    </div>
<?php else: ?>
<div class="card-surface p-3" data-aos="fade-up">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
            <tr><th>Descrição</th><th>Categoria</th><th>Dia</th><th>Período</th><th class="text-end">Valor</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($recurring as $r): ?>
                <tr class="<?= !$r['is_active'] ? 'opacity-50' : '' ?>">
                    <td><?= e($r['description']) ?></td>
                    <td>
                        <?php if ($r['category_name']): ?>
                            <span class="color-dot" style="background:<?= e($r['category_color']) ?>"></span> <?= e($r['category_name']) ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td>Dia <?= (int) $r['day_of_month'] ?></td>
                    <td class="small">
                        <?= formatDate($r['start_date']) ?> — <?= $r['end_date'] ? formatDate($r['end_date']) : 'sem término' ?>
                    </td>
                    <td class="text-end fw-semibold <?= $r['type'] === 'receita' ? 'text-success' : 'text-danger' ?>">
                        <?= $r['type'] === 'receita' ? '+' : '-' ?> <?= formatMoney($r['amount']) ?>
                    </td>
                    <td>
                        <?php if ($r['is_active']): ?>
                            <span class="badge-status bg-soft-success">Ativa</span>
                        <?php else: ?>
                            <span class="badge-status bg-soft-warning">Pausada</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <button class="btn-icon" style="width:32px;height:32px;" onclick='editRecurring(<?= json_encode($r) ?>)' title="Editar"><i class="fa-solid fa-pen"></i></button>
                        <form method="POST" action="<?= url('recurring/toggle/' . $r['id']) ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn-icon" style="width:32px;height:32px;" type="submit" title="<?= $r['is_active'] ? 'Pausar' : 'Reativar' ?>">
                                <i class="fa-solid <?= $r['is_active'] ? 'fa-pause' : 'fa-play' ?>"></i>
                            </button>
                        </form>
                        <form method="POST" action="<?= url('recurring/delete/' . $r['id']) ?>" class="d-inline" onsubmit="return confirmDelete(this, 'A recorrência será removida (os lançamentos já gerados continuam no histórico).')">
                            <?= csrf_field() ?>
                            <button class="btn-icon" style="width:32px;height:32px;" type="submit" title="Excluir"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Modal Criar/Editar -->
<div class="modal fade" id="recurringModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" id="recurringForm" action="<?= url('recurring/store') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="recurringModalTitle">Nova despesa fixa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="type" id="recTypeDespesa" value="despesa" checked>
                        <label class="btn btn-outline-danger" for="recTypeDespesa"><i class="fa-solid fa-arrow-trend-down me-1"></i> Despesa</label>

                        <input type="radio" class="btn-check" name="type" id="recTypeReceita" value="receita">
                        <label class="btn btn-outline-success" for="recTypeReceita"><i class="fa-solid fa-arrow-trend-up me-1"></i> Receita</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <input type="text" name="description" id="recDescription" class="form-control" placeholder="Ex: Aluguel, Condomínio, Internet" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Valor</label>
                            <input type="text" name="amount" id="recAmount" class="form-control money-mask" placeholder="0,00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Dia do vencimento</label>
                            <input type="number" name="day_of_month" id="recDay" class="form-control" min="1" max="31" value="10" required>
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Categoria</label>
                            <select name="category_id" id="recCategory" class="form-select">
                                <option value="">Selecione...</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>" data-type="<?= e($c['type']) ?>"><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Conta</label>
                            <select name="account_id" id="recAccount" class="form-select">
                                <option value="">Não vincular</option>
                                <?php foreach ($accounts as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= e($a['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-0" id="recPaymentWrap">
                        <div class="col-12">
                            <label class="form-label">Forma de pagamento</label>
                            <select name="payment_method" id="recPaymentMethod" class="form-select">
                                <option value="debito_automatico">Débito automático</option>
                                <option value="boleto">Boleto</option>
                                <option value="pix">Pix</option>
                                <option value="transferencia">Transferência</option>
                                <option value="dinheiro">Dinheiro</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Início</label>
                            <input type="date" name="start_date" id="recStart" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Término (opcional)</label>
                            <input type="date" name="end_date" id="recEnd" class="form-control">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Observações</label>
                        <textarea name="notes" id="recNotes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
function filterRecurringCategories() {
    const checked = document.querySelector('input[name=type]:checked');
    const type = checked ? checked.value : 'despesa';
    document.getElementById('recPaymentWrap').style.display = type === 'despesa' ? '' : 'none';
    document.querySelectorAll('#recCategory option[data-type]').forEach((opt) => {
        opt.hidden = opt.dataset.type !== type;
    });
}

function resetRecurringModal() {
    document.getElementById('recurringForm').action = '<?= url('recurring/store') ?>';
    document.getElementById('recurringModalTitle').innerText = 'Nova despesa fixa';
    document.getElementById('recTypeDespesa').checked = true;
    document.getElementById('recDescription').value = '';
    document.getElementById('recAmount').value = '';
    document.getElementById('recDay').value = 10;
    document.getElementById('recCategory').value = '';
    document.getElementById('recAccount').value = '';
    document.getElementById('recPaymentMethod').value = 'debito_automatico';
    document.getElementById('recStart').value = '<?= date('Y-m-d') ?>';
    document.getElementById('recEnd').value = '';
    document.getElementById('recNotes').value = '';
    filterRecurringCategories();
}

function editRecurring(r) {
    document.getElementById('recurringForm').action = '<?= url('recurring/update') ?>/' + r.id;
    document.getElementById('recurringModalTitle').innerText = 'Editar despesa fixa';
    document.getElementById('recTypeDespesa').checked = r.type === 'despesa';
    document.getElementById('recTypeReceita').checked = r.type === 'receita';
    document.getElementById('recDescription').value = r.description;
    document.getElementById('recAmount').value = parseFloat(r.amount).toFixed(2).replace('.', ',');
    document.getElementById('recDay').value = r.day_of_month;
    document.getElementById('recCategory').value = r.category_id || '';
    document.getElementById('recAccount').value = r.account_id || '';
    document.getElementById('recPaymentMethod').value = r.payment_method || 'debito_automatico';
    document.getElementById('recStart').value = r.start_date;
    document.getElementById('recEnd').value = r.end_date || '';
    document.getElementById('recNotes').value = r.notes || '';
    filterRecurringCategories();
    new bootstrap.Modal(document.getElementById('recurringModal')).show();
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[name=type]').forEach((r) => r.addEventListener('change', filterRecurringCategories));
    filterRecurringCategories();
});
</script>
<?php $pageScripts = ob_get_clean(); ?>
