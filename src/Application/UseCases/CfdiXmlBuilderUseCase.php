<?php

namespace Src\Application\UseCases;

use Src\Application\DTOs\Factura\FacturaDto;
use Src\Application\DTOs\Factura\ConceptoDto;
use DOMDocument;
use DOMElement;
use Src\Application\UseCases\Cfdi\CfdiFaker;

class CfdiXmlBuilderUseCase
{
    private DOMDocument $xml;
    private DOMElement $comprobanteNode;

    private CfdiFaker $cfdiFaker;

    public function __construct()
    {
        $this->xml = new DOMDocument('1.0', 'UTF-8');
        $this->xml->formatOutput = true;

        $this->cfdiFaker = new CfdiFaker();
    }

    public function build(FacturaDto $factura): array
    {
        // 1. Cálculos de importes e IVA
        $subTotal = 0.0;
        $totalIva = 0.0;

        foreach ($factura->conceptos as $concepto) {
            $importeConcepto = $concepto->cantidad * $concepto->valorUnitario;
            $subTotal += $importeConcepto;
            $totalIva += $importeConcepto * $concepto->iva;
        }

        $total = $subTotal + $totalIva;

        // 2. Nodo Raíz: cfdi:Comprobante
        $this->comprobanteNode = $this->xml->createElementNS(
            'http://www.sat.gob.mx/cfd/4',
            'cfdi:Comprobante'
        );
        $this->xml->appendChild($this->comprobanteNode);

        // Namespaces adicionales
        $this->comprobanteNode->setAttributeNS(
            'http://www.w3.org/2000/xmlns/',
            'xmlns:xsi',
            'http://www.w3.org/2001/XMLSchema-instance'
        );
        $this->comprobanteNode->setAttribute(
            'xsi:schemaLocation',
            'http://www.sat.gob.mx/cfd/4 http://www.sat.gob.mx/sitio_internet/cfd/4/cfdv40.xsd'
        );

        // NoCertificado → número de serie de tu CSD.
        $noCertificado = $this->cfdiFaker->generateFakeCertificateNumber();
        // Certificado → certificado público .cer, convertido a Base64.
        $certificado = $this->cfdiFaker->generateFakeCertificate();
        // Sello → firma de la cadena original utilizando tu .key y contraseña.
        $sello = $this->cfdiFaker->generateFakeSeal();
        // Atributos de Comprobante
        $this->setAttributes($this->comprobanteNode, [
            'Version'           => $factura->comprobante->version,
            'Serie'             => $factura->comprobante->serie,
            'Folio'             => $factura->comprobante->folio,
            'Fecha'             => date('Y-m-d\TH:i:s'),
            'FormaPago'         => $factura->comprobante->formaPago,
            'SubTotal'          => $this->formatAmount($subTotal),
            'Moneda'            => $factura->comprobante->moneda,
            'TipoCambio'        => $factura->comprobante->tipoCambio,
            'Total'             => $this->formatAmount($total),
            'TipoDeComprobante' => $factura->comprobante->tipoDeComprobante,
            'MetodoPago'        => $factura->comprobante->metodoPago,
            'LugarExpedicion'   => $factura->comprobante->lugarExpedicion,
            'Exportacion'       => $factura->comprobante->exportacion,
            'Sello'             => $sello,
            'NoCertificado'     => $noCertificado,
            'Certificado'       => $certificado,
        ]);

        // 3. Nodo Emisor
        $emisorNode = $this->xml->createElement('cfdi:Emisor');
        $this->setAttributes($emisorNode, [
            'Rfc'           => $factura->emisor->rfc,
            'Nombre'        => $factura->emisor->nombre,
            'RegimenFiscal' => $factura->emisor->regimenFiscal,
        ]);
        $this->comprobanteNode->appendChild($emisorNode);

        // 4. Nodo Receptor
        $receptorNode = $this->xml->createElement('cfdi:Receptor');
        $this->setAttributes($receptorNode, [
            'Rfc'                     => $factura->receptor->rfc,
            'Nombre'                  => $factura->receptor->nombre,
            'DomicilioFiscalReceptor' => $factura->receptor->domicilioFiscalReceptor,
            'RegimenFiscalReceptor'   => $factura->receptor->regimenFiscalReceptor,
            'UsoCFDI'                 => $factura->receptor->usoCFDI,
        ]);
        $this->comprobanteNode->appendChild($receptorNode);

        // 5. Nodo Conceptos
        $conceptosNode = $this->xml->createElement('cfdi:Conceptos');

        foreach ($factura->conceptos as $concepto) {
            $conceptosNode->appendChild($this->buildConceptoNode($concepto));
        }
        $this->comprobanteNode->appendChild($conceptosNode);

        // 6. Nodo Impuestos Globales (Traslados)
        if ($totalIva > 0) {
            $impuestosGlobalNode = $this->xml->createElement('cfdi:Impuestos');
            $impuestosGlobalNode->setAttribute('TotalImpuestosTrasladados', $this->formatAmount($totalIva));

            $trasladosGlobalNode = $this->xml->createElement('cfdi:Traslados');
            $trasladoGlobalNode = $this->xml->createElement('cfdi:Traslado');

            $this->setAttributes($trasladoGlobalNode, [
                'Base'       => $this->formatAmount($subTotal),
                'Impuesto'   => '002', // 002 = IVA
                'TipoFactor' => 'Tasa',
                'TasaOCuota' => number_format($factura->conceptos[0]->iva, 6, '.', ''),
                'Importe'    => $this->formatAmount($totalIva),
            ]);

            $trasladosGlobalNode->appendChild($trasladoGlobalNode);
            $impuestosGlobalNode->appendChild($trasladosGlobalNode);
            $this->comprobanteNode->appendChild($impuestosGlobalNode);
        }

        $conceptosSummary = [];
        foreach ($factura->conceptos as $concepto) {
            $importeConcepto = $concepto->cantidad * $concepto->valorUnitario;
            $ivaConcepto = $importeConcepto * ($concepto->iva ?? 0.0);
            $totalConcepto = $importeConcepto + $ivaConcepto;

            $conceptosSummary[] = [
                'descripcion' => $concepto->descripcion,
                'cantidad' => $concepto->cantidad,
                'valor_unitario' => $this->roundAmount($concepto->valorUnitario),
                'importe' => $this->roundAmount($importeConcepto),
                'base_impuestos' => $this->roundAmount($importeConcepto),
                'iva' => $this->roundAmount($ivaConcepto),
                'total' => $this->roundAmount($totalConcepto),
            ];
        }

        return [
            'xml' => $this->xml->saveXML(),
            'summary' => [
                'conceptos' => $conceptosSummary,
                'subtotal' => $this->roundAmount($subTotal),
                'total_impuestos_trasladados' => $this->roundAmount($totalIva),
                'total_cfdi' => $this->roundAmount($total),
            ],
        ];
    }

