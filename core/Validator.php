<?php

namespace Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, $value, string $message): void
    {
        if (empty($value) && $value !== '0') {
            $this->errors[$field][] = $message;
        }
    }

    public function email(string $field, $value, string $message): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = $message;
        }
    }

    public function min(string $field, $value, int $min, string $message): void
    {
        if (strlen((string)$value) < $min) {
            $this->errors[$field][] = $message;
        }
    }

    public function max(string $field, $value, int $max, string $message): void
    {
        if (strlen((string)$value) > $max) {
            $this->errors[$field][] = $message;
        }
    }

    public function confirmed(string $field, $value, $confirmation, string $message): void
    {
        if ($value !== $confirmation) {
            $this->errors[$field][] = $message;
        }
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
