<?php

namespace Src\Application\DTOs\Factura;

readonly class ReceptorDTO
{
    public function __construct(
        public string $rfc,
        public string $nombre,
        public string $regimenFiscalReceptor,
        public string $domicilioFiscalReceptor,
        public string $usoCFDI,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rfc: $data['rfc'],
            nombre: $data['nombre'],
            regimenFiscalReceptor: $data['regimenFiscalReceptor'],
            domicilioFiscalReceptor: $data['domicilioFiscalReceptor'],
            usoCFDI: $data['usoCFDI'],
        );
    }
}
