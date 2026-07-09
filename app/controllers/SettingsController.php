<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\User;

class SettingsController extends Controller
{
    private User $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new User();
    }

    public function index()
    {
        $this->view('settings/index', [
            'pageTitle' => 'Configurações',
            'user'      => currentUser(),
        ]);
    }

    public function update()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->in('theme', ['light', 'dark'])
            ->in('language', ['pt-BR', 'en-US', 'es-ES'])
            ->in('currency', ['BRL', 'USD', 'EUR'])
            ->in('date_format', ['d/m/Y', 'm/d/Y', 'Y-m-d']);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('settings');
        }

        $this->model->update($userId, [
            'theme'        => $data['theme'] ?? 'light',
            'language'     => $data['language'] ?? 'pt-BR',
            'currency'     => $data['currency'] ?? 'BRL',
            'date_format'  => $data['date_format'] ?? 'd/m/Y',
            'monthly_goal' => !empty($data['monthly_goal']) ? parseMoneyBR($data['monthly_goal']) : null,
        ]);

        flash('success', 'Configurações salvas com sucesso.');
        $this->redirect('settings');
    }

    /** Endpoint chamado via fetch() pelo botão de alternância de tema no topo da tela. */
    public function theme()
    {
        $this->verifyCsrf();
        $theme = $this->input('theme') === 'dark' ? 'dark' : 'light';
        $this->model->update($this->userId(), ['theme' => $theme]);
        $this->json(['ok' => true]);
    }
}
