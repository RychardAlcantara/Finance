<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;

class ReportsController extends Controller
{
    public function __construct()
    {
        AuthMiddleware::handle();
    }

    private function filters(): array
    {
        return array_filter([
            'type'        => $this->input('type'),
            'category_id' => $this->input('category_id'),
            'account_id'  => $this->input('account_id'),
            'date_from'   => $this->input('date_from') ?: date('Y-m-01'),
            'date_to'     => $this->input('date_to') ?: date('Y-m-t'),
        ]);
    }

    public function index()
    {
        $userId = $this->userId();
        $filters = $this->filters();
        $transactionModel = new Transaction();

        $transactions = $transactionModel->search($userId, $filters);

        $totalReceitas = array_sum(array_map(fn($t) => $t['type'] === 'receita' ? (float) $t['amount'] : 0, $transactions));
        $totalDespesas = array_sum(array_map(fn($t) => $t['type'] === 'despesa' ? (float) $t['amount'] : 0, $transactions));

        $this->view('reports/index', [
            'pageTitle'     => 'Relatórios',
            'transactions'  => $transactions,
            'categories'    => (new Category())->forUser($userId),
            'accounts'      => (new Account())->forUser($userId),
            'filters'       => $filters,
            'totalReceitas' => $totalReceitas,
            'totalDespesas' => $totalDespesas,
            'categoriaDespesas' => $transactionModel->categoryBreakdownRange($userId, 'despesa', $filters['date_from'] ?? null, $filters['date_to'] ?? null),
        ]);
    }

    public function exportCsv()
    {
        $userId = $this->userId();
        $filters = $this->filters();
        $transactions = (new Transaction())->search($userId, $filters);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="relatorio-financeiro.csv"');

        $out = fopen('php://output', 'w');
        fputs($out, "\xEF\xBB\xBF"); // BOM para acentuação correta no Excel
        fputcsv($out, ['Data', 'Tipo', 'Descrição', 'Categoria', 'Conta', 'Valor'], ';', '"', '\\');

        foreach ($transactions as $t) {
            fputcsv($out, [
                formatDate($t['date']),
                ucfirst($t['type']),
                $t['description'],
                $t['category_name'] ?? '',
                $t['account_name'] ?? '',
                number_format($t['amount'], 2, ',', '.'),
            ], ';', '"', '\\');
        }

        fclose($out);
        exit;
    }

    public function print()
    {
        $userId = $this->userId();
        $filters = $this->filters();
        $transactionModel = new Transaction();
        $transactions = $transactionModel->search($userId, $filters);

        $totalReceitas = array_sum(array_map(fn($t) => $t['type'] === 'receita' ? (float) $t['amount'] : 0, $transactions));
        $totalDespesas = array_sum(array_map(fn($t) => $t['type'] === 'despesa' ? (float) $t['amount'] : 0, $transactions));

        $this->view('reports/print', [
            'pageTitle'     => 'Relatório',
            'transactions'  => $transactions,
            'filters'       => $filters,
            'totalReceitas' => $totalReceitas,
            'totalDespesas' => $totalDespesas,
            'user'          => currentUser(),
        ], null);
    }
}
