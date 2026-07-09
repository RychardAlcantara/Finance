<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Contas bancárias</h1>
        <p class="page-subtitle">Saldo total: <strong><?= formatMoney($total) ?></strong></p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-light d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#transferModal">
            <i class="fa-solid fa-right-left"></i> Transferir
        </button>
        <button class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#accountModal" onclick="resetAccountModal()">
            <i class="fa-solid fa-plus"></i> Nova conta
        </button>
    </div>
</div>

<?php if (empty($accounts)): ?>
    <div class="empty-state"><i class="fa-solid fa-building-columns"></i><h5>Nenhuma conta cadastrada</h5><p class="small">Cadastre sua primeira conta bancária para começar.</p></div>
<?php else: ?>
<div class="row g-3 mb-4">
    <?php foreach ($accounts as $acc):
        $typeLabels = ['corrente' => 'Conta Corrente', 'poupanca' => 'Poupança', 'carteira' => 'Carteira', 'investimento' => 'Investimento'];
    ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="card-visual" style="background: linear-gradient(135deg, <?= e($acc['color']) ?>, <?= e($acc['color']) ?>cc);">
            <div class="d-flex justify-content-between align-items-start card-visual-top">
                <div>
                    <div class="small opacity-75"><?= e($typeLabels[$acc['type']] ?? $acc['type']) ?></div>
                    <div class="fw-bold fs-5"><?= e($acc['name']) ?></div>
                    <?php if ($acc['bank']): ?><div class="small opacity-75"><?= e($acc['bank']) ?></div><?php endif; ?>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm text-white" data-bs-toggle="dropdown"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick='editAccount(<?= json_encode($acc) ?>); return false;'><i class="fa-solid fa-pen me-2"></i>Editar</a></li>
                        <li>
                            <form method="POST" action="<?= url('accounts/delete/' . $acc['id']) ?>" onsubmit="return confirmDelete(this, 'A conta será removida permanentemente.')">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-trash me-2"></i>Excluir</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="fs-4 fw-bold position-relative"><?= formatMoney($acc['balance']) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Histórico de transferências -->
<div class="card-surface p-4" data-aos="fade-up">
    <h6 class="fw-bold mb-3">Transferências recentes</h6>
    <?php if (empty($transfers)): ?>
        <div class="empty-state py-4"><i class="fa-solid fa-right-left"></i><p class="mb-0 small">Nenhuma transferência realizada ainda.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>De</th><th>Para</th><th>Data</th><th class="text-end">Valor</th></tr></thead>
                <tbody>
                <?php foreach ($transfers as $t): ?>
                    <tr>
                        <td><?= e($t['from_name']) ?></td>
                        <td><?= e($t['to_name']) ?></td>
                        <td><?= formatDate($t['date']) ?></td>
                        <td class="text-end fw-semibold"><?= formatMoney($t['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Conta -->
<div class="modal fade" id="accountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" id="accountForm" action="<?= url('accounts/store') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="accountModalTitle">Nova conta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome da conta</label>
                        <input type="text" name="name" id="accName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Banco</label>
                        <input type="text" name="bank" id="accBank" class="form-control">
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Tipo</label>
                            <select name="type" id="accType" class="form-select">
                                <option value="corrente">Conta Corrente</option>
                                <option value="poupanca">Poupança</option>
                                <option value="carteira">Carteira</option>
                                <option value="investimento">Investimento</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Saldo inicial</label>
                            <input type="text" name="balance" id="accBalance" class="form-control" value="0,00">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Cor</label>
                        <input type="color" name="color" id="accColor" class="form-control form-control-color w-100" value="#635BFF">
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

<!-- Modal Transferência -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" action="<?= url('accounts/transfer') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Transferir entre contas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Conta de origem</label>
                        <select name="from_account_id" class="form-select" required>
                            <?php foreach ($accounts as $acc): ?>
                                <option value="<?= $acc['id'] ?>"><?= e($acc['name']) ?> (<?= formatMoney($acc['balance']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Conta de destino</label>
                        <select name="to_account_id" class="form-select" required>
                            <?php foreach ($accounts as $acc): ?>
                                <option value="<?= $acc['id'] ?>"><?= e($acc['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Valor</label>
                            <input type="text" name="amount" class="form-control money-mask" placeholder="0,00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Data</label>
                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Observações</label>
                        <input type="text" name="notes" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Transferir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
function resetAccountModal() {
    document.getElementById('accountForm').action = '<?= url('accounts/store') ?>';
    document.getElementById('accountModalTitle').innerText = 'Nova conta';
    document.getElementById('accName').value = '';
    document.getElementById('accBank').value = '';
    document.getElementById('accType').value = 'corrente';
    document.getElementById('accBalance').value = '0,00';
    document.getElementById('accColor').value = '#635BFF';
}

function editAccount(acc) {
    document.getElementById('accountForm').action = '<?= url('accounts/update') ?>/' + acc.id;
    document.getElementById('accountModalTitle').innerText = 'Editar conta';
    document.getElementById('accName').value = acc.name;
    document.getElementById('accBank').value = acc.bank || '';
    document.getElementById('accType').value = acc.type;
    document.getElementById('accBalance').value = parseFloat(acc.balance).toFixed(2).replace('.', ',');
    document.getElementById('accColor').value = acc.color;
    new bootstrap.Modal(document.getElementById('accountModal')).show();
}
</script>
<?php $pageScripts = ob_get_clean(); ?>
