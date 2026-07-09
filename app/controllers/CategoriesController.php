<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Middleware\AuthMiddleware;
use App\Models\Category;

class CategoriesController extends Controller
{
    private Category $model;

    public function __construct()
    {
        AuthMiddleware::handle();
        $this->model = new Category();
    }

    public function index()
    {
        $userId = $this->userId();

        $this->view('categories/index', [
            'pageTitle'  => 'Categorias',
            'despesas'   => $this->model->forUser($userId, 'despesa'),
            'receitas'   => $this->model->forUser($userId, 'receita'),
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
            ->in('type', ['receita', 'despesa']);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('categories');
        }

        $this->model->insert([
            'user_id' => $userId,
            'name'    => clean($data['name']),
            'type'    => $data['type'],
            'icon'    => $data['icon'] ?: 'fa-tag',
            'color'   => $data['color'] ?: '#635BFF',
        ]);

        flash('success', 'Categoria criada com sucesso.');
        $this->redirect('categories');
    }

    public function update(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Categoria não encontrada.');
            $this->redirect('categories');
        }

        $data = $this->all();
        $validator = (new Validator($data))->required('name', 'Nome');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            $this->redirect('categories');
        }

        $this->model->update($id, [
            'name'  => clean($data['name']),
            'icon'  => $data['icon'] ?: 'fa-tag',
            'color' => $data['color'] ?: '#635BFF',
        ]);

        flash('success', 'Categoria atualizada com sucesso.');
        $this->redirect('categories');
    }

    public function delete(string $id)
    {
        $this->verifyCsrf();
        $userId = $this->userId();
        $id = (int) $id;

        if (!$this->model->belongsToUser($id, $userId)) {
            flash('error', 'Categoria não encontrada.');
            $this->redirect('categories');
        }

        $this->model->delete($id);
        flash('success', 'Categoria excluída.');
        $this->redirect('categories');
    }
}
