<?php
$isEdit = !empty($transaction);
$type = $transaction['type'] ?? ($_GET['type'] ?? 'despesa');
$action = $isEdit ? url('transactions/update/' . $transaction['id']) : url('transactions/store');
?>
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Editar lançamento' : 'Novo lançamento' ?></h1>
        <p class="page-subtitle">Preencha os dados abaixo.</p>
    </div>
    <a href="<?= url('transactions') ?>" class="btn btn-light"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card-surface p-4" style="max-width:720px;" data-aos="fade-up">
    <form method="POST" action="<?= $action ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="btn-group w-100 mb-4" role="group">
            <input type="radio" class="btn-check" name="type" id="typeDespesa" value="despesa" <?= $type === 'despesa' ? 'checked' : '' ?> <?= $isEdit ? 'disabled' : '' ?>>
            <label class="btn btn-outline-danger" for="typeDespesa"><i class="fa-solid fa-arrow-trend-down me-1"></i> Despesa</label>

            <input type="radio" class="btn-check" name="type" id="typeReceita" value="receita" <?= $type === 'receita' ? 'checked' : '' ?> <?= $isEdit ? 'disabled' : '' ?>>
            <label class="btn btn-outline-success" for="typeReceita"><i class="fa-solid fa-arrow-trend-up me-1"></i> Receita</label>
        </div>
        <?php if ($isEdit): ?><input type="hidden" name="type" value="<?= e($type) ?>"><?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <input type="text" name="description" class="form-control" value="<?= e($transaction['description'] ?? '') ?>" required autofocus>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Valor</label>
                <div class="input-group">
                    <span class="input-group-text">R$</span>
                    <input type="text" name="amount" class="form-control money-mask" value="<?= isset($transaction['amount']) ? number_format($transaction['amount'], 2, ',', '.') : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Data</label>
                <input type="date" name="date" class="form-control" value="<?= e($transaction['date'] ?? date('Y-m-d')) ?>" required>
            </div>
        </div>

        <div class="row g-3 mt-0">
            <div class="col-md-6">
                <label class="form-label">Categoria</label>
                <select name="category_id" id="categorySelect" class="form-select">
                    <option value="">Selecione...</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" data-type="<?= e($c['type']) ?>" <?= (string)($transaction['category_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Conta</label>
                <select name="account_id" class="form-select">
                    <option value="">Não vincular</option>
                    <?php foreach ($accounts as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= (string)($transaction['account_id'] ?? '') === (string)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row g-3 mt-0" id="despesaExtras">
            <div class="col-md-6">
                <label class="form-label">Forma de pagamento</label>
                <select name="payment_method" class="form-select">
                    <option value="dinheiro">Dinheiro</option>
                    <option value="debito">Cartão de Débito</option>
                    <option value="credito">Cartão de Crédito (avulso)</option>
                    <option value="pix">Pix</option>
                    <option value="boleto">Boleto</option>
                    <option value="transferencia">Transferência</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Parcelado em</label>
                <select name="installments_total" class="form-select" <?= $isEdit ? 'disabled' : '' ?>>
                    <?php for ($i = 1; $i <= 24; $i++): ?>
                        <option value="<?= $i ?>" <?= (int)($transaction['installments_total'] ?? 1) === $i ? 'selected' : '' ?>><?= $i ?>x</option>
                    <?php endfor; ?>
                </select>
                <div class="form-text">Gera lançamentos mensais automáticos (não é fatura de cartão).</div>
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label class="form-label">Anexar comprovante</label>
            <input type="file" name="receipt" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
            <?php if (!empty($transaction['receipt_path'])): ?>
                <div class="form-text">Comprovante atual: <a href="<?= asset('uploads/receipts/' . e($transaction['receipt_path'])) ?>" target="_blank">visualizar</a></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Observações</label>
            <textarea name="notes" class="form-control" rows="2"><?= e($transaction['notes'] ?? '') ?></textarea>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_paid" id="isPaid" class="form-check-input" value="1" <?= (!isset($transaction['is_paid']) || $transaction['is_paid']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="isPaid">Já foi pago/recebido</label>
        </div>

        <button type="submit" class="btn btn-primary px-4">Salvar lançamento</button>
    </form>
</div>

<?php ob_start(); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function currentType() {
        const checked = document.querySelector('input[name=type]:checked');
        return checked ? checked.value : 'despesa';
    }

    function filterCategories() {
        const type = currentType();
        document.getElementById('despesaExtras').style.display = type === 'despesa' ? '' : 'none';

        document.querySelectorAll('#categorySelect option[data-type]').forEach((opt) => {
            opt.hidden = opt.dataset.type !== type;
        });
    }

    document.querySelectorAll('input[name=type]').forEach((r) => r.addEventListener('change', filterCategories));
    filterCategories();
});
</script>
<?php $pageScripts = ob_get_clean(); ?>
