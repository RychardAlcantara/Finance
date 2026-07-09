<?php

namespace App\Models;

use App\Core\Model;

class Transfer extends Model
{
    protected string $table = 'transfers';

    public function createTransfer(array $data): int
    {
        $accountModel = new Account();

        $id = $this->insert([
            'user_id'         => $data['user_id'],
            'from_account_id' => $data['from_account_id'],
            'to_account_id'   => $data['to_account_id'],
            'amount'          => $data['amount'],
            'date'            => $data['date'],
            'notes'           => $data['notes'] ?? null,
        ]);

        $accountModel->adjustBalance((int) $data['from_account_id'], -1 * (float) $data['amount']);
        $accountModel->adjustBalance((int) $data['to_account_id'], (float) $data['amount']);

        return $id;
    }

    public function forUser(int $userId): array
    {
        return $this->query(
            'SELECT t.*, a1.name AS from_name, a2.name AS to_name
             FROM transfers t
             JOIN accounts a1 ON a1.id = t.from_account_id
             JOIN accounts a2 ON a2.id = t.to_account_id
             WHERE t.user_id = ? ORDER BY t.date DESC, t.id DESC',
            [$userId]
        )->fetchAll();
    }
}
