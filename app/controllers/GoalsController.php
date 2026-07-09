<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Goal;

class GoalsController extends Controller
{
    private Goal $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Goal();
    }

    public function index()
    {
        $userId = $this->userId();
        $goals = $this->model->forUser($userId);

        $goals = array_map(function ($goal) {
            $goal['progress'] = $this->model->progress($goal);
            return $goal;
        }, $goals);

        $this->view('goals/index', [
            'pageTitle' => 'Metas financeiras',
            'goals'     => $goals,
        ]);
    }

    public function store()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('name', 'Nome da meta')
            ->required('target_amount', 'Valor alvo')->numeric('target_amount');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('goals');
        }

        $this->model->insert([
            'user_id'        => $userId,
            'name'           => clean($data['name']),
            'icon'           => $data['icon'] ?: 'fa-bullseye',
            'color'          => $data['color'] ?: '#635BFF',
            'target_amount'  => parseMoneyBR($data['target_amount']),
            'current_amount' => parseMoneyBR($data['current_amount'] ?? 0),
            'target_date'    => $data['target_date'] ?: null,
        ]);

        flash('success', 'Meta criada com sucesso.');
        $this->redirect('goals');
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Meta não encontrada.');
            $this->redirect('goals');
        }

        $data = $this->all();
        $validator = (new Validator($data))->required('name', 'Nome')->numeric('target_amount');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('goals');
        }

        $this->model->update($id, [
            'name'          => clean($data['name']),
            'icon'          => $data['icon'] ?: 'fa-bullseye',
            'color'         => $data['color'] ?: '#635BFF',
            'target_amount' => parseMoneyBR($data['target_amount']),
            'target_date'   => $data['target_date'] ?: null,
        ]);

        flash('success', 'Meta atualizada com sucesso.');
        $this->redirect('goals');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Meta não encontrada.');
            $this->redirect('goals');
        }

        $this->model->delete($id);
        flash('success', 'Meta removida.');
        $this->redirect('goals');
    }

    public function deposit(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Meta não encontrada.');
            $this->redirect('goals');
        }

        $data = $this->all();
        $validator = (new Validator($data))->required('amount', 'Valor')->numeric('amount');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('goals');
        }

        $this->model->addDeposit($id, parseMoneyBR($data['amount']), $data['date'] ?? date('Y-m-d'));

        flash('success', 'Aporte registrado com sucesso!');
        $this->redirect('goals');
    }
}
