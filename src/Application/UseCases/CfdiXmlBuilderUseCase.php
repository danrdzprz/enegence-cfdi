<?php

namespace Src\Application\UseCases;

use Src\Application\DTOs\Factura\FacturaDTO;
use Src\Application\DTOs\Factura\ConceptoDTO;
use Src\Application\DTOs\Response\CfdiResultDTO;
use DOMDocument;
use DOMElement;
use Src\Application\UseCases\Cfdi\CfdiFaker;
use RoundingMode;

class CfdiXmlBuilderUseCase
{
    private const DECIMAL_PRECISION = 6;
    private const NS_CFDI = 'http://www.sat.gob.mx/cfd/4';

    public function __construct(
        private int $maxCurrencyDecimals = 2,
    ) {}

    public function build(FacturaDTO $factura): CfdiResultDTO
    {
        $faker = new CfdiFaker();

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        // 1. Elemento Raíz: cfdi:Comprobante
        $comprobanteNode = $dom->createElementNS(
            'http://www.sat.gob.mx/cfd/4',
            'cfdi:Comprobante'
        );
        $comprobanteNode->setAttributeNS(
            'http://www.w3.org/2000/xmlns/',
            'xmlns:xsi',
            'http://www.w3.org/2001/XMLSchema-instance'
        );
        $comprobanteNode->setAttributeNS(
            'http://www.w3.org/2001/XMLSchema-instance',
            'xsi:schemaLocation',
            'http://www.sat.gob.mx/cfd/4 http://www.sat.gob.mx/sitio_internet/cfd/4/cfdv40.xsd'
        );

        // NoCertificado → número de serie de tu CSD.
        $noCertificado = $faker->generateFakeCertificateNumber();
        // Certificado → certificado público .cer, convertido a Base64.
        $certificado = $faker->generateFakeCertificate();
        // Sello → firma de la cadena original utilizando tu .key y contraseña.
        $sello = $faker->generateFakeSeal();
        // Atributos de Comprobante
        $c = $factura->comprobante;
        $comprobanteNode->setAttribute('Version', $c->version);
        $comprobanteNode->setAttribute('Serie', $c->serie);
        $comprobanteNode->setAttribute('Folio', $c->folio);
        $comprobanteNode->setAttribute('Fecha', date('Y-m-d\TH:i:s'));
        $comprobanteNode->setAttribute('FormaPago', $c->formaPago);
        $comprobanteNode->setAttribute('Moneda', $c->moneda);
        $comprobanteNode->setAttribute('TipoCambio', $c->tipoCambio);
        $comprobanteNode->setAttribute('TipoDeComprobante', $c->tipoDeComprobante);
        $comprobanteNode->setAttribute('MetodoPago', $c->metodoPago);
        $comprobanteNode->setAttribute('LugarExpedicion', $c->lugarExpedicion);
        $comprobanteNode->setAttribute('Exportacion', $c->exportacion);
        $comprobanteNode->setAttribute('Sello', $sello);
        $comprobanteNode->setAttribute('NoCertificado', $noCertificado);
        $comprobanteNode->setAttribute('Certificado', $certificado);

        $dom->appendChild($comprobanteNode);

        $subTotalAcumulado = '0.000000';
        $trasladosAgrupados = [];
        $conceptosSummary = [];

        // 2. Nodo cfdi:Emisor
        $emisorNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Emisor');
        $emisorNode->setAttribute('Rfc', $factura->emisor->rfc);
        $emisorNode->setAttribute('Nombre', $factura->emisor->nombre);
        $emisorNode->setAttribute('RegimenFiscal', $factura->emisor->regimenFiscal);
        $comprobanteNode->appendChild($emisorNode);

        // 3. Nodo cfdi:Receptor
        $receptorNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Receptor');
        $receptorNode->setAttribute('Rfc', $factura->receptor->rfc);
        $receptorNode->setAttribute('Nombre', $factura->receptor->nombre);
        $receptorNode->setAttribute('DomicilioFiscalReceptor', $factura->receptor->domicilioFiscalReceptor);
        $receptorNode->setAttribute('RegimenFiscalReceptor', $factura->receptor->regimenFiscalReceptor);
        $receptorNode->setAttribute('UsoCFDI', $factura->receptor->usoCFDI);
        $comprobanteNode->appendChild($receptorNode);

        // 4. Nodo cfdi:Conceptos
        $conceptosNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Conceptos');

        foreach ($factura->conceptos as $concepto) {
            $conceptoNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Concepto');

            $importeConcepto = bcmul($concepto->cantidad, $concepto->valorUnitario, self::DECIMAL_PRECISION);
            $subTotalAcumulado = bcadd($subTotalAcumulado, $importeConcepto, self::DECIMAL_PRECISION);

            $conceptoNode->setAttribute('ClaveProdServ', $concepto->claveProdServ);
            $conceptoNode->setAttribute('Cantidad', $concepto->cantidad);
            $conceptoNode->setAttribute('ClaveUnidad', $concepto->claveUnidad);
            $conceptoNode->setAttribute('Unidad', $concepto->unidad);
            $conceptoNode->setAttribute('Descripcion', $concepto->descripcion);
            $conceptoNode->setAttribute('ValorUnitario', $concepto->valorUnitario);
            $conceptoNode->setAttribute('Importe', $importeConcepto);
            $conceptoNode->setAttribute('ObjetoImp', $concepto->objetoImp);

            $baseImpuestosConcepto = '0.000000';
            $ivaConcepto = '0.000000';

            if ($concepto->objetoImp === '02' && bccomp($concepto->iva, '0', self::DECIMAL_PRECISION) > 0) {
                $impuestosConceptoNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Impuestos');
                $trasladosConceptoNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Traslados');
                $trasladoConceptoNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Traslado');

                $baseImpuestosConcepto = $importeConcepto;
                $ivaConcepto = bcmul($importeConcepto, $concepto->iva, self::DECIMAL_PRECISION);

                $impuesto = '002';
                $tipoFactor = 'Tasa';
                $tasaOCuota = bcround($concepto->iva, 6, RoundingMode::HalfAwayFromZero);

                $trasladoConceptoNode->setAttribute('Base', $baseImpuestosConcepto);
                $trasladoConceptoNode->setAttribute('Impuesto', $impuesto);
                $trasladoConceptoNode->setAttribute('TipoFactor', $tipoFactor);
                $trasladoConceptoNode->setAttribute('TasaOCuota', $tasaOCuota);
                $trasladoConceptoNode->setAttribute('Importe', $ivaConcepto);

                $trasladosConceptoNode->appendChild($trasladoConceptoNode);
                $impuestosConceptoNode->appendChild($trasladosConceptoNode);
                $conceptoNode->appendChild($impuestosConceptoNode);

                // Acumulación para el resumen global de impuestos
                $key = "{$impuesto}|{$tipoFactor}|{$tasaOCuota}";
                if (!isset($trasladosAgrupados[$key])) {
                    $trasladosAgrupados[$key] = [
                        'Impuesto' => $impuesto,
                        'TipoFactor' => $tipoFactor,
                        'TasaOCuota' => $tasaOCuota,
                        'Base' => '0.000000',
                        'Importe' => '0.000000',
                    ];
                }

                $trasladosAgrupados[$key]['Base'] = bcadd($trasladosAgrupados[$key]['Base'], $baseImpuestosConcepto, self::DECIMAL_PRECISION);
                $trasladosAgrupados[$key]['Importe'] = bcadd($trasladosAgrupados[$key]['Importe'], $ivaConcepto, self::DECIMAL_PRECISION);
            }

            $conceptosNode->appendChild($conceptoNode);

            // Redondeo final para el resumen visual por concepto
            $importeConceptoRedondeado = bcround($importeConcepto, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
            $baseImpuestosRedondeada = bcround($baseImpuestosConcepto, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
            $ivaConceptoRedondeado = bcround($ivaConcepto, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
            $totalConceptoRedondeado = bcadd($importeConceptoRedondeado, $ivaConceptoRedondeado, $this->maxCurrencyDecimals);

            $conceptosSummary[] = [
                'descripcion' => $concepto->descripcion,
                'cantidad' => $concepto->cantidad,
                'valor_unitario' => bcround($concepto->valorUnitario, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero),
                'importe' => $importeConceptoRedondeado,
                'base_impuestos' => $baseImpuestosRedondeada,
                'iva' => $ivaConceptoRedondeado,
                'total' => $totalConceptoRedondeado,
            ];
        }

        $comprobanteNode->appendChild($conceptosNode);

        // 5. Redondeo final de SubTotal
        $subTotalRedondeado = bcround($subTotalAcumulado, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
        $comprobanteNode->setAttribute('SubTotal', $subTotalRedondeado);

        // 6. Resumen Global de Impuestos en XML
        $totalImpuestosTrasladadosAcumulado = '0.000000';

        if (!empty($trasladosAgrupados)) {
            $impuestosGlobalNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Impuestos');
            $trasladosGlobalNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Traslados');

            foreach ($trasladosAgrupados as $item) {
                $trasladoGlobalNode = $dom->createElementNS(self::NS_CFDI, 'cfdi:Traslado');

                $baseRedondeada = bcround($item['Base'], $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
                $importeRedondeado = bcround($item['Importe'], $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);

                $trasladoGlobalNode->setAttribute('Base', $baseRedondeada);
                $trasladoGlobalNode->setAttribute('Impuesto', $item['Impuesto']);
                $trasladoGlobalNode->setAttribute('TipoFactor', $item['TipoFactor']);
                $trasladoGlobalNode->setAttribute('TasaOCuota', $item['TasaOCuota']);
                $trasladoGlobalNode->setAttribute('Importe', $importeRedondeado);

                $trasladosGlobalNode->appendChild($trasladoGlobalNode);

                $totalImpuestosTrasladadosAcumulado = bcadd($totalImpuestosTrasladadosAcumulado, $importeRedondeado, self::DECIMAL_PRECISION);
            }

            $totalImpuestosTrasladadosRedondeado = bcround($totalImpuestosTrasladadosAcumulado, $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
            $impuestosGlobalNode->setAttribute('TotalImpuestosTrasladados', $totalImpuestosTrasladadosRedondeado);
            $impuestosGlobalNode->appendChild($trasladosGlobalNode);

            $comprobanteNode->appendChild($impuestosGlobalNode);
        } else {
            $totalImpuestosTrasladadosRedondeado = bcround('0', $this->maxCurrencyDecimals, RoundingMode::HalfAwayFromZero);
        }

        // 7. Total Final
        $totalFinal = bcadd($subTotalRedondeado, $totalImpuestosTrasladadosRedondeado, $this->maxCurrencyDecimals);
        $comprobanteNode->setAttribute('Total', $totalFinal);

        // 8. Resumen
        $summary = [
            'conceptos' => $conceptosSummary,
            'subtotal' => $subTotalRedondeado,
            'total_impuestos_trasladados' => $totalImpuestosTrasladadosRedondeado,
            'total_cfdi' => $totalFinal,
        ];

        return new CfdiResultDTO(
            xml: $dom->saveXML(),
            summary: $summary
        );
    }
}