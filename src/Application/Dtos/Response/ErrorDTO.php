<?php 

class ValidDTO
{
    public function __construct(
        public bool $valid,
        public array $errors = [],
        public array $summary = []
    ) {}
}