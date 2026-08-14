<?php

namespace Src\Application\Dtos;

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
