<?php

namespace App\Models;

use App\Core\Model;
use DateTime;

class Invoice extends Model
{
    protected string $table = 'invoices';

    /** Retorna a fatura do mês/ano indicados para o cartão, criando-a se não existir. */
    public function findOrCreate(int $userId, int $cardId, int $month, int $year, int $closingDay, int $dueDay): array
    {
        $stmt = $this->query(
            'SELECT * FROM invoices WHERE card_id = ? AND month = ? AND year = ? LIMIT 1',
            [$cardId, $month, $year]
        );
        $invoice = $stmt->fetch();

        if ($invoice) {
            return $invoice;
        }

        $closingDate = $this->safeDate($year, $month, $closingDay);

        // Se o vencimento é antes do fechamento no calendário, ele cai no mês seguinte.
        $dueMonth = $month;
        $dueYear = $year;
        if ($dueDay <= $closingDay) {
            $dueMonth++;
            if ($dueMonth > 12) {
                $dueMonth = 1;
                $dueYear++;
            }
        }
        $dueDate = $this->safeDate($dueYear, $dueMonth, $dueDay);

        $id = $this->insert([
            'user_id'      => $userId,
            'card_id'      => $cardId,
            'month'        => $month,
            'year'         => $year,
            'closing_date' => $closingDate,
            'due_date'     => $dueDate,
            'total_amount' => 0,
            'paid_amount'  => 0,
            'status'       => 'aberta',
        ]);

        return $this->find($id);
    }

    private function safeDate(int $year, int $month, int $day): string
    {
        $lastDay = (int) (new DateTime("$year-$month-01"))->format('t');
        $day = min($day, $lastDay);
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    public function addAmount(int $invoiceId, float $amount): void
    {
        $this->query('UPDATE invoices SET total_amount = total_amount + ? WHERE id = ?', [$amount, $invoiceId]);
    }

    public function forUser(int $userId, array $filters = []): array
    {
        $sql = 'SELECT i.*, c.name AS card_name, c.color AS card_color, c.brand AS card_brand
                FROM invoices i JOIN cards c ON c.id = i.card_id
                WHERE i.user_id = ?';
        $params = [$userId];

        if (!empty($filters['card_id'])) {
            $sql .= ' AND i.card_id = ?';
            $params[] = $filters['card_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND i.status = ?';
            $params[] = $filters['status'];
        }

        $sql .= ' ORDER BY i.year DESC, i.month DESC';

        return $this->query($sql, $params)->fetchAll();
    }

    public function withItems(int $invoiceId): array
    {
        return $this->query(
            "SELECT ci.*, cp.description, cp.installments_total, cat.name AS category_name, cat.icon AS category_icon, cat.color AS category_color
             FROM card_installments ci
             JOIN card_purchases cp ON cp.id = ci.card_purchase_id
             LEFT JOIN categories cat ON cat.id = cp.category_id
             WHERE ci.invoice_id = ?
             ORDER BY cp.description ASC",
            [$invoiceId]
        )->fetchAll();
    }

    public function markAsPaid(int $invoiceId): void
    {
        $this->query(
            "UPDATE invoices SET status = 'paga', paid_amount = total_amount, paid_at = NOW() WHERE id = ?",
            [$invoiceId]
        );
    }

    /** Atualiza status para 'atrasada' das faturas abertas vencidas. */
    public function refreshOverdueStatuses(int $userId): void
    {
        $this->query(
            "UPDATE invoices SET status = 'atrasada' WHERE user_id = ? AND status = 'aberta' AND due_date < CURDATE()",
            [$userId]
        );
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM invoices WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function forCalendar(int $userId, int $year, int $month): array
    {
        return $this->query(
            'SELECT i.*, c.name AS card_name, c.color AS card_color FROM invoices i
             JOIN cards c ON c.id = i.card_id
             WHERE i.user_id = ? AND YEAR(i.due_date) = ? AND MONTH(i.due_date) = ?',
            [$userId, $year, $month]
        )->fetchAll();
    }

    public function totalDueInMonth(int $userId, int $year, int $month): float
    {
        $stmt = $this->query(
            "SELECT COALESCE(SUM(total_amount - paid_amount), 0) AS total FROM invoices
             WHERE user_id = ? AND YEAR(due_date) = ? AND MONTH(due_date) = ? AND status != 'paga'",
            [$userId, $year, $month]
        );
        return (float) $stmt->fetch()['total'];
    }

    public function currentOpenTotal(int $userId): float
    {
        $stmt = $this->query(
            "SELECT COALESCE(SUM(total_amount - paid_amount), 0) AS total FROM invoices WHERE user_id = ? AND status != 'paga'",
            [$userId]
        );
        return (float) $stmt->fetch()['total'];
    }
}
