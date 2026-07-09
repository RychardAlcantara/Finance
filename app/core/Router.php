<?php

namespace App\Core;

/**
 * Router simples baseado em convenção: /controller/action/param1/param2
 * Exemplo: /transactions/edit/12  =>  TransactionsController@edit(12)
 * Sem parâmetros de ação, assume "index".
 */
class Router
{
    private string $defaultController = 'Dashboard';
    private string $defaultAction = 'index';

    public function dispatch(string $url): void
    {
        $url = trim($url, '/');
        $segments = $url === '' ? [] : explode('/', $url);

        $controllerName = ucfirst($segments[0] ?? $this->defaultController);
        $action = $segments[1] ?? $this->defaultAction;
        $params = array_slice($segments, 2);

        $controllerClass = "App\\Controllers\\{$controllerName}Controller";

        if (!class_exists($controllerClass)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            $this->notFound();
            return;
        }

        try {
            call_user_func_array([$controller, $action], $params);
        } catch (\Throwable $e) {
            $this->serverError($e);
        }
    }

    private function notFound(): void
    {
        http_response_code(404);
        require APP_PATH . '/views/errors/404.php';
        exit;
    }

    private function serverError(\Throwable $e): void
    {
        http_response_code(500);
        if (APP_ENV === 'local') {
            echo '<pre style="padding:20px;font-family:monospace;white-space:pre-wrap;">';
            echo htmlspecialchars($e->getMessage() . "\n\n" . $e->getTraceAsString());
            echo '</pre>';
            exit;
        }
        require APP_PATH . '/views/errors/500.php';
        exit;
    }
}
