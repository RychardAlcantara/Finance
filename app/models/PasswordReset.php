<?php

namespace App\Models;

use App\Core\Model;

class PasswordReset extends Model
{
    protected string $table = 'password_resets';

    public function createToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));

        $this->query('DELETE FROM password_resets WHERE user_id = ?', [$userId]);

        $this->insert([
            'user_id'    => $userId,
            'token'      => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);

        return $token;
    }

    public function findValid(string $token)
    {
        $hashed = hash('sha256', $token);
        $stmt = $this->query(
            'SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1',
            [$hashed]
        );
        return $stmt->fetch() ?: null;
    }

    public function invalidate(int $userId): void
    {
        $this->query('DELETE FROM password_resets WHERE user_id = ?', [$userId]);
    }
}
