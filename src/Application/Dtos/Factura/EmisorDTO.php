<?php

namespace Src\Application\DTOs\Factura;

readonly class EmisorDTO
{
    public function __construct(
        public string $rfc,
        public string $nombre,
        public string $regimenFiscal,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rfc: $data['rfc'],
            nombre: $data['nombre'],
            regimenFiscal: $data['regimenFiscal'],
        );
    }
}
