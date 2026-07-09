<?php

namespace App\Core;

/**
 * Controller base: renderização de views dentro de layouts, redirecionamentos,
 * respostas JSON e acesso rápido a input/flash/csrf.
 */
abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'app'): void
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View não encontrada: $view");
        }

        extract($data, EXTR_SKIP);

        // Renderiza a view para uma string. Variáveis definidas pela view (como $pageScripts)
        // permanecem disponíveis neste escopo, e portanto também no layout requerido a seguir.
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = APP_PATH . '/views/layouts/' . $layout . '.php';
        require $layoutFile;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function back(): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '/';
        header('Location: ' . $ref);
        exit;
    }

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function input(string $key, $default = null)
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    protected function all(): array
    {
        return array_merge($_GET, $_POST);
    }

    protected function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            die('Sessão expirada ou token de segurança inválido. Recarregue a página e tente novamente.');
        }
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function userId(): int
    {
        return (int) Auth::id();
    }
}
