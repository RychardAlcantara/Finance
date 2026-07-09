<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email)
    {
        $stmt = $this->query('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email): bool
    {
        return (bool) $this->findByEmail($email);
    }

    public function createUser(string $name, string $email, string $password): int
    {
        return $this->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        return $this->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }
}
