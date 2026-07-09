<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\User;

class ProfileController extends Controller
{
    private User $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new User();
    }

    public function index()
    {
        $this->view('profile/index', [
            'pageTitle' => 'Perfil',
            'user'      => currentUser(),
        ]);
    }

    public function updateInfo()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))->required('name', 'Nome')->required('email')->email('email');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('profile');
        }

        $email = mb_strtolower(trim($data['email']));
        $existing = $this->model->findByEmail($email);
        if ($existing && (int) $existing['id'] !== $userId) {
            flash('error', 'Este e-mail já está sendo usado por outra conta.');
            $this->redirect('profile');
        }

        $avatar = $this->handleAvatarUpload();

        $update = ['name' => clean($data['name']), 'email' => $email];
        if ($avatar) {
            $update['avatar'] = $avatar;
        }

        $this->model->update($userId, $update);

        flash('success', 'Perfil atualizado com sucesso.');
        $this->redirect('profile');
    }

    public function updatePassword()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('current_password', 'Senha atual')
            ->required('password', 'Nova senha')->min('password', 8)
            ->matches('password_confirmation', 'password', 'As senhas não coincidem.');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('profile');
        }

        $user = $this->model->find($userId);
        if (!$this->model->verifyPassword($data['current_password'], $user['password'])) {
            flash('error', 'Senha atual incorreta.');
            $this->redirect('profile');
        }

        $this->model->updatePassword($userId, $data['password']);
        flash('success', 'Senha alterada com sucesso.');
        $this->redirect('profile');
    }

    public function deleteAccount()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $user = $this->model->find($userId);
        if (!$this->model->verifyPassword($data['password'] ?? '', $user['password'])) {
            flash('error', 'Senha incorreta. A conta não foi excluída.');
            $this->redirect('profile');
        }

        $this->model->delete($userId);
        Auth::logout();
        flash('success', 'Sua conta e todos os dados foram excluídos permanentemente.');
        redirectTo('auth/login');
    }

    private function handleAvatarUpload(): ?string
    {
        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['avatar'];
        $allowedImages = ['jpg', 'jpeg', 'png', 'webp'];

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_SIZE) {
            flash('error', 'Não foi possível enviar a foto (arquivo inválido ou muito grande).');
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedImages, true)) {
            flash('error', 'Formato de imagem não permitido. Use JPG, PNG ou WEBP.');
            return null;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], UPLOADS_PATH . '/avatars/' . $filename);

        return $filename;
    }
}
