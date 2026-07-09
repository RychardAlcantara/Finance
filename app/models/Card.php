<?php

namespace App\Models;

use App\Core\Model;
use DateTime;

class Card extends Model
{
    protected string $table = 'cards';

    public function forUser(int $userId): array
    {
        return $this->query('SELECT * FROM cards WHERE user_id = ? ORDER BY status = "ativo" DESC, name ASC', [$userId])->fetchAll();
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM cards WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** Valor total ocupado do limite (soma de faturas ainda não pagas integralmente). */
    public function usedLimit(int $cardId): float
    {
        $stmt = $this->query(
            "SELECT COALESCE(SUM(total_amount - paid_amount), 0) AS used FROM invoices WHERE card_id = ? AND status != 'paga'",
            [$cardId]
        );
        return (float) $stmt->fetch()['used'];
    }

    public function availableLimit(array $card): float
    {
        $used = $this->usedLimit((int) $card['id']);
        return max(0, (float) $card['credit_limit'] - $used);
    }

    /**
     * Dado o dia da compra e o dia de fechamento do cartão, resolve para qual
     * mês/ano de referência a primeira parcela deve ser lançada.
     */
    public function resolveReferencePeriod(string $purchaseDate, int $closingDay): array
    {
        $date = new DateTime($purchaseDate);
        $day = (int) $date->format('j');

        $month = (int) $date->format('n');
        $year = (int) $date->format('Y');

        if ($day > $closingDay) {
            $month++;
            if ($month > 12) {
                $month = 1;
                $year++;
            }
        }

        return [$month, $year];
    }

    /** Avança N meses a partir de um mês/ano de referência. */
    public function addMonths(int $month, int $year, int $add): array
    {
        $total = ($month - 1) + $add;
        $newMonth = ($total % 12) + 1;
        $newYear = $year + intdiv($total, 12);
        return [$newMonth, $newYear];
    }
}
