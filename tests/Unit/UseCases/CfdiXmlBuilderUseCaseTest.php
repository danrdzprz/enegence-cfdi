<?php

test('it builds a CFDI XML document and summary from a factura DTO', function () {
    $payload = json_decode(file_get_contents(__DIR__ . '/../../../app/json/cfdi_test.json'), true);

    $factura = \Src\Application\DTOs\Factura\FacturaDTO::fromArray($payload);
    $useCase = new \Src\Application\UseCases\CfdiXmlBuilderUseCase();

    $result = $useCase->build($factura);

    expect($result)->toHaveKeys(['xml', 'summary'])
        ->and($result['xml'])->toContain('<cfdi:Comprobante')
        ->and($result['xml'])->toContain('xsi:schemaLocation')
        ->and($result['summary']['conceptos'])->toHaveCount(3)
        ->and($result['summary']['subtotal'])->toBeFloat()
        ->and($result['summary']['total_cfdi'])->toBeGreaterThan(0);
});

test('it keeps up to six decimal places in importe fields according to SAT rules', function () {
    $payload = [
        'comprobante' => [
            'version' => '4.0',
            'tipoDeComprobante' => 'I',
            'exportacion' => '01',
            'formaPago' => '99',
            'metodoPago' => 'PPD',
            'tipoCambio' => '1',
            'moneda' => 'MXN',
            'lugarExpedicion' => '05120',
            'serie' => 'A',
            'folio' => '1',
        ],
        'emisor' => [
            'rfc' => 'EKU9003173C9',
            'nombre' => 'Empresa Test',
            'regimenFiscal' => '601',
        ],
        'receptor' => [
            'rfc' => 'XAXX010101000',
            'nombre' => 'Cliente Test',
            'regimenFiscalReceptor' => '603',
            'domicilioFiscalReceptor' => '01010',
            'usoCFDI' => 'G01',
        ],
        'conceptos' => [[
            'cantidad' => '1.000000',
            'claveUnidad' => 'H87',
            'unidad' => 'Pieza',
            'valorUnitario' => '0.000001',
            'claveProdServ' => '01010101',
            'descripcion' => 'Servicio con seis decimales',
            'objetoImp' => '02',
            'iva' => '0.160000',
        ]],
    ];

    $factura = \Src\Application\DTOs\Factura\FacturaDTO::fromArray($payload);
    $useCase = new \Src\Application\UseCases\CfdiXmlBuilderUseCase();

    $result = $useCase->build($factura);

    expect($result['xml'])->toContain('Cantidad="1.000000"')
        ->and($result['xml'])->toContain('ValorUnitario="0.000001"')
        ->and($result['xml'])->toContain('Importe="0.000001"');
});
