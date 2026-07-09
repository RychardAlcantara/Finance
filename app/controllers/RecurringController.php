<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\Category;
use App\Models\RecurringTransaction;

class RecurringController extends Controller
{
    private RecurringTransaction $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new RecurringTransaction();
    }

    public function index()
    {
        $userId = $this->userId();
        $this->model->generatePendingForUser($userId);

        $this->view('recurring/index', [
            'pageTitle'  => 'Despesas Fixas',
            'recurring'  => $this->model->forUser($userId),
            'categories' => (new Category())->forUser($userId),
            'accounts'   => (new Account())->forUser($userId, true),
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
            ->required('day_of_month', 'Dia do mês')
            ->required('start_date', 'Data de início')->date('start_date');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('recurring');
        }

        $this->model->insert([
            'user_id'        => $userId,
            'account_id'     => !empty($data['account_id']) ? (int) $data['account_id'] : null,
            'category_id'    => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            'type'           => $data['type'],
            'description'    => clean($data['description']),
            'amount'         => parseMoneyBR($data['amount']),
            'day_of_month'   => min(31, max(1, (int) $data['day_of_month'])),
            'payment_method' => $data['payment_method'] ?? null,
            'start_date'     => $data['start_date'],
            'end_date'       => $data['end_date'] ?: null,
            'notes'          => clean($data['notes'] ?? ''),
        ]);

        flash('success', 'Despesa/receita fixa cadastrada com sucesso.');
        $this->redirect('recurring');
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Registro não encontrado.');
            $this->redirect('recurring');
        }

        $data = $this->all();
        $validator = (new Validator($data))
            ->required('description', 'Descrição')
            ->required('amount', 'Valor')->numeric('amount')
            ->required('day_of_month', 'Dia do mês')
            ->required('start_date', 'Data de início')->date('start_date');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('recurring');
        }

        $this->model->update($id, [
            'account_id'     => !empty($data['account_id']) ? (int) $data['account_id'] : null,
            'category_id'    => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            'description'    => clean($data['description']),
            'amount'         => parseMoneyBR($data['amount']),
            'day_of_month'   => min(31, max(1, (int) $data['day_of_month'])),
            'payment_method' => $data['payment_method'] ?? null,
            'start_date'     => $data['start_date'],
            'end_date'       => $data['end_date'] ?: null,
            'notes'          => clean($data['notes'] ?? ''),
        ]);

        flash('success', 'Despesa/receita fixa atualizada com sucesso.');
        $this->redirect('recurring');
    }

    public function toggle(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;
        $rule = $this->model->belongsToUser($id, $userId);

        if (!$rule) {
            flash('error', 'Registro não encontrado.');
            $this->redirect('recurring');
        }

        $this->model->toggleActive($id, !$rule['is_active']);
        flash('success', $rule['is_active'] ? 'Recorrência pausada.' : 'Recorrência reativada.');
        $this->redirect('recurring');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Registro não encontrado.');
            $this->redirect('recurring');
        }

        $this->model->delete($id);
        flash('success', 'Despesa/receita fixa removida. Os lançamentos já gerados foram mantidos no histórico.');
        $this->redirect('recurring');
    }
}
