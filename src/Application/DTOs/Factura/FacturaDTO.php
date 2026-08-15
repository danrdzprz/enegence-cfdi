<?php

namespace Src\Application\DTOs\Factura;

use Src\Application\DTOs\Factura\ComprobanteDTO;
use Src\Application\DTOs\Factura\ConceptoDTO;
use Src\Application\DTOs\Factura\EmisorDTO;
use Src\Application\DTOs\Factura\ReceptorDTO;

readonly class FacturaDTO
{
    /**
     * @param ConceptoDTO[] $conceptos
     */
    public function __construct(
        public ComprobanteDTO $comprobante,
        public EmisorDTO $emisor,
        public ReceptorDTO $receptor,
        public array $conceptos,
    ) {
    }

    public static function fromArray(array $data): self
    {

        return new self(
            comprobante: ComprobanteDTO::fromArray($data['comprobante']),
            emisor: EmisorDTO::fromArray($data['emisor']),
            receptor: ReceptorDTO::fromArray($data['receptor']),
            conceptos: array_map(
                fn(array $concepto) => ConceptoDTO::fromArray($concepto),
                $data['conceptos'] ?? []
            ),
        );
    }
}
