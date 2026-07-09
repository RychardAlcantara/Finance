<?php

namespace App\Models;

use App\Core\Model;

class CardPurchase extends Model
{
    protected string $table = 'card_purchases';

    /**
     * Cria a compra e gera automaticamente todas as parcelas, vinculando
     * cada uma à fatura correspondente (criando a fatura quando necessário).
     */
    public function createWithInstallments(array $data, array $card): int
    {
        $purchaseId = $this->insert([
            'user_id'            => $data['user_id'],
            'card_id'            => $data['card_id'],
            'category_id'        => $data['category_id'] ?: null,
            'description'        => $data['description'],
            'amount'             => $data['amount'],
            'purchase_date'      => $data['purchase_date'],
            'installments_total' => $data['installments_total'],
            'notes'              => $data['notes'] ?? null,
        ]);

        $cardModel = new Card();
        $invoiceModel = new Invoice();
        $installmentModel = new CardInstallment();

        [$refMonth, $refYear] = $cardModel->resolveReferencePeriod($data['purchase_date'], (int) $card['closing_day']);

        $total = (int) $data['installments_total'];
        $baseAmount = round($data['amount'] / $total, 2);
        $accumulated = 0.0;

        for ($i = 1; $i <= $total; $i++) {
            $amount = $i < $total ? $baseAmount : round($data['amount'] - $accumulated, 2);
            $accumulated += $amount;

            [$month, $year] = $cardModel->addMonths($refMonth, $refYear, $i - 1);

            $invoice = $invoiceModel->findOrCreate(
                (int) $data['user_id'],
                (int) $data['card_id'],
                $month,
                $year,
                (int) $card['closing_day'],
                (int) $card['due_day']
            );

            $installmentModel->insert([
                'card_purchase_id'   => $purchaseId,
                'invoice_id'         => $invoice['id'],
                'installment_number' => $i,
                'amount'             => $amount,
            ]);

            $invoiceModel->addAmount((int) $invoice['id'], $amount);
        }

        return $purchaseId;
    }

    public function forUser(int $userId): array
    {
        return $this->query(
            'SELECT cp.*, c.name AS card_name, c.color AS card_color, cat.name AS category_name
             FROM card_purchases cp
             JOIN cards c ON c.id = cp.card_id
             LEFT JOIN categories cat ON cat.id = cp.category_id
             WHERE cp.user_id = ? ORDER BY cp.purchase_date DESC',
            [$userId]
        )->fetchAll();
    }

    public function search(int $userId, string $q): array
    {
        $like = '%' . $q . '%';
        return $this->query(
            'SELECT cp.*, c.name AS card_name, c.color AS card_color, cat.name AS category_name
             FROM card_purchases cp
             JOIN cards c ON c.id = cp.card_id
             LEFT JOIN categories cat ON cat.id = cp.category_id
             WHERE cp.user_id = ? AND (cp.description LIKE ? OR cp.notes LIKE ? OR c.name LIKE ? OR cat.name LIKE ?)
             ORDER BY cp.purchase_date DESC',
            [$userId, $like, $like, $like, $like]
        )->fetchAll();
    }

    /** Soma o valor total comprado nos cartões em um mês/ano específico (independente da fatura). */
    public function totalPurchasedInMonth(int $userId, int $year, int $month): float
    {
        $stmt = $this->query(
            'SELECT COALESCE(SUM(amount), 0) AS total FROM card_purchases
             WHERE user_id = ? AND YEAR(purchase_date) = ? AND MONTH(purchase_date) = ?',
            [$userId, $year, $month]
        );
        return (float) $stmt->fetch()['total'];
    }

    public function belongsToUser(int $id, int $userId)
    {
        $stmt = $this->query('SELECT * FROM card_purchases WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** Remove a compra e as parcelas, ajustando os totais das faturas afetadas. */
    public function deleteWithInstallments(int $purchaseId): void
    {
        $installmentModel = new CardInstallment();
        $installments = $installmentModel->all(['card_purchase_id' => $purchaseId]);

        $invoiceModel = new Invoice();
        foreach ($installments as $installment) {
            $invoiceModel->addAmount((int) $installment['invoice_id'], -1 * (float) $installment['amount']);
        }

        $this->delete($purchaseId);
    }
}
