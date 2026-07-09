<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Cartões de crédito</h1>
        <p class="page-subtitle">Gerencie seus cartões, compras e limites.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!empty($cards)): ?>
        <button class="btn btn-light d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#purchaseModal">
            <i class="fa-solid fa-cart-shopping"></i> Nova compra
        </button>
        <?php endif; ?>
        <button class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#cardModal" onclick="resetCardModal()">
            <i class="fa-solid fa-plus"></i> Novo cartão
        </button>
    </div>
</div>

<?php if (empty($cards)): ?>
    <div class="empty-state"><i class="fa-solid fa-credit-card"></i><h5>Nenhum cartão cadastrado</h5><p class="small">Cadastre seu primeiro cartão de crédito para começar a controlar suas compras.</p></div>
<?php else: ?>
<div class="row g-3 mb-4">
    <?php $brandIcons = ['visa' => 'fa-brands fa-cc-visa', 'mastercard' => 'fa-brands fa-cc-mastercard', 'amex' => 'fa-brands fa-cc-amex', 'elo' => 'fa-solid fa-credit-card', 'outro' => 'fa-solid fa-credit-card']; ?>
    <?php foreach ($cards as $card): ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="card-visual" style="background: linear-gradient(135deg, <?= e($card['color']) ?>, <?= e($card['color']) ?>99);">
            <div class="d-flex justify-content-between align-items-start card-visual-top">
                <div>
                    <div class="small opacity-75"><?= e($card['bank'] ?: 'Cartão') ?></div>
                    <div class="fw-bold fs-5"><?= e($card['name']) ?></div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="<?= e($brandIcons[$card['brand']] ?? 'fa-solid fa-credit-card') ?> fs-3"></i>
                    <div class="dropdown">
                        <button class="btn btn-sm text-white" data-bs-toggle="dropdown"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" onclick='editCard(<?= json_encode($card) ?>); return false;'><i class="fa-solid fa-pen me-2"></i>Editar</a></li>
                            <li>
                                <form method="POST" action="<?= url('cards/delete/' . $card['id']) ?>" onsubmit="return confirmDelete(this, 'O cartão e seu histórico serão removidos.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-trash me-2"></i>Excluir</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div>
                <div class="d-flex justify-content-between small opacity-75 mb-1">
                    <span>Usado: <?= formatMoney($card['used_limit']) ?></span>
                    <span>Limite: <?= formatMoney($card['credit_limit']) ?></span>
                </div>
                <div class="progress" style="background:rgba(255,255,255,.25);">
                    <div class="progress-bar bg-white" style="width:<?= $card['used_percent'] ?>%"></div>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                    <span>Disponível: <strong><?= formatMoney($card['available_limit']) ?></strong></span>
                    <span>Vence dia <?= $card['due_day'] ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Compras recentes -->
<div class="card-surface p-4" data-aos="fade-up">
    <h6 class="fw-bold mb-3">Compras recentes</h6>
    <?php if (empty($purchases)): ?>
        <div class="empty-state py-4"><i class="fa-solid fa-cart-shopping"></i><p class="mb-0 small">Nenhuma compra registrada ainda.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Descrição</th><th>Cartão</th><th>Categoria</th><th>Data</th><th>Parcelas</th><th class="text-end">Valor</th><th></th></tr></thead>
                <tbody>
                <?php foreach (array_slice($purchases, 0, 15) as $p): ?>
                    <tr>
                        <td><?= e($p['description']) ?></td>
                        <td><span class="color-dot" style="background:<?= e($p['card_color']) ?>"></span> <?= e($p['card_name']) ?></td>
                        <td><?= e($p['category_name'] ?? '—') ?></td>
                        <td><?= formatDate($p['purchase_date']) ?></td>
                        <td><?= $p['installments_total'] ?>x</td>
                        <td class="text-end fw-semibold"><?= formatMoney($p['amount']) ?></td>
                        <td class="text-end">
                            <form method="POST" action="<?= url('cards/deletePurchase/' . $p['id']) ?>" onsubmit="return confirmDelete(this, 'Todas as parcelas desta compra serão removidas.')">
                                <?= csrf_field() ?>
                                <button class="btn-icon" style="width:32px;height:32px;" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Cartão -->
