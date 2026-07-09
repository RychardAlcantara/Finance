<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;

class TransactionsController extends Controller
{
    private Transaction $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Transaction();
    }

    public function index()
    {
        $userId = $this->userId();
        (new RecurringTransaction())->generatePendingForUser($userId);

        $filters = [
            'type'        => $this->input('type'),
            'category_id' => $this->input('category_id'),
            'account_id'  => $this->input('account_id'),
            'date_from'   => $this->input('date_from'),
            'date_to'     => $this->input('date_to'),
            'q'           => $this->input('q'),
        ];

        $this->view('transactions/index', [
            'pageTitle'   => 'Receitas & Despesas',
            'transactions'=> $this->model->search($userId, array_filter($filters)),
            'categories'  => (new Category())->forUser($userId),
            'accounts'    => (new Account())->forUser($userId),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        $userId = $this->userId();

        $this->view('transactions/form', [
            'pageTitle'  => 'Novo lançamento',
            'categories' => (new Category())->forUser($userId),
            'accounts'   => (new Account())->forUser($userId, true),
            'transaction'=> null,
        ]);
    }

    public function store()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('type', 'Tipo')->in('type', ['receita', 'despesa'])
            ->required('description', 'Descrição')
            ->required('amount', 'Valor')->numeric('amount')
            ->required('date', 'Data')->date('date');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('transactions/create');
        }

        $amount = parseMoneyBR($data['amount']);
        $installments = (int) ($data['installments_total'] ?? 1);
        $receiptPath = $this->handleUpload();
        $accountId = !empty($data['account_id']) ? (int) $data['account_id'] : null;

        if ($data['type'] === 'despesa' && $installments > 1) {
            // Apenas a 1ª parcela nasce como paga; o saldo só reflete o que já foi de fato debitado.
            $firstAmount = $this->model->createInstallments([
                'user_id'            => $userId,
                'account_id'         => $accountId,
                'category_id'        => ($data['category_id'] ?? null) ?: null,
                'type'               => $data['type'],
                'description'        => clean($data['description']),
                'amount'             => $amount,
                'date'               => $data['date'],
                'payment_method'     => $data['payment_method'] ?? null,
                'installments_total' => $installments,
                'notes'              => clean($data['notes'] ?? ''),
            ]);

            if ($accountId) {
                (new Account())->adjustBalance($accountId, -1 * $firstAmount);
            }
        } else {
            $isPaid = isset($data['is_paid']);

            $this->model->insert([
                'user_id'        => $userId,
                'account_id'     => $accountId,
                'category_id'    => ($data['category_id'] ?? null) ?: null,
                'type'           => $data['type'],
                'description'    => clean($data['description']),
                'amount'         => $amount,
                'date'           => $data['date'],
                'payment_method' => $data['payment_method'] ?? null,
                'is_paid'        => $isPaid ? 1 : 0,
                'receipt_path'   => $receiptPath,
                'notes'          => clean($data['notes'] ?? ''),
            ]);

            if ($accountId && $isPaid) {
                $signal = $data['type'] === 'receita' ? 1 : -1;
                (new Account())->adjustBalance($accountId, $signal * $amount);
            }
        }

        flash('success', 'Lançamento cadastrado com sucesso.');
        $this->redirect('transactions');
    }

    public function edit(string $id)
    {
        $userId = $this->userId();
        $transaction = $this->model->belongsToUser((int) $id, $userId);

        if (!$transaction) {
            flash('error', 'Lançamento não encontrado.');
            $this->redirect('transactions');
        }

        $this->view('transactions/form', [
            'pageTitle'   => 'Editar lançamento',
            'categories'  => (new Category())->forUser($userId),
            'accounts'    => (new Account())->forUser($userId, true),
            'transaction' => $transaction,
        ]);
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;
        $transaction = $this->model->belongsToUser($id, $userId);

        if (!$transaction) {
            flash('error', 'Lançamento não encontrado.');
            $this->redirect('transactions');
        }

        $data = $this->all();
        $validator = (new Validator($data))
            ->required('description', 'Descrição')
            ->required('amount', 'Valor')->numeric('amount')
            ->required('date', 'Data')->date('date');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('transactions/edit/' . $id);
        }

        $amount = parseMoneyBR($data['amount']);
        $accountId = !empty($data['account_id']) ? (int) $data['account_id'] : null;
        $isPaid = isset($data['is_paid']);
        $accountModel = new Account();

        // Reverte o efeito no saldo da conta anterior (se o lançamento já estava pago) antes de aplicar o novo estado.
        if ($transaction['account_id'] && $transaction['is_paid']) {
            $oldSignal = $transaction['type'] === 'receita' ? -1 : 1;
            $accountModel->adjustBalance((int) $transaction['account_id'], $oldSignal * (float) $transaction['amount']);
        }

        $receiptPath = $this->handleUpload() ?? $transaction['receipt_path'];

        $this->model->update($id, [
            'account_id'     => $accountId,
            'category_id'    => ($data['category_id'] ?? null) ?: null,
            'description'    => clean($data['description']),
            'amount'         => $amount,
            'date'           => $data['date'],
            'payment_method' => $data['payment_method'] ?? null,
            'is_paid'        => $isPaid ? 1 : 0,
            'receipt_path'   => $receiptPath,
            'notes'          => clean($data['notes'] ?? ''),
        ]);

        if ($accountId && $isPaid) {
            $newSignal = $transaction['type'] === 'receita' ? 1 : -1;
            $accountModel->adjustBalance($accountId, $newSignal * $amount);
        }

        flash('success', 'Lançamento atualizado com sucesso.');
        $this->redirect('transactions');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;
        $transaction = $this->model->belongsToUser($id, $userId);

        if (!$transaction) {
            flash('error', 'Lançamento não encontrado.');
            $this->redirect('transactions');
        }

        if ($transaction['account_id'] && $transaction['is_paid']) {
            $signal = $transaction['type'] === 'receita' ? -1 : 1;
            (new Account())->adjustBalance((int) $transaction['account_id'], $signal * (float) $transaction['amount']);
        }

        if ($transaction['receipt_path'] && is_file(UPLOADS_PATH . '/receipts/' . $transaction['receipt_path'])) {
            @unlink(UPLOADS_PATH . '/receipts/' . $transaction['receipt_path']);
        }

        $this->model->delete($id);
        flash('success', 'Lançamento excluído.');
        $this->redirect('transactions');
    }

    public function markPaid(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;
        $transaction = $this->model->belongsToUser($id, $userId);

        if ($transaction && !$transaction['is_paid']) {
            $this->model->update($id, ['is_paid' => 1]);

            if ($transaction['account_id']) {
                $signal = $transaction['type'] === 'receita' ? 1 : -1;
                (new Account())->adjustBalance((int) $transaction['account_id'], $signal * (float) $transaction['amount']);
            }

            flash('success', 'Lançamento marcado como pago/recebido.');
        }

        $this->back();
    }

    private function handleUpload(): ?string
    {
        if (empty($_FILES['receipt']) || $_FILES['receipt']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['receipt'];

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_SIZE) {
            flash('error', 'Não foi possível enviar o comprovante (arquivo inválido ou muito grande).');
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_UPLOAD_TYPES, true)) {
            flash('error', 'Tipo de arquivo não permitido para comprovante.');
            return null;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], UPLOADS_PATH . '/receipts/' . $filename);

        return $filename;
    }
}
