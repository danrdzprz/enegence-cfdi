<?php

namespace Src\Application\DTOs\Factura;

readonly class ConceptoDTO
{
    public function __construct(
        public float $cantidad,
        public string $claveUnidad,
        public string $unidad,
        public float $valorUnitario,
        public string $claveProdServ,
        public string $descripcion,
        public string $objetoImp,
        public ?float $iva,
        public ?float $ivaRetenido,
        public ?float $isrRetenido,
        public ?float $ieps,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            cantidad: (float) $data['cantidad'],
            claveUnidad: $data['claveUnidad'],
            unidad: $data['unidad'],
            valorUnitario: (float) $data['valorUnitario'],
            claveProdServ: $data['claveProdServ'],
            descripcion: $data['descripcion'],
            objetoImp: $data['objetoImp'],
            iva: isset($data['iva']) ? (float) $data['iva'] : null,
            ivaRetenido: isset($data['ivaRetenido']) ? (float) $data['ivaRetenido'] : null,
            isrRetenido: isset($data['isrRetenido']) ? (float) $data['isrRetenido'] : null,
            ieps: isset($data['ieps']) ? (float) $data['ieps'] : null,
        );
    }
}
