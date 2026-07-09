<form method="POST" action="<?= url('auth/doResetPassword/' . e($token)) ?>" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Nova senha</label>
        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" minlength="8" required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmar nova senha</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repita a senha" minlength="8" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Redefinir senha</button>
</form>
