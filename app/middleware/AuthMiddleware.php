<?php

namespace App\Middleware;

use App\Core\Auth;

/**
 * Garante que apenas usuários autenticados acessem a área privada.
 */
class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            flash('warning', 'Faça login para continuar.');
            redirectTo('auth/login');
        }
    }
}
