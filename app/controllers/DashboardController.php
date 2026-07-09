<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\CardPurchase;
use App\Models\Goal;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\RecurringTransaction;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function __construct()
    {
        AuthMiddleware::handle();
    }

    public function index()
    {
        $userId = $this->userId();
        $now = new \DateTime();
        $year = (int) $now->format('Y');
        $month = (int) $now->format('n');

        $accountModel = new Account();
        $transactionModel = new Transaction();
        $invoiceModel = new Invoice();
        $goalModel = new Goal();
        $notificationModel = new Notification();

        (new RecurringTransaction())->generatePendingForUser($userId);
        $notificationModel->generateForUser($userId);

        $saldoAtual = $accountModel->totalBalance($userId);
        $totals = $transactionModel->monthTotals($userId, $year, $month);
        $pending = $transactionModel->pendingMonthTotals($userId, $year, $month);
        $faturasVencendoMes = $invoiceModel->totalDueInMonth($userId, $year, $month);
        $gastoCartaoMes = (new CardPurchase())->totalPurchasedInMonth($userId, $year, $month);

        $saldoPrevisto = $saldoAtual + $pending['receita'] - $pending['despesa'] - $faturasVencendoMes;
        $economiaMes = $totals['receita'] - $totals['despesa'];

        $totalInvestido = 0.0;
        foreach ($accountModel->forUser($userId, true) as $account) {
            if ($account['type'] === 'investimento') {
                $totalInvestido += (float) $account['balance'];
            }
        }

        $user = currentUser();
        $monthlyBudget = $user['monthly_goal'] ?? null;
        $valorRestante = $monthlyBudget !== null ? (float) $monthlyBudget - $totals['despesa'] : null;

        $metaAtiva = null;
        foreach ($goalModel->forUser($userId) as $goal) {
            if ($goal['status'] !== 'concluida') {
                $metaAtiva = $goal;
                break;
            }
        }

        // ---- Dados dos gráficos ----
        $categoriaDespesas = $transactionModel->categoryBreakdown($userId, $year, $month, 'despesa');
        $ultimos12 = $transactionModel->lastMonthsNet($userId, 12);
        $comparativoAnoAtual = $transactionModel->yearlyComparison($userId, $year);
        $comparativoAnoAnterior = $transactionModel->yearlyComparison($userId, $year - 1);

        $this->view('dashboard/index', [
            'pageTitle'         => 'Dashboard',
            'saldoAtual'        => $saldoAtual,
            'receitasMes'       => $totals['receita'],
            'despesasMes'       => $totals['despesa'],
            'saldoPrevisto'     => $saldoPrevisto,
            'gastoCartaoMes'    => $gastoCartaoMes,
            'valorRestante'     => $valorRestante,
            'monthlyBudget'     => $monthlyBudget,
            'totalInvestido'    => $totalInvestido,
            'economiaMes'       => $economiaMes,
            'metaAtiva'         => $metaAtiva,
            'metaProgress'      => $metaAtiva ? $goalModel->progress($metaAtiva) : 0,
            'categoriaDespesas' => $categoriaDespesas,
            'ultimos12'         => $ultimos12,
            'comparativoAtual'  => $comparativoAnoAtual,
            'comparativoAnterior' => $comparativoAnoAnterior,
            'anoAtual'          => $year,
            'unreadNotifications' => $notificationModel->unreadCount($userId),
            'ultimasTransacoes' => $transactionModel->search($userId, ['limit' => 6]),
        ]);
    }
}
