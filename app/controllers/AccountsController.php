<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\Transfer;

class AccountsController extends Controller
{
    private Account $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Account();
    }

    public function index()
    {
        $userId = $this->userId();
        $accounts = $this->model->forUser($userId);

        $this->view('accounts/index', [
            'pageTitle' => 'Contas',
            'accounts'  => $accounts,
            'total'     => $this->model->totalBalance($userId),
            'transfers' => (new Transfer())->forUser($userId),
        ]);
    }

    public function store()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('name', 'Nome')
            ->required('type', 'Tipo')
            ->in('type', ['corrente', 'poupanca', 'carteira', 'investimento'])
            ->numeric('balance');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('accounts');
        }

        $this->model->insert([
            'user_id' => $userId,
            'name'    => clean($data['name']),
            'bank'    => clean($data['bank'] ?? ''),
            'type'    => $data['type'],
            'balance' => parseMoneyBR($data['balance']),
            'color'   => $data['color'] ?: '#635BFF',
        ]);

        flash('success', 'Conta criada com sucesso.');
        $this->redirect('accounts');
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Conta não encontrada.');
            $this->redirect('accounts');
        }

        $data = $this->all();
        $validator = (new Validator($data))->required('name', 'Nome')->numeric('balance');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('accounts');
        }

        $this->model->update($id, [
            'name'      => clean($data['name']),
            'bank'      => clean($data['bank'] ?? ''),
            'type'      => $data['type'],
            'balance'   => parseMoneyBR($data['balance']),
            'color'     => $data['color'] ?: '#635BFF',
            'is_active' => isset($data['is_active']) ? 1 : 0,
        ]);

        flash('success', 'Conta atualizada com sucesso.');
        $this->redirect('accounts');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Conta não encontrada.');
            $this->redirect('accounts');
        }

        $this->model->delete($id);
        flash('success', 'Conta removida.');
        $this->redirect('accounts');
    }

    public function transfer()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('from_account_id', 'Conta de origem')
            ->required('to_account_id', 'Conta de destino')
            ->required('amount', 'Valor')
            ->numeric('amount')
            ->required('date', 'Data');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('accounts');
        }

        if ($data['from_account_id'] === $data['to_account_id']) {
            flash('error', 'Selecione contas diferentes para a transferência.');
            $this->redirect('accounts');
        }

        if (!$this->model->belongsToUser((int) $data['from_account_id'], $userId) ||
            !$this->model->belongsToUser((int) $data['to_account_id'], $userId)) {
            flash('error', 'Conta inválida.');
            $this->redirect('accounts');
        }

        (new Transfer())->createTransfer([
            'user_id'         => $userId,
            'from_account_id' => (int) $data['from_account_id'],
            'to_account_id'   => (int) $data['to_account_id'],
            'amount'          => parseMoneyBR($data['amount']),
            'date'            => $data['date'],
            'notes'           => clean($data['notes'] ?? ''),
        ]);

        flash('success', 'Transferência realizada com sucesso.');
        $this->redirect('accounts');
    }
}
