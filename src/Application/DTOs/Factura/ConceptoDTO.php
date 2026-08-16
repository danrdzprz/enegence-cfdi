<?php

namespace Src\Application\DTOs\Factura;

readonly class ConceptoDTO
{
    public function __construct(
        public string $cantidad,
        public string $claveUnidad,
        public string $unidad,
        public string $valorUnitario,
        public string $claveProdServ,
        public string $descripcion,
        public string $objetoImp,
        public ?string $iva,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            cantidad: (string) $data['cantidad'],
            claveUnidad: $data['claveUnidad'],
            unidad: $data['unidad'],
            valorUnitario: (string) $data['valorUnitario'],
            claveProdServ: $data['claveProdServ'],
            descripcion: $data['descripcion'],
            objetoImp: $data['objetoImp'],
            iva: isset($data['iva']) ? (string) $data['iva'] : null
        );
    }
}
