<?php

namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    protected string $table = 'notifications';

    public function forUser(int $userId, int $limit = 50): array
    {
        return $this->query(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        )->fetchAll();
    }

    public function unreadCount(int $userId): int
    {
        $stmt = $this->query('SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0', [$userId]);
        return (int) $stmt->fetch()['c'];
    }

    public function markRead(int $id, int $userId): void
    {
        $this->query('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function markAllRead(int $userId): void
    {
        $this->query('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$userId]);
    }

    public function notify(int $userId, string $type, string $title, string $message, ?string $link = null): void
    {
        // Evita duplicar a mesma notificação (mesmo tipo/título) em um curto intervalo.
        $stmt = $this->query(
            'SELECT id FROM notifications WHERE user_id = ? AND type = ? AND title = ? AND created_at > DATE_SUB(NOW(), INTERVAL 12 HOUR) LIMIT 1',
            [$userId, $type, $title]
        );
        if ($stmt->fetch()) {
            return;
        }

        $this->insert([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
        ]);
    }

    /**
     * Verifica condições do usuário (faturas, metas, limite do cartão, contas vencidas)
     * e cria notificações automáticas quando aplicável. Chamado a cada carregamento do dashboard.
     */
    public function generateForUser(int $userId): void
    {
        $invoiceModel = new Invoice();
        $invoiceModel->refreshOverdueStatuses($userId);

        foreach ($invoiceModel->forUser($userId) as $invoice) {
            $dueInDays = (int) (new \DateTime($invoice['due_date']))->diff(new \DateTime())->days;
            $isFuture = strtotime($invoice['due_date']) >= strtotime('today');

            if ($invoice['status'] === 'atrasada') {
                $this->notify($userId, 'invoice_overdue', 'Fatura atrasada',
                    "A fatura do cartão {$invoice['card_name']} venceu em " . formatDate($invoice['due_date']) . ".",
                    url('invoices/show/' . $invoice['id']));
            } elseif ($invoice['status'] === 'aberta' && $isFuture && $dueInDays <= 3) {
                $this->notify($userId, 'invoice_due_soon', 'Fatura vencendo em breve',
                    "A fatura do cartão {$invoice['card_name']} vence em " . formatDate($invoice['due_date']) . ".",
                    url('invoices/show/' . $invoice['id']));
            }
        }

        $cardModel = new Card();
        foreach ($cardModel->forUser($userId) as $card) {
            if ($card['status'] !== 'ativo' || (float) $card['credit_limit'] <= 0) {
                continue;
            }
            $available = $cardModel->availableLimit($card);
            $usedPercent = 100 - ($available / (float) $card['credit_limit'] * 100);

            if ($usedPercent >= 90) {
                $this->notify($userId, 'card_limit', 'Limite do cartão quase esgotado',
                    "O cartão {$card['name']} já utilizou " . round($usedPercent) . "% do limite disponível.",
                    url('cards'));
            }
        }

        $goalModel = new Goal();
        foreach ($goalModel->forUser($userId) as $goal) {
            if ($goal['status'] === 'concluida') {
                $this->notify($userId, 'goal_completed', 'Meta atingida!',
                    "Parabéns! Você concluiu a meta \"{$goal['name']}\".",
                    url('goals'));
            }
        }

        $transactionModel = new Transaction();
        foreach ($transactionModel->upcoming($userId, 3) as $transaction) {
            if ($transaction['type'] === 'despesa') {
                $this->notify($userId, 'bill_due', 'Conta a vencer',
                    "\"{$transaction['description']}\" vence em " . formatDate($transaction['date']) . ".",
                    url('transactions'));
            }
        }
    }
}
