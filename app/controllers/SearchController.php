<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Account;
use App\Models\CardPurchase;
use App\Models\Category;
use App\Models\Transaction;

class SearchController extends Controller
{
    public function __construct()
    {
        AuthMiddleware::handle();
    }

    public function index()
    {
        $userId = $this->userId();
        $q = trim((string) $this->input('q', ''));

        $filters = array_filter([
            'q'           => $q,
            'type'        => $this->input('type'),
            'category_id' => $this->input('category_id'),
            'account_id'  => $this->input('account_id'),
            'date_from'   => $this->input('date_from'),
            'date_to'     => $this->input('date_to'),
        ]);

        $transactions = $q !== '' || count($filters) > 0 ? (new Transaction())->search($userId, $filters) : [];
        $purchases = $q !== '' ? (new CardPurchase())->search($userId, $q) : [];

        $this->view('search/index', [
            'pageTitle'    => 'Pesquisar',
            'q'            => $q,
            'filters'      => $filters,
            'transactions' => $transactions,
            'purchases'    => $purchases,
            'categories'   => (new Category())->forUser($userId),
            'accounts'     => (new Account())->forUser($userId),
        ]);
    }
}
