<?php

namespace App\Core;

use PDO;

/**
 * Model base: fornece acesso ao PDO e helpers genéricos de consulta.
 * Os models filhos definem a propriedade $table.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function query(string $sql, array $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function find(int $id)
    {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1", [$id]);
        return $stmt->fetch() ?: null;
    }

    public function all(array $where = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $col => $val) {
                $conditions[] = "$col = ?";
                $params[] = $val;
            }
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY $orderBy";

        return $this->query($sql, $params)->fetchAll();
    }

    public function insert(array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO {$this->table} (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        $this->query($sql, array_values($data));

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $columns = array_keys($data);
        $set = implode(',', array_map(fn($c) => "$c = ?", $columns));

        $params = array_values($data);
        $params[] = $id;

        $sql = "UPDATE {$this->table} SET $set WHERE id = ?";
        return $this->query($sql, $params)->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        return $this->query("DELETE FROM {$this->table} WHERE id = ?", [$id])->rowCount() > 0;
    }
}
