<?php

namespace Src\Application\DTOs\Factura;

readonly class ComprobanteDTO
{
    public function __construct(
        public string $version,
        public string $tipoDeComprobante,
        public string $exportacion,
        public string $formaPago,
        public string $metodoPago,
        public string $tipoCambio,
        public string $moneda,
        public string $lugarExpedicion,
        public string $serie,
        public string $folio,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            version: $data['version'],
            tipoDeComprobante: $data['tipoDeComprobante'],
            exportacion: $data['exportacion'],
            formaPago: $data['formaPago'],
            metodoPago: $data['metodoPago'],
            tipoCambio: $data['tipoCambio'],
            moneda: $data['moneda'],
            lugarExpedicion: $data['lugarExpedicion'],
            serie: $data['serie'],
            folio: $data['folio'],
        );
    }
}
