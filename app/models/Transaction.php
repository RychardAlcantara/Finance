<?php

namespace App\Models;

use App\Core\Model;

class Transaction extends Model
{
    protected string $table = 'transactions';

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM transactions WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** Lista com joins para exibir nome de categoria/conta, aplicando filtros opcionais. */
    public function search(int $userId, array $filters = []): array
    {
        $sql = 'SELECT t.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                       a.name AS account_name
                FROM transactions t
                LEFT JOIN categories c ON c.id = t.category_id
                LEFT JOIN accounts a ON a.id = t.account_id
                WHERE t.user_id = ?';
        $params = [$userId];

        if (!empty($filters['type'])) {
            $sql .= ' AND t.type = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['category_id'])) {
            $sql .= ' AND t.category_id = ?';
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['account_id'])) {
            $sql .= ' AND t.account_id = ?';
            $params[] = $filters['account_id'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= ' AND t.date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= ' AND t.date <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (t.description LIKE ? OR t.notes LIKE ? OR c.name LIKE ? OR a.name LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like, $like);
        }

        $sql .= ' ORDER BY t.date DESC, t.id DESC';

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
        }

        return $this->query($sql, $params)->fetchAll();
    }

    public function monthTotals(int $userId, int $year, int $month): array
    {
        $stmt = $this->query(
            "SELECT type, COALESCE(SUM(amount), 0) AS total FROM transactions
             WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?
             GROUP BY type",
            [$userId, $year, $month]
        );

        $totals = ['receita' => 0.0, 'despesa' => 0.0];
        foreach ($stmt->fetchAll() as $row) {
            $totals[$row['type']] = (float) $row['total'];
        }

        return $totals;
    }

    public function pendingMonthTotals(int $userId, int $year, int $month): array
    {
        $stmt = $this->query(
            "SELECT type, COALESCE(SUM(amount), 0) AS total FROM transactions
             WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ? AND is_paid = 0
             GROUP BY type",
            [$userId, $year, $month]
        );

        $totals = ['receita' => 0.0, 'despesa' => 0.0];
        foreach ($stmt->fetchAll() as $row) {
            $totals[$row['type']] = (float) $row['total'];
        }

        return $totals;
    }

    public function categoryBreakdown(int $userId, int $year, int $month, string $type): array
    {
        return $this->query(
            "SELECT c.name, c.color, COALESCE(SUM(t.amount), 0) AS total
             FROM transactions t JOIN categories c ON c.id = t.category_id
             WHERE t.user_id = ? AND t.type = ? AND YEAR(t.date) = ? AND MONTH(t.date) = ?
             GROUP BY c.id, c.name, c.color
             ORDER BY total DESC",
            [$userId, $type, $year, $month]
        )->fetchAll();
    }

    public function categoryBreakdownRange(int $userId, string $type, ?string $dateFrom, ?string $dateTo): array
    {
        $sql = "SELECT c.name, c.color, COALESCE(SUM(t.amount), 0) AS total
                FROM transactions t JOIN categories c ON c.id = t.category_id
                WHERE t.user_id = ? AND t.type = ?";
        $params = [$userId, $type];

        if ($dateFrom) { $sql .= ' AND t.date >= ?'; $params[] = $dateFrom; }
        if ($dateTo)   { $sql .= ' AND t.date <= ?'; $params[] = $dateTo; }

        $sql .= ' GROUP BY c.id, c.name, c.color ORDER BY total DESC';

        return $this->query($sql, $params)->fetchAll();
    }

    /** Saldo mensal (receitas - despesas) dos últimos N meses, incluindo o atual. */
    public function lastMonthsNet(int $userId, int $months = 12): array
    {
        $result = [];
        $now = new \DateTime('first day of this month');

        for ($i = $months - 1; $i >= 0; $i--) {
            $ref = (clone $now)->modify("-$i months");
            $year = (int) $ref->format('Y');
            $month = (int) $ref->format('n');

            $totals = $this->monthTotals($userId, $year, $month);

            $result[] = [
                'label'   => $ref->format('M/y'),
                'year'    => $year,
                'month'   => $month,
                'receita' => $totals['receita'],
                'despesa' => $totals['despesa'],
                'saldo'   => $totals['receita'] - $totals['despesa'],
            ];
        }

        return $result;
    }

    public function yearlyComparison(int $userId, int $year): array
    {
        $rows = $this->query(
            "SELECT MONTH(date) AS month, type, COALESCE(SUM(amount),0) AS total
             FROM transactions WHERE user_id = ? AND YEAR(date) = ? GROUP BY MONTH(date), type",
            [$userId, $year]
        )->fetchAll();

        $months = array_fill(1, 12, 0.0);
        foreach ($rows as $row) {
            $sign = $row['type'] === 'receita' ? 1 : -1;
            $months[(int) $row['month']] += $sign * (float) $row['total'];
        }

        return array_values($months);
    }

    /**
     * Cria uma despesa/receita parcelada (fora do cartão), uma linha por parcela.
     * Retorna o valor da 1ª parcela (já considerada paga/recebida), para o controller
     * decidir se deve refletir esse valor no saldo da conta vinculada.
     */
    public function createInstallments(array $data): float
    {
        $total = (int) $data['installments_total'];
        $baseAmount = round($data['amount'] / $total, 2);
        $accumulated = 0.0;
        $groupId = $this->generateUuid();
        $date = new \DateTime($data['date']);
        $firstAmount = 0.0;

        for ($i = 1; $i <= $total; $i++) {
            $amount = $i < $total ? $baseAmount : round($data['amount'] - $accumulated, 2);
            $accumulated += $amount;
            if ($i === 1) {
                $firstAmount = $amount;
            }

            $installmentDate = (clone $date)->modify('+' . ($i - 1) . ' months');

            $this->insert([
                'user_id'             => $data['user_id'],
                'account_id'          => $data['account_id'] ?: null,
                'category_id'         => $data['category_id'] ?: null,
                'type'                => $data['type'],
                'description'         => $data['description'] . " ($i/$total)",
                'amount'              => $amount,
                'date'                => $installmentDate->format('Y-m-d'),
                'payment_method'      => $data['payment_method'] ?? null,
                'installment_group'   => $groupId,
                'installment_number'  => $i,
                'installments_total'  => $total,
                'is_paid'             => $i === 1 ? 1 : 0,
                'notes'               => $data['notes'] ?? null,
            ]);
        }

        return $firstAmount;
    }

    private function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function upcoming(int $userId, int $days = 7): array
    {
        return $this->query(
            "SELECT * FROM transactions WHERE user_id = ? AND is_paid = 0
             AND date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY date ASC",
            [$userId, $days]
        )->fetchAll();
    }

    public function forCalendar(int $userId, int $year, int $month): array
    {
        return $this->query(
            'SELECT t.*, c.color AS category_color FROM transactions t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.user_id = ? AND YEAR(t.date) = ? AND MONTH(t.date) = ?',
            [$userId, $year, $month]
        )->fetchAll();
    }
}
