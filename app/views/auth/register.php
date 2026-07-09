<form method="POST" action="<?= url('auth/doRegister') ?>" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Nome completo</label>
        <input type="text" name="name" class="form-control" placeholder="Seu nome" value="<?= old('name') ?>" required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" placeholder="voce@email.com" value="<?= old('email') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" minlength="8" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmar senha</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repita a senha" minlength="8" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Criar conta</button>

    <div class="divider-label">ou</div>

    <p class="text-center small text-muted mb-0">
        Já tem uma conta? <a href="<?= url('auth/login') ?>" class="fw-semibold text-decoration-none">Entrar</a>
    </p>
</form>
