<?php

namespace App\Core;

use App\Models\User;

/**
 * Autenticação: login, logout, usuário atual e rate limiting de tentativas.
 */
class Auth
{
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function user(): ?array
    {
        static $user = null;

        if (!self::check()) {
            return null;
        }

        if ($user === null) {
            $userModel = new User();
            $user = $userModel->find(self::id());
        }

        return $user ?: null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Session::put('user_id', $user['id']);
        Session::put('user_name', $user['name']);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    /** Retorna true se o e-mail está temporariamente bloqueado por excesso de tentativas. */
    public static function isRateLimited(string $email): bool
    {
        $attempts = Session::get('login_attempts', []);
        $entry = $attempts[$email] ?? null;

        if (!$entry) {
            return false;
        }

        if ($entry['count'] >= LOGIN_MAX_ATTEMPTS) {
            $elapsed = time() - $entry['first'];
            if ($elapsed < LOGIN_LOCKOUT_MINUTES * 60) {
                return true;
            }
            // Janela expirou, reseta.
            unset($attempts[$email]);
            Session::put('login_attempts', $attempts);
        }

        return false;
    }

    public static function registerFailedAttempt(string $email): void
    {
        $attempts = Session::get('login_attempts', []);
        if (!isset($attempts[$email])) {
            $attempts[$email] = ['count' => 0, 'first' => time()];
        }
        $attempts[$email]['count']++;
        Session::put('login_attempts', $attempts);
    }

    public static function clearFailedAttempts(string $email): void
    {
        $attempts = Session::get('login_attempts', []);
        unset($attempts[$email]);
        Session::put('login_attempts', $attempts);
    }
}