<div class="modal fade" id="cardModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" id="cardForm" action="<?= url('cards/store') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="cardModalTitle">Novo cartão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome do cartão</label>
                        <input type="text" name="name" id="cardName" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Banco</label>
                            <input type="text" name="bank" id="cardBank" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Bandeira</label>
                            <select name="brand" id="cardBrand" class="form-select">
                                <option value="visa">Visa</option>
                                <option value="mastercard">Mastercard</option>
                                <option value="amex">American Express</option>
                                <option value="elo">Elo</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Limite</label>
                            <input type="text" name="credit_limit" id="cardLimit" class="form-control money-mask" placeholder="0,00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Cor</label>
                            <input type="color" name="color" id="cardColor" class="form-control form-control-color w-100" value="#111827">
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Melhor dia de compra / fechamento</label>
                            <input type="number" name="closing_day" id="cardClosing" class="form-control" min="1" max="31" value="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Dia do vencimento</label>
                            <input type="number" name="due_day" id="cardDue" class="form-control" min="1" max="31" value="10" required>
                        </div>
                    </div>
                    <div class="mt-3" id="cardStatusWrap" style="display:none;">
                        <label class="form-label">Status</label>
                        <select name="status" id="cardStatus" class="form-select">
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                        </select>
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

<!-- Modal Compra -->
<?php if (!empty($cards)): ?>
<div class="modal fade" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" action="<?= url('cards/purchase') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Nova compra no cartão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Cartão</label>
                        <select name="card_id" class="form-select" required>
                            <?php foreach ($cards as $card): ?>
                                <option value="<?= $card['id'] ?>"><?= e($card['name']) ?> — disponível <?= formatMoney($card['available_limit']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <input type="text" name="description" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Valor total</label>
                            <input type="text" name="amount" class="form-control money-mask" placeholder="0,00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Data da compra</label>
                            <input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Categoria</label>
                            <select name="category_id" class="form-select">
                                <option value="">Selecione...</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Parcelas</label>
                            <select name="installments_total" class="form-select">
                                <?php for ($i = 1; $i <= 24; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?>x</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Observações</label>
                        <input type="text" name="notes" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar compra</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php ob_start(); ?>
<script>
function resetCardModal() {
    document.getElementById('cardForm').action = '<?= url('cards/store') ?>';
    document.getElementById('cardModalTitle').innerText = 'Novo cartão';
    document.getElementById('cardName').value = '';
    document.getElementById('cardBank').value = '';
    document.getElementById('cardBrand').value = 'visa';
    document.getElementById('cardLimit').value = '';
    document.getElementById('cardColor').value = '#111827';
    document.getElementById('cardClosing').value = 1;
    document.getElementById('cardDue').value = 10;
    document.getElementById('cardStatusWrap').style.display = 'none';
}

function editCard(card) {
    document.getElementById('cardForm').action = '<?= url('cards/update') ?>/' + card.id;
    document.getElementById('cardModalTitle').innerText = 'Editar cartão';
    document.getElementById('cardName').value = card.name;
    document.getElementById('cardBank').value = card.bank || '';
    document.getElementById('cardBrand').value = card.brand;
    document.getElementById('cardLimit').value = parseFloat(card.credit_limit).toFixed(2).replace('.', ',');
    document.getElementById('cardColor').value = card.color;
    document.getElementById('cardClosing').value = card.closing_day;
    document.getElementById('cardDue').value = card.due_day;
    document.getElementById('cardStatusWrap').style.display = '';
    document.getElementById('cardStatus').value = card.status;
    new bootstrap.Modal(document.getElementById('cardModal')).show();
}
</script>
<?php $pageScripts = ob_get_clean(); ?>
