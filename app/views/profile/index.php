<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Perfil</h1>
        <p class="page-subtitle">Gerencie suas informações pessoais e segurança da conta.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-surface p-4" data-aos="fade-up">
            <h6 class="fw-bold mb-3">Informações pessoais</h6>
            <form method="POST" action="<?= url('profile/updateInfo') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar-circle" style="width:64px;height:64px;font-size:1.4rem;">
                        <?php if ($user['avatar']): ?>
                            <img src="<?= asset('uploads/avatars/' . e($user['avatar'])) ?>" alt="">
                        <?php else: ?>
                            <?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?>
                        <?php endif; ?>
                    </span>
                    <div class="flex-grow-1">
                        <label class="form-label mb-1">Foto de perfil</label>
                        <input type="file" name="avatar" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Salvar alterações</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-surface p-4 mb-4" data-aos="fade-up">
            <h6 class="fw-bold mb-3">Alterar senha</h6>
            <form method="POST" action="<?= url('profile/updatePassword') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Senha atual</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nova senha</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar nova senha</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-primary">Alterar senha</button>
            </form>
        </div>

        <div class="card-surface p-4 border border-danger-subtle" data-aos="fade-up">
            <h6 class="fw-bold mb-2 text-danger">Zona de perigo</h6>
            <p class="small text-muted">Excluir sua conta é uma ação permanente e removerá todos os seus dados financeiros.</p>
            <button type="button" class="btn btn-outline-danger" onclick="promptDeleteAccount()">Excluir minha conta</button>
        </div>
    </div>
</div>

<form method="POST" action="<?= url('profile/deleteAccount') ?>" id="deleteAccountForm" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="password" id="deleteAccountPassword">
</form>

<?php ob_start(); ?>
<script>
function promptDeleteAccount() {
    Swal.fire({
        title: 'Excluir conta',
        text: 'Esta ação é irreversível. Digite sua senha para confirmar.',
        input: 'password',
        inputPlaceholder: 'Sua senha',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Excluir permanentemente',
        confirmButtonColor: '#EF4444',
        cancelButtonText: 'Cancelar',
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            document.getElementById('deleteAccountPassword').value = result.value;
            document.getElementById('deleteAccountForm').submit();
        }
    });
}
</script>
<?php $pageScripts = ob_get_clean(); ?>
