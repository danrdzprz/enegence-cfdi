<?php

namespace Src\Application\DTOs\Response;

class InvalidCFDIResponseDTO
{
    public function __construct(
        public bool $valid,
        public array $errors = [],
        public array $summary = []
    ) {
    }
}
