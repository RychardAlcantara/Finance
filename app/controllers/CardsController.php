<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Card;
use App\Models\CardPurchase;
use App\Models\Category;

class CardsController extends Controller
{
    private Card $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Card();
    }

    public function index()
    {
        $userId = $this->userId();
        $cards = $this->model->forUser($userId);

        $cardsWithLimit = array_map(function ($card) {
            $card['available_limit'] = $this->model->availableLimit($card);
            $card['used_limit'] = $this->model->usedLimit((int) $card['id']);
            $card['used_percent'] = (float) $card['credit_limit'] > 0
                ? min(100, round($card['used_limit'] / (float) $card['credit_limit'] * 100, 1))
                : 0;
            return $card;
        }, $cards);

        $this->view('cards/index', [
            'pageTitle' => 'Cartões de crédito',
            'cards'     => $cardsWithLimit,
            'purchases' => (new CardPurchase())->forUser($userId),
            'categories'=> (new Category())->forUser($userId, 'despesa'),
        ]);
    }

    public function store()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('name', 'Nome do cartão')
            ->required('credit_limit', 'Limite')->numeric('credit_limit')
            ->required('closing_day', 'Dia de fechamento')
            ->required('due_day', 'Dia de vencimento');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('cards');
        }

        $this->model->insert([
            'user_id'      => $userId,
            'name'         => clean($data['name']),
            'bank'         => clean($data['bank'] ?? ''),
            'brand'        => $data['brand'] ?? 'outro',
            'color'        => $data['color'] ?: '#111827',
            'credit_limit' => parseMoneyBR($data['credit_limit']),
            'closing_day'  => min(31, max(1, (int) $data['closing_day'])),
            'due_day'      => min(31, max(1, (int) $data['due_day'])),
            'status'       => 'ativo',
        ]);

        flash('success', 'Cartão cadastrado com sucesso.');
        $this->redirect('cards');
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Cartão não encontrado.');
            $this->redirect('cards');
        }

        $data = $this->all();
        $validator = (new Validator($data))->required('name', 'Nome')->numeric('credit_limit');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('cards');
        }

        $this->model->update($id, [
            'name'         => clean($data['name']),
            'bank'         => clean($data['bank'] ?? ''),
            'brand'        => $data['brand'] ?? 'outro',
            'color'        => $data['color'] ?: '#111827',
            'credit_limit' => parseMoneyBR($data['credit_limit']),
            'closing_day'  => min(31, max(1, (int) $data['closing_day'])),
            'due_day'      => min(31, max(1, (int) $data['due_day'])),
            'status'       => $data['status'] ?? 'ativo',
        ]);

        flash('success', 'Cartão atualizado com sucesso.');
        $this->redirect('cards');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Cartão não encontrado.');
            $this->redirect('cards');
        }

        $this->model->delete($id);
        flash('success', 'Cartão removido.');
        $this->redirect('cards');
    }

    public function purchase()
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $data = $this->all();

        $validator = (new Validator($data))
            ->required('card_id', 'Cartão')
            ->required('description', 'Descrição')
            ->required('amount', 'Valor')->numeric('amount')
            ->required('purchase_date', 'Data da compra')->date('purchase_date')
            ->required('installments_total', 'Número de parcelas');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('cards');
        }

        $card = $this->model->belongsToUser((int) $data['card_id'], $userId);
        if (!$card) {
            flash('error', 'Cartão inválido.');
            $this->redirect('cards');
        }

        $amount = parseMoneyBR($data['amount']);
        $installments = max(1, (int) $data['installments_total']);

        $available = $this->model->availableLimit($card);
        if ($amount > $available) {
            flash('error', 'Limite disponível insuficiente para esta compra (' . formatMoney($available) . ').');
            $this->redirect('cards');
        }

        (new CardPurchase())->createWithInstallments([
            'user_id'            => $userId,
            'card_id'            => $data['card_id'],
            'category_id'        => ($data['category_id'] ?? null) ?: null,
            'description'        => clean($data['description']),
            'amount'             => $amount,
            'purchase_date'      => $data['purchase_date'],
            'installments_total' => $installments,
            'notes'              => clean($data['notes'] ?? ''),
        ], $card);

        flash('success', 'Compra registrada e parcelas geradas com sucesso.');
        $this->redirect('cards');
    }

    public function deletePurchase(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $purchaseModel = new CardPurchase();
        $purchase = $purchaseModel->belongsToUser((int) $id, $userId);

        if (!$purchase) {
            flash('error', 'Compra não encontrada.');
            $this->redirect('cards');
        }

        $purchaseModel->deleteWithInstallments((int) $id);
        flash('success', 'Compra removida e faturas ajustadas.');
        $this->redirect('cards');
    }
}
