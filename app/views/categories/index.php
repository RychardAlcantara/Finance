<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Categorias</h1>
        <p class="page-subtitle">Organize suas receitas e despesas por categoria.</p>
    </div>
    <button class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="resetCategoryModal('despesa')">
        <i class="fa-solid fa-plus"></i> Nova categoria
    </button>
</div>

<ul class="nav nav-pills mb-3" id="categoryTabs">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-despesas" type="button">Despesas (<?= count($despesas) ?>)</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-receitas" type="button">Receitas (<?= count($receitas) ?>)</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-despesas">
        <?= renderCategoryGrid($despesas) ?>
    </div>
    <div class="tab-pane fade" id="tab-receitas">
        <?= renderCategoryGrid($receitas) ?>
    </div>
</div>

<!-- Modal Criar/Editar -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);border:1px solid var(--border);">
            <form method="POST" id="categoryForm" action="<?= url('categories/store') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="type" id="categoryType" value="despesa">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="categoryModalTitle">Nova categoria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="name" id="categoryName" class="form-control" placeholder="Ex: Alimentação" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Ícone (Font Awesome)</label>
                            <input type="text" name="icon" id="categoryIcon" class="form-control" placeholder="fa-tag">
                            <div class="form-text">Ex: fa-utensils, fa-house, fa-car</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Cor</label>
                            <input type="color" name="color" id="categoryColor" class="form-control form-control-color w-100" value="#635BFF">
                        </div>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="stat-icon" id="categoryPreview" style="background:#EEF0FF;color:#635BFF;display:inline-flex;">
                            <i class="fa-solid fa-tag" id="categoryPreviewIcon"></i>
                        </span>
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
function resetCategoryModal(type) {
    document.getElementById('categoryForm').action = '<?= url('categories/store') ?>';
    document.getElementById('categoryType').value = type;
    document.getElementById('categoryModalTitle').innerText = 'Nova categoria';
    document.getElementById('categoryName').value = '';
    document.getElementById('categoryIcon').value = '';
    document.getElementById('categoryColor').value = '#635BFF';
}

function editCategory(cat) {
    document.getElementById('categoryForm').action = '<?= url('categories/update') ?>/' + cat.id;
    document.getElementById('categoryType').value = cat.type;
    document.getElementById('categoryModalTitle').innerText = 'Editar categoria';
    document.getElementById('categoryName').value = cat.name;
    document.getElementById('categoryIcon').value = cat.icon;
    document.getElementById('categoryColor').value = cat.color;
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
}

document.addEventListener('DOMContentLoaded', function () {
    const iconInput = document.getElementById('categoryIcon');
    const colorInput = document.getElementById('categoryColor');
    const previewIcon = document.getElementById('categoryPreviewIcon');
    const preview = document.getElementById('categoryPreview');

    function updatePreview() {
        previewIcon.className = 'fa-solid ' + (iconInput.value || 'fa-tag');
        preview.style.color = colorInput.value;
        preview.style.background = colorInput.value + '22';
    }
    iconInput.addEventListener('input', updatePreview);
    colorInput.addEventListener('input', updatePreview);
});
</script>
<?php $pageScripts = ob_get_clean(); ?>
