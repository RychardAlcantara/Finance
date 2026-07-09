<?php

namespace App\Models;

use App\Core\Model;
use DateTime;

class RecurringTransaction extends Model
{
    protected string $table = 'recurring_transactions';

    public function forUser(int $userId): array
    {
        return $this->query(
            'SELECT r.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color, a.name AS account_name
             FROM recurring_transactions r
             LEFT JOIN categories c ON c.id = r.category_id
             LEFT JOIN accounts a ON a.id = r.account_id
             WHERE r.user_id = ?
             ORDER BY r.is_active DESC, r.day_of_month ASC',
            [$userId]
        )->fetchAll();
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM recurring_transactions WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function toggleActive(int $id, bool $active): void
    {
        $this->update($id, ['is_active' => $active ? 1 : 0]);
    }

    /**
     * Gera (se ainda não existir) o lançamento do mês corrente para cada despesa/receita
     * fixa ativa do usuário cujo início já tenha passado e que não tenha terminado.
     * Idempotente: é seguro chamar em toda visita ao dashboard/transações.
     */
    public function generatePendingForUser(int $userId): void
    {
        $today = new DateTime();
        $year = (int) $today->format('Y');
        $month = (int) $today->format('n');
        $todayStr = $today->format('Y-m-d');

        $rules = $this->query(
            'SELECT * FROM recurring_transactions
             WHERE user_id = ? AND is_active = 1 AND start_date <= ?
             AND (end_date IS NULL OR end_date >= ?)',
            [$userId, $todayStr, $todayStr]
        )->fetchAll();

        if (empty($rules)) {
            return;
        }

        $transactionModel = new Transaction();

        foreach ($rules as $rule) {
            $alreadyGenerated = $this->query(
                'SELECT id FROM transactions WHERE recurring_id = ? AND YEAR(date) = ? AND MONTH(date) = ? LIMIT 1',
                [$rule['id'], $year, $month]
            )->fetch();

            if ($alreadyGenerated) {
                continue;
            }

            $lastDay = (int) $today->format('t');
            $day = min((int) $rule['day_of_month'], $lastDay);
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);

            // Não gera lançamento retroativo para meses antes do início da recorrência.
            if ($date < $rule['start_date']) {
                continue;
            }

            $transactionModel->insert([
                'user_id'        => $userId,
                'account_id'     => $rule['account_id'],
                'category_id'    => $rule['category_id'],
                'recurring_id'   => $rule['id'],
                'type'           => $rule['type'],
                'description'    => $rule['description'],
                'amount'         => $rule['amount'],
                'date'           => $date,
                'payment_method' => $rule['payment_method'],
                'is_paid'        => 0,
                'notes'          => $rule['notes'],
            ]);
        }
    }
}
