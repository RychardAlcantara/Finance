<?php

namespace App\Models;

use App\Core\Model;

class Goal extends Model
{
    protected string $table = 'goals';

    public function forUser(int $userId): array
    {
        return $this->query('SELECT * FROM goals WHERE user_id = ? ORDER BY status ASC, target_date ASC', [$userId])->fetchAll();
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM goals WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function addDeposit(int $goalId, float $amount, string $date): void
    {
        (new GoalDeposit())->insert(['goal_id' => $goalId, 'amount' => $amount, 'date' => $date]);

        $this->query('UPDATE goals SET current_amount = current_amount + ? WHERE id = ?', [$amount, $goalId]);

        $goal = $this->find($goalId);
        if ($goal && (float) $goal['current_amount'] >= (float) $goal['target_amount']) {
            $this->update($goalId, ['status' => 'concluida']);
        }
    }

    public function progress(array $goal): float
    {
        if ((float) $goal['target_amount'] <= 0) {
            return 0;
        }
        return min(100, round(((float) $goal['current_amount'] / (float) $goal['target_amount']) * 100, 1));
    }
}
