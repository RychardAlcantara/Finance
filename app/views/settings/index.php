<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Configurações</h1>
        <p class="page-subtitle">Personalize a aparência e as preferências do sistema.</p>
    </div>
</div>

<div class="card-surface p-4" style="max-width:640px;" data-aos="fade-up">
    <form method="POST" action="<?= url('settings/update') ?>">
        <?= csrf_field() ?>

        <label class="form-label">Tema</label>
        <div class="row g-3 mb-4">
            <div class="col-6">
                <input type="radio" name="theme" id="themeLight" value="light" class="btn-check" <?= $user['theme'] === 'light' ? 'checked' : '' ?>>
                <label for="themeLight" class="btn btn-light w-100 py-3"><i class="fa-solid fa-sun me-2"></i>Claro</label>
            </div>
            <div class="col-6">
                <input type="radio" name="theme" id="themeDark" value="dark" class="btn-check" <?= $user['theme'] === 'dark' ? 'checked' : '' ?>>
                <label for="themeDark" class="btn btn-light w-100 py-3"><i class="fa-solid fa-moon me-2"></i>Escuro</label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Idioma</label>
                <select name="language" class="form-select">
                    <option value="pt-BR" <?= $user['language'] === 'pt-BR' ? 'selected' : '' ?>>Português (Brasil)</option>
                    <option value="en-US" <?= $user['language'] === 'en-US' ? 'selected' : '' ?>>English (US)</option>
                    <option value="es-ES" <?= $user['language'] === 'es-ES' ? 'selected' : '' ?>>Español</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Moeda</label>
                <select name="currency" class="form-select">
                    <option value="BRL" <?= $user['currency'] === 'BRL' ? 'selected' : '' ?>>Real (R$)</option>
                    <option value="USD" <?= $user['currency'] === 'USD' ? 'selected' : '' ?>>Dólar (US$)</option>
                    <option value="EUR" <?= $user['currency'] === 'EUR' ? 'selected' : '' ?>>Euro (€)</option>
                </select>
            </div>
        </div>

        <div class="row g-3 mt-0">
            <div class="col-md-6">
                <label class="form-label">Formato de data</label>
                <select name="date_format" class="form-select">
                    <option value="d/m/Y" <?= $user['date_format'] === 'd/m/Y' ? 'selected' : '' ?>>31/12/2026</option>
                    <option value="m/d/Y" <?= $user['date_format'] === 'm/d/Y' ? 'selected' : '' ?>>12/31/2026</option>
                    <option value="Y-m-d" <?= $user['date_format'] === 'Y-m-d' ? 'selected' : '' ?>>2026-12-31</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Orçamento mensal (opcional)</label>
                <input type="text" name="monthly_goal" class="form-control money-mask" placeholder="0,00" value="<?= $user['monthly_goal'] !== null ? number_format($user['monthly_goal'], 2, ',', '.') : '' ?>">
                <div class="form-text">Usado para calcular o "restante para gastar" no dashboard.</div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-4">Salvar configurações</button>
    </form>
</div>
