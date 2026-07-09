<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Card;
use App\Models\Invoice;

class InvoicesController extends Controller
{
    private Invoice $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Invoice();
    }

    public function index()
    {
        $userId = $this->userId();
        $this->model->refreshOverdueStatuses($userId);

        $filters = array_filter([
            'card_id' => $this->input('card_id'),
            'status'  => $this->input('status'),
        ]);

        $this->view('invoices/index', [
            'pageTitle' => 'Faturas',
            'invoices'  => $this->model->forUser($userId, $filters),
            'cards'     => (new Card())->forUser($userId),
            'filters'   => $filters,
        ]);
    }

    public function show(string $id)
    {
        $userId = $this->userId();
        $invoice = $this->model->belongsToUser((int) $id, $userId);

        if (!$invoice) {
            flash('error', 'Fatura não encontrada.');
            $this->redirect('invoices');
        }

        $card = (new Card())->find((int) $invoice['card_id']);

        $this->view('invoices/show', [
            'pageTitle' => 'Fatura de ' . monthName((int) $invoice['month']) . '/' . $invoice['year'],
            'invoice'   => $invoice,
            'card'      => $card,
            'items'     => $this->model->withItems((int) $id),
        ]);
    }

    public function markPaid(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $invoice = $this->model->belongsToUser((int) $id, $userId);

        if (!$invoice) {
            flash('error', 'Fatura não encontrada.');
            $this->redirect('invoices');
        }

        $this->model->markAsPaid((int) $id);
        flash('success', 'Fatura marcada como paga.');
        $this->redirect('invoices');
    }
}
