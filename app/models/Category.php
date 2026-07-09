<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    private const DEFAULTS_EXPENSE = [
        ['Alimentação', 'fa-utensils', '#F59E0B'],
        ['Mercado', 'fa-cart-shopping', '#10B981'],
        ['Lazer', 'fa-champagne-glasses', '#8B5CF6'],
        ['Educação', 'fa-graduation-cap', '#3B82F6'],
        ['Moradia', 'fa-house', '#EF4444'],
        ['Internet', 'fa-wifi', '#06B6D4'],
        ['Telefone', 'fa-mobile-screen', '#6366F1'],
        ['Saúde', 'fa-heart-pulse', '#EC4899'],
        ['Farmácia', 'fa-prescription-bottle-medical', '#F43F5E'],
        ['Carro', 'fa-car', '#64748B'],
        ['Combustível', 'fa-gas-pump', '#EA580C'],
        ['Seguro', 'fa-shield-halved', '#0EA5E9'],
        ['Investimentos', 'fa-chart-line', '#22C55E'],
        ['Outros', 'fa-ellipsis', '#94A3B8'],
    ];

    private const DEFAULTS_INCOME = [
        ['Salário', 'fa-money-check-dollar', '#10B981'],
        ['Freelance', 'fa-laptop-code', '#3B82F6'],
        ['Investimentos', 'fa-chart-line', '#22C55E'],
        ['Presente', 'fa-gift', '#EC4899'],
        ['Outros', 'fa-ellipsis', '#94A3B8'],
    ];

    public function seedDefaults(int $userId): void
    {
        foreach (self::DEFAULTS_EXPENSE as [$name, $icon, $color]) {
            $this->insert(['user_id' => $userId, 'name' => $name, 'type' => 'despesa', 'icon' => $icon, 'color' => $color, 'is_default' => 1]);
        }
        foreach (self::DEFAULTS_INCOME as [$name, $icon, $color]) {
            $this->insert(['user_id' => $userId, 'name' => $name, 'type' => 'receita', 'icon' => $icon, 'color' => $color, 'is_default' => 1]);
        }
    }

    public function forUser(int $userId, ?string $type = null): array
    {
        $sql = 'SELECT * FROM categories WHERE user_id = ?';
        $params = [$userId];

        if ($type) {
            $sql .= ' AND type = ?';
            $params[] = $type;
        }

        $sql .= ' ORDER BY name ASC';

        return $this->query($sql, $params)->fetchAll();
    }

    public function belongsToUser(int $id, int $userId): bool
    {
        $stmt = $this->query('SELECT id FROM categories WHERE id = ? AND user_id = ? LIMIT 1', [$id, $userId]);
        return (bool) $stmt->fetch();
    }
}
