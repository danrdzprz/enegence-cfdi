<?php

namespace Src\Application\Services;

use Src\PAC\Domain\Contracts\PACCfdiContract;
use Src\PAC\Application\DTOs\Create\CfdiDto as CreateCfdiBillDto;
use Src\PAC\Application\DTOs\Result\CfdiDTO as ResultCfdiDTO;
use DOMDocument;

final class CreateSATCFDIService
{
    public function __construct(
        private readonly PACCfdiContract $cfdiRepository,
    ) {
    }

    public function execute(string $xml): array
    {

        $dom = new DOMDocument();

        $dom->loadXML($xml);

        $items = [];

        foreach ($dom->getElementsByTagName('Concepto') as $concepto) {
            $taxes = [];
            foreach ($concepto->getElementsByTagName('Traslado') as $traslado) {
                $taxes[] = [
                    'TaxType' => $traslado->getAttribute('Impuesto'),
                    'Rate' => (float) $traslado->getAttribute('TasaOCuota'),
                    'Amount' => (float) $traslado->getAttribute('Importe'),
                ];
            }
            $items[] = [
                'IdProduct' => $concepto->getAttribute('ClaveProdServ'),
                'Description' => $concepto->getAttribute('Descripcion'),
                'ProductCode' => $concepto->getAttribute('NoIdentificacion'),
                'UnitCode' => $concepto->getAttribute('ClaveUnidad'),
                'TaxObject' => $concepto->getAttribute('ObjetoImp'),
                'Quantity' => (float) $concepto->getAttribute('Cantidad'),
                'UnitPrice' => (float) $concepto->getAttribute('ValorUnitario'),
                'Subtotal' => (float) $concepto->getAttribute('Importe'),
                'Discount' => (float) $concepto->getAttribute('Descuento') ?: null,
                'Total' => (float) $concepto->getAttribute('Importe') - ((float) $concepto->getAttribute('Descuento') ?: 0),
                'Taxes' => $taxes,
            ];
        }

        $cfdiData = CreateCfdiBillDto::create([
            'Folio' => $dom->getElementsByTagName('Folio')->item(0)->nodeValue,
            'Issuer' => [
                'Rfc' => $dom->getElementsByTagName('Emisor')->item(0)->getAttribute('Rfc'),
                'Name' => $dom->getElementsByTagName('Emisor')->item(0)->getAttribute('Nombre'),
            ],
            'ExpeditionPlace' => $dom->getElementsByTagName('LugarExpedicion')->item(0)->nodeValue,
            'Receiver' => [
                'Rfc' => $dom->getElementsByTagName('Receptor')->item(0)->getAttribute('Rfc'),
                'Name' => $dom->getElementsByTagName('Receptor')->item(0)->getAttribute('Nombre'),
            ],
            'PaymentForm' => $dom->getElementsByTagName('FormaPago')->item(0)->nodeValue,
            'PaymentMethod' => $dom->getElementsByTagName('MetodoPago')->item(0)->nodeValue,
            'CfdiType' => $dom->getElementsByTagName('TipoDeComprobante')->item(0)->nodeValue,
            'Currency' => $dom->getElementsByTagName('Moneda')->item(0)->nodeValue,
            'Date' => $dom->getElementsByTagName('Fecha')->item(0)->nodeValue,
            'Total' => $dom->getElementsByTagName('Total')->item(0)->nodeValue,
            'Observations' => null,
            'Items' => $items,
        ]);

        $result = $this->cfdiRepository->createCfdi($cfdiData);

        return $result;
    }
}
