<p class="text-muted small text-center mb-4">Informe seu e-mail cadastrado e enviaremos um link para redefinir sua senha.</p>

<form method="POST" action="<?= url('auth/sendResetLink') ?>" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" placeholder="voce@email.com" required autofocus>
    </div>

    <button type="submit" class="btn btn-primary w-100">Enviar link de recuperação</button>

    <p class="text-center small text-muted mt-3 mb-0">
        <a href="<?= url('auth/login') ?>" class="text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Voltar para o login</a>
    </p>
</form>
