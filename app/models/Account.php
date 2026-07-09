<?php

namespace App\Models;

use App\Core\Model;

class Account extends Model
{
    protected string $table = 'accounts';

    public function forUser(int $userId, bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM accounts WHERE user_id = ?';
        $params = [$userId];

        if ($onlyActive) {
            $sql .= ' AND is_active = 1';
        }

        $sql .= ' ORDER BY name ASC';

        return $this->query($sql, $params)->fetchAll();
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM accounts WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function totalBalance(int $userId): float
    {
        $stmt = $this->query('SELECT COALESCE(SUM(balance), 0) AS total FROM accounts WHERE user_id = ? AND is_active = 1', [$userId]);
        return (float) $stmt->fetch()['total'];
    }

    public function adjustBalance(int $accountId, float $amount): void
    {
        $this->query('UPDATE accounts SET balance = balance + ? WHERE id = ?', [$amount, $accountId]);
    }
}
