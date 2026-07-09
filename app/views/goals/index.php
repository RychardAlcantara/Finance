<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Metas financeiras</h1>
        <p class="page-subtitle">Defina objetivos e acompanhe seu progresso.</p>
    </div>
    <button class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#goalModal" onclick="resetGoalModal()">
        <i class="fa-solid fa-plus"></i> Nova meta
    </button>
</div>

<?php if (empty($goals)): ?>
    <div class="empty-state"><i class="fa-solid fa-bullseye"></i><h5>Nenhuma meta cadastrada</h5><p class="small">Crie metas como "Viagem", "Reserva de emergência" ou "Comprar um carro".</p></div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($goals as $goal): ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="card-surface p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon" style="background:<?= e($goal['color']) ?>22;color:<?= e($goal['color']) ?>;"><i class="fa-solid <?= e($goal['icon']) ?>"></i></span>
                    <div>
                        <div class="fw-semibold"><?= e($goal['name']) ?></div>
                        <?php if ($goal['target_date']): ?><div class="small text-muted">Até <?= formatDate($goal['target_date']) ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="dropdown">
                    <button class="btn-icon" style="width:32px;height:32px;" data-bs-toggle="dropdown"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick='editGoal(<?= json_encode($goal) ?>); return false;'><i class="fa-solid fa-pen me-2"></i>Editar</a></li>
                        <li>
                            <form method="POST" action="<?= url('goals/delete/' . $goal['id']) ?>" onsubmit="return confirmDelete(this)">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-trash me-2"></i>Excluir</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <?php if ($goal['status'] === 'concluida'): ?>
                <span class="badge-status bg-soft-success mb-2 align-self-start"><i class="fa-solid fa-circle-check me-1"></i>Concluída</span>
            <?php endif; ?>

            <div class="d-flex justify-content-between small text-muted mb-1">
                <span><?= formatMoney($goal['current_amount']) ?></span>
                <span><?= formatMoney($goal['target_amount']) ?></span>
            </div>
            <div class="progress mb-2"><div class="progress-bar" style="width: <?= $goal['progress'] ?>%"></div></div>
            <div class="text-end small fw-bold mb-3"><?= $goal['progress'] ?>%</div>

            <?php if ($goal['status'] !== 'concluida'): ?>
            <button class="btn btn-light mt-auto" data-bs-toggle="modal" data-bs-target="#depositModal" onclick="setDepositGoal(<?= $goal['id'] ?>, '<?= e(addslashes($goal['name'])) ?>')">
                <i class="fa-solid fa-plus me-1"></i> Registrar aporte
            </button>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Modal Meta -->
<div class="modal fade" id="goalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" id="goalForm" action="<?= url('goals/store') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="goalModalTitle">Nova meta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome da meta</label>
                        <input type="text" name="name" id="goalName" class="form-control" placeholder="Ex: Viagem para a praia" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Valor alvo</label>
                            <input type="text" name="target_amount" id="goalTarget" class="form-control money-mask" placeholder="0,00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Valor já guardado</label>
                            <input type="text" name="current_amount" id="goalCurrent" class="form-control money-mask" placeholder="0,00">
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-6">
                            <label class="form-label">Ícone (Font Awesome)</label>
                            <input type="text" name="icon" id="goalIcon" class="form-control" placeholder="fa-bullseye">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Cor</label>
                            <input type="color" name="color" id="goalColor" class="form-control form-control-color w-100" value="#635BFF">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Data alvo (opcional)</label>
                        <input type="date" name="target_date" id="goalDate" class="form-control">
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

<!-- Modal Aporte -->
<div class="modal fade" id="depositModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);">
            <form method="POST" id="depositForm" action="<?= url('goals/deposit') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Registrar aporte em <span id="depositGoalName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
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
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
function resetGoalModal() {
    document.getElementById('goalForm').action = '<?= url('goals/store') ?>';
    document.getElementById('goalModalTitle').innerText = 'Nova meta';
    document.getElementById('goalName').value = '';
    document.getElementById('goalTarget').value = '';
    document.getElementById('goalCurrent').value = '';
    document.getElementById('goalIcon').value = '';
    document.getElementById('goalColor').value = '#635BFF';
    document.getElementById('goalDate').value = '';
}

function editGoal(goal) {
    document.getElementById('goalForm').action = '<?= url('goals/update') ?>/' + goal.id;
    document.getElementById('goalModalTitle').innerText = 'Editar meta';
    document.getElementById('goalName').value = goal.name;
    document.getElementById('goalTarget').value = parseFloat(goal.target_amount).toFixed(2).replace('.', ',');
    document.getElementById('goalCurrent').value = parseFloat(goal.current_amount).toFixed(2).replace('.', ',');
    document.getElementById('goalIcon').value = goal.icon;
    document.getElementById('goalColor').value = goal.color;
    document.getElementById('goalDate').value = goal.target_date || '';
    new bootstrap.Modal(document.getElementById('goalModal')).show();
}

function setDepositGoal(id, name) {
    document.getElementById('depositForm').action = '<?= url('goals/deposit') ?>/' + id;
    document.getElementById('depositGoalName').innerText = name;
}
</script>
<?php $pageScripts = ob_get_clean(); ?>
