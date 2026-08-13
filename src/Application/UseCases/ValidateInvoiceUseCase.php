<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\Ports\InvoiceValidatorPort;

final class ValidateInvoiceUseCase
{
    public function __construct(
        private readonly InvoiceValidatorPort $validator
    ) {
    }

    public function execute(array $payload): array
    {
        return $this->validator->validate($payload);
    }
}
