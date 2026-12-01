<?php

namespace DonorNexa\Core;

use DonorNexa\Exceptions\ValidationException;

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if ($value === null || trim((string) $value) === '') {
            $this->errors[$field] = "$label is required.";
        }

        return $this;
    }

    public function email(string $field, mixed $value, string $label = 'Email'): self
    {
        if (
            $value !== null && $value !== ''
            && !filter_var($value, FILTER_VALIDATE_EMAIL)
        ) {
            $this->errors[$field] = "$label must be a valid email address.";
        }

        return $this;
    }

    public function minLength(
        string $field,
        mixed $value,
        int $length,
        string $label
    ): self {
        if ($value !== null && mb_strlen((string) $value) < $length) {
            $this->errors[$field] = "$label must be at least $length characters.";
        }

        return $this;
    }

    public function maxLength(
        string $field,
        mixed $value,
        int $length,
        string $label
    ): self {
        if ($value !== null && mb_strlen((string) $value) > $length) {
            $this->errors[$field] = "$label cannot exceed $length characters.";
        }

        return $this;
    }

    public function numeric(string $field, mixed $value, string $label): self
    {
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            $this->errors[$field] = "$label must be numeric.";
        }

        return $this;
    }

    public function matches(
        string $field,
        mixed $value,
        mixed $comparison,
        string $label
    ): self {
        if ($value !== $comparison) {
            $this->errors[$field] = "$label does not match.";
        }

        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function throwIfFails(): void
    {
        if ($this->fails()) {
            throw new ValidationException($this->errors);
        }
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return reset($this->errors) ?: null;
    }
}