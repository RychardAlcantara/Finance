<?php
/**
 * Funções auxiliares globais, usadas nas views e controllers.
 */

use App\Core\Csrf;
use App\Core\Session;

/** Monta uma URL absoluta a partir de um caminho relativo (ex: url('transactions/create')). */
function url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

/** Monta a URL de um asset público (css/js/imagens). */
function asset(string $path): string
{
    return rtrim(APP_URL, '/') . '/public/' . ltrim($path, '/');
}

/** Escapa saída para prevenir XSS. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Repopula um campo de formulário após erro de validação (protege contra XSS). */
function old(string $key, $default = '')
{
    $old = Session::getFlash('_old');
    static $cache = null;
    if ($cache === null) {
        $cache = $old ?? [];
    }
    return e($cache[$key] ?? $default);
}

function csrf_field(): string
{
    return Csrf::field();
}

function csrf_token_value(): string
{
    return Csrf::token();
}

/** Formata valor monetário no padrão brasileiro. */
function formatMoney(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

/**
 * Converte uma string de valor monetário no padrão brasileiro (ex: "10.000,00" ou "0,01")
 * para float. Deve ser usada em todo lugar que recebe um campo com máscara de moeda,
 * pois o ponto é separador de milhar (não decimal) nesse formato.
 */
function parseMoneyBR(?string $value): float
{
    if ($value === null || trim($value) === '') {
        return 0.0;
    }

    $value = trim($value);

    // Se há vírgula, ela é o separador decimal: remove pontos de milhar e troca a vírgula por ponto.
    if (strpos($value, ',') !== false) {
        $value = str_replace(',', '.', str_replace('.', '', $value));
    }

    return (float) $value;
}

/** Formata data (Y-m-d ou datetime do MySQL) para d/m/Y. */
function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (empty($date) || $date === '0000-00-00') {
        return '-';
    }
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : '-';
}

function monthName(int $month): string
{
    $names = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    return $names[$month] ?? '';
}

/** Mensagens flash (sucesso/erro/info) exibidas via SweetAlert2/Toast na próxima página. */
function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

function getFlash(string $type): ?string
{
    return Session::getFlash($type);
}

/** Sanitiza uma string simples (remove tags). */
function clean(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

function redirectTo(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function currentUser(): ?array
{
    return \App\Core\Auth::user();
}

/**
 * Renderiza os alertas de flash message diretamente em HTML (sem depender de JavaScript).
 * Garante que o usuário sempre veja o retorno de uma ação, mesmo que o SweetAlert2
 * (carregado via CDN) não consiga carregar por bloqueio de rede/extensão do navegador.
 */
function renderFlashAlerts(array $messages): string
{
    $styles = [
        'success' => ['bg' => '#E7F9F1', 'color' => '#0F7A54', 'icon' => 'fa-circle-check'],
        'error'   => ['bg' => '#FDEDED', 'color' => '#B42318', 'icon' => 'fa-circle-exclamation'],
        'warning' => ['bg' => '#FEF6E7', 'color' => '#92620A', 'icon' => 'fa-triangle-exclamation'],
        'info'    => ['bg' => '#EAF2FE', 'color' => '#1D4ED8', 'icon' => 'fa-circle-info'],
    ];

    $html = '';
    foreach ($messages as $type => $message) {
        if (empty($message) || !isset($styles[$type])) {
            continue;
        }
        $s = $styles[$type];
        $html .= '<div class="d-flex align-items-start gap-2 mb-3" style="background:' . $s['bg'] . ';color:' . $s['color'] . ';padding:14px 16px;border-radius:12px;font-size:.9rem;">'
            . '<i class="fa-solid ' . $s['icon'] . ' mt-1"></i>'
            . '<div class="flex-grow-1">' . e($message) . '</div>'
            . '<button type="button" class="btn-close" style="font-size:.7rem;" onclick="this.parentElement.remove()" aria-label="Fechar"></button>'
            . '</div>';
    }

    return $html;
}

/** Renderiza o grid de cards de categorias (usado em categories/index). */
function renderCategoryGrid(array $categories): string
{
    if (empty($categories)) {
        return '<div class="empty-state"><i class="fa-solid fa-tags"></i><h5>Nenhuma categoria</h5><p class="small">Crie categorias para organizar seus lançamentos.</p></div>';
    }

    ob_start(); ?>
    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-surface p-3 d-flex flex-row align-items-center gap-3">
                <span class="stat-icon" style="background:<?= e($cat['color']) ?>22;color:<?= e($cat['color']) ?>;">
                    <i class="fa-solid <?= e($cat['icon']) ?>"></i>
                </span>
                <div class="flex-grow-1 text-truncate">
                    <div class="fw-semibold text-truncate"><?= e($cat['name']) ?></div>
                    <?php if ($cat['is_default']): ?><div class="small text-muted">Padrão</div><?php endif; ?>
                </div>
                <div class="dropdown">
                    <button class="btn-icon" style="width:32px;height:32px;" data-bs-toggle="dropdown"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick='editCategory(<?= json_encode($cat) ?>); return false;'><i class="fa-solid fa-pen me-2"></i>Editar</a></li>
                        <li>
                            <form method="POST" action="<?= url('categories/delete/' . $cat['id']) ?>" onsubmit="return confirmDelete(this, 'A categoria será removida permanentemente.')">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-trash me-2"></i>Excluir</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

/** Gera um "slug" simples a partir de texto (usado em nomes de arquivo). */
function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
    return strtolower(trim($text, '-'));
}