    private function buildConceptoNode(ConceptoDTO $concepto): DOMElement
    {
        $importe = $concepto->cantidad * $concepto->valorUnitario;

        $conceptoNode = $this->xml->createElement('cfdi:Concepto');
        $this->setAttributes($conceptoNode, [
            'ClaveProdServ' => $concepto->claveProdServ,
            'Cantidad'      => number_format($concepto->cantidad, 2, '.', ''),
            'ClaveUnidad'   => $concepto->claveUnidad,
            'Unidad'        => $concepto->unidad,
            'Descripcion'   => $concepto->descripcion,
            'ValorUnitario' => $this->formatAmount($concepto->valorUnitario),
            'Importe'       => $this->formatAmount($importe),
            'ObjetoImp'     => $concepto->objetoImp,
        ]);

        // Impuestos individuales por concepto (Si aplica IVA)
        if ($concepto->objetoImp === '02' && $concepto->iva > 0) {
            $impuestosNode = $this->xml->createElement('cfdi:Impuestos');
            $trasladosNode = $this->xml->createElement('cfdi:Traslados');
            $trasladoNode  = $this->xml->createElement('cfdi:Traslado');

            $importeIva = $importe * $concepto->iva;

            $this->setAttributes($trasladoNode, [
                'Base'       => $this->formatAmount($importe),
                'Impuesto'   => '002',
                'TipoFactor' => 'Tasa',
                'TasaOCuota' => number_format($concepto->iva, 6, '.', ''),
                'Importe'    => $this->formatAmount($importeIva),
            ]);

            $trasladosNode->appendChild($trasladoNode);
            $impuestosNode->appendChild($trasladosNode);
            $conceptoNode->appendChild($impuestosNode);
        }

        return $conceptoNode;
    }

    private function setAttributes(DOMElement $element, array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if ($value !== null && $value !== '') {
                $element->setAttribute($key, (string) $value);
            }
        }
    }

    private function formatAmount(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }

    private function roundAmount(float $amount): float
    {
        return round($amount, 2);
    }
}
