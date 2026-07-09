<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Notification;

class NotificationsController extends Controller
{
    private Notification $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Notification();
    }

    public function index()
    {
        $userId = $this->userId();
        $this->model->generateForUser($userId);

        $this->view('notifications/index', [
            'pageTitle'     => 'Notificações',
            'notifications' => $this->model->forUser($userId),
        ]);
    }

    public function markRead(string $id)
    {
        $this->verifyCsrf();
        $this->model->markRead((int) $id, $this->userId());
        $this->back();
    }

    public function markAllRead()
    {
        $this->verifyCsrf();
        $this->model->markAllRead($this->userId());
        flash('success', 'Todas as notificações foram marcadas como lidas.');
        $this->redirect('notifications');
    }
}
