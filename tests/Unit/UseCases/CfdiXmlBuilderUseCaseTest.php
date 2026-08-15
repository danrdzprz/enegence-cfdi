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
