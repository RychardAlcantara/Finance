<?php

namespace App\Middleware;

use App\Core\Auth;

/**
 * Impede que usuários já autenticados acessem páginas de convidado (login/registro).
 */
class GuestMiddleware
{
    public static function handle(): void
    {
        if (Auth::check()) {
            redirectTo('dashboard');
        }
    }
}
