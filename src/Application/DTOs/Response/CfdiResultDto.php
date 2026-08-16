<?php

namespace Src\Application\DTOs\Response;

readonly class CfdiResultDTO
{
    /**
     * @param array{
     *     conceptos: array<int, array{
     *         descripcion: string,
     *         cantidad: string,
     *         valor_unitario: string,
     *         importe: string,
     *         base_impuestos: string,
     *         iva: string,
     *         total: string
     *     }>,
     *     subtotal: string,
     *     total_impuestos_trasladados: string,
     *     total_cfdi: string
     * } $summary
     */
    public function __construct(
        public string $xml,
        public array $summary
    ) {}
}