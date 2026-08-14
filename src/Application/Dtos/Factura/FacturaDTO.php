<?php

namespace Src\Application\Dtos\Factura;

use Src\Application\Dtos\Factura\ComprobanteDTO;
use Src\Application\Dtos\Factura\ConceptoDTO;
use Src\Application\Dtos\Factura\EmisorDTO;
use Src\Application\Dtos\Factura\ReceptorDTO;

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

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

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
