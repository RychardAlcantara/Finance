<?php

namespace App\Core;

/**
 * Validador simples de formulários (backend).
 * Uso: (new Validator($_POST))->required('email')->email('email')->min('senha', 8)->fails()
 */
class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    private function value(string $field)
    {
        return $this->data[$field] ?? null;
    }

    public function required(string $field, ?string $label = null): self
    {
        $value = $this->value($field);
        if ($value === null || trim((string) $value) === '') {
            $this->errors[$field][] = ($label ?? $field) . ' é obrigatório.';
        }
        return $this;
    }

    public function email(string $field): self
    {
        $value = $this->value($field);
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'E-mail inválido.';
        }
        return $this;
    }

    public function min(string $field, int $length): self
    {
        $value = $this->value($field);
        if ($value !== null && mb_strlen((string) $value) < $length) {
            $this->errors[$field][] = "Deve ter no mínimo $length caracteres.";
        }
        return $this;
    }

    public function max(string $field, int $length): self
    {
        $value = $this->value($field);
        if ($value !== null && mb_strlen((string) $value) > $length) {
            $this->errors[$field][] = "Deve ter no máximo $length caracteres.";
        }
        return $this;
    }

    public function numeric(string $field): self
    {
        $value = $this->value($field);
        $normalized = $value !== null && strpos($value, ',') !== false
            ? str_replace(',', '.', str_replace('.', '', $value))
            : $value;
        if ($value !== null && $value !== '' && !is_numeric($normalized)) {
            $this->errors[$field][] = 'Deve ser um valor numérico.';
        }
        return $this;
    }

    public function matches(string $field, string $otherField, string $message = 'Os valores não coincidem.'): self
    {
        if ($this->value($field) !== $this->value($otherField)) {
            $this->errors[$field][] = $message;
        }
        return $this;
    }

    public function date(string $field): self
    {
        $value = $this->value($field);
        if ($value) {
            $d = \DateTime::createFromFormat('Y-m-d', $value);
            if (!$d || $d->format('Y-m-d') !== $value) {
                $this->errors[$field][] = 'Data inválida.';
            }
        }
        return $this;
    }

    public function in(string $field, array $allowed): self
    {
        $value = $this->value($field);
        if ($value !== null && $value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field][] = 'Valor inválido.';
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0];
        }
        return null;
    }
}
