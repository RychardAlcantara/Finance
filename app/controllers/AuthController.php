<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Validator;
use App\Middleware\GuestMiddleware;
use App\Models\Category;
use App\Models\PasswordReset;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        GuestMiddleware::handle();
        $this->view('auth/login', ['pageTitle' => 'Entrar'], 'auth');
    }

    public function doLogin()
    {
        GuestMiddleware::handle();
        $this->verifyCsrf();

        $email = mb_strtolower($this->input('email'));
        $password = $this->input('password');

        if (Auth::isRateLimited($email)) {
            flash('error', 'Muitas tentativas de login. Tente novamente em ' . LOGIN_LOCKOUT_MINUTES . ' minutos.');
            $this->redirect('auth/login');
        }

        $validator = (new Validator($this->all()))->required('email')->email('email')->required('password');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('auth/login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            Auth::registerFailedAttempt($email);
            flash('error', 'E-mail ou senha inválidos.');
            $this->redirect('auth/login');
        }

        Auth::clearFailedAttempts($email);
        Auth::login($user);

        flash('success', 'Bem-vindo(a) de volta, ' . $user['name'] . '!');
        $this->redirect('dashboard');
    }

    public function register()
    {
        GuestMiddleware::handle();
        $this->view('auth/register', ['pageTitle' => 'Criar conta'], 'auth');
    }

    public function doRegister()
    {
        GuestMiddleware::handle();
        $this->verifyCsrf();

        $data = $this->all();
        $email = mb_strtolower(trim($data['email'] ?? ''));

        $validator = (new Validator($data))
            ->required('name', 'Nome')
            ->min('name', 3)
            ->required('email')
            ->email('email')
            ->required('password')
            ->min('password', 8)
            ->matches('password_confirmation', 'password', 'As senhas não coincidem.');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('auth/register');
        }

        if ($this->userModel->emailExists($email)) {
            flash('error', 'Este e-mail já está cadastrado.');
            $this->redirect('auth/register');
        }

        $userId = $this->userModel->createUser(clean($data['name']), $email, $data['password']);

        // Categorias padrão para o novo usuário.
        (new Category())->seedDefaults($userId);

        $user = $this->userModel->find($userId);
        Auth::login($user);

        flash('success', 'Conta criada com sucesso! Vamos organizar suas finanças.');
        $this->redirect('dashboard');
    }

    public function logout()
    {
        Auth::logout();
        redirectTo('auth/login');
    }

    public function forgotPassword()
    {
        GuestMiddleware::handle();
        $this->view('auth/forgot-password', ['pageTitle' => 'Recuperar senha'], 'auth');
    }

    public function sendResetLink()
    {
        GuestMiddleware::handle();
        $this->verifyCsrf();

        $email = mb_strtolower($this->input('email'));
        $user = $this->userModel->findByEmail($email);

        // Sempre exibe a mesma mensagem, exista ou não o e-mail (evita enumeração de usuários).
        flash('success', 'Se o e-mail informado existir em nossa base, enviaremos as instruções de recuperação.');

        if ($user) {
            $token = (new PasswordReset())->createToken($user['id']);
            $resetLink = url('auth/resetPassword/' . $token);

            $sent = @mail(
                $user['email'],
                'Recuperação de senha - ' . APP_NAME,
                "Olá, {$user['name']}!\n\nClique no link para redefinir sua senha (válido por 1 hora):\n$resetLink\n\nSe você não solicitou, ignore este e-mail.",
                'From: no-reply@' . parse_url(APP_URL, PHP_URL_HOST)
            );

            if (!$sent && APP_ENV === 'local') {
                // Ambiente local geralmente não tem SMTP configurado: exibimos o link para facilitar o teste.
                flash('info', 'Ambiente local sem envio de e-mail configurado. Link de redefinição: ' . $resetLink);
            }
        }

        $this->redirect('auth/login');
    }

    public function resetPassword(string $token = '')
    {
        GuestMiddleware::handle();
        $reset = (new PasswordReset())->findValid($token);

        if (!$reset) {
            flash('error', 'Link de redefinição inválido ou expirado.');
            $this->redirect('auth/forgotPassword');
        }

        $this->view('auth/reset-password', ['pageTitle' => 'Redefinir senha', 'token' => $token], 'auth');
    }

    public function doResetPassword(string $token = '')
    {
        GuestMiddleware::handle();
        $this->verifyCsrf();

        $reset = (new PasswordReset())->findValid($token);

        if (!$reset) {
            flash('error', 'Link de redefinição inválido ou expirado.');
            $this->redirect('auth/forgotPassword');
        }

        $validator = (new Validator($this->all()))
            ->required('password')
            ->min('password', 8)
            ->matches('password_confirmation', 'password', 'As senhas não coincidem.');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('auth/resetPassword/' . $token);
        }

        $this->userModel->updatePassword($reset['user_id'], $this->input('password'));
        (new PasswordReset())->invalidate($reset['user_id']);

        flash('success', 'Senha redefinida com sucesso! Faça login com sua nova senha.');
        $this->redirect('auth/login');
    }
}
