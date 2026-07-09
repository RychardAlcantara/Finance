<form method="POST" action="<?= url('auth/doLogin') ?>" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" placeholder="voce@email.com" value="<?= old('email') ?>" required autofocus>
    </div>

    <div class="mb-2">
        <label class="form-label">Senha</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>

    <div class="text-end mb-3">
        <a href="<?= url('auth/forgotPassword') ?>" class="small text-decoration-none">Esqueci minha senha</a>
    </div>

    <button type="submit" class="btn btn-primary w-100">Entrar</button>

    <div class="divider-label">ou</div>

    <p class="text-center small text-muted mb-0">
        Não tem uma conta? <a href="<?= url('auth/register') ?>" class="fw-semibold text-decoration-none">Criar conta grátis</a>
    </p>
</form>
