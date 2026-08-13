<?php

declare(strict_types=1);

namespace App\Application\Ports;

interface InvoiceValidatorPort
{
    public function validate(array $payload): array;
}
