<?php

namespace DonorNexa\Exceptions;

class ValidationException extends AppException
{
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct('Please correct the highlighted fields.');
        $this->errors = $errors;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
