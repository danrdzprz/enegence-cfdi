<?php

namespace Src\Application\DTOs\Response;

class ValidCFDIResponseDTO
{
    public function __construct(
        public bool $valid,
        public string $message = '',
        public array $summary = [],
        public string $xml = ''
    ) {
    }
}
