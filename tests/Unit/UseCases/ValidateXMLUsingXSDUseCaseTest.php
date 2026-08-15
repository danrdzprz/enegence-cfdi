<?php

test('it validates generated XML against the SAT XSD', function () {
    $payload = json_decode(file_get_contents(__DIR__ . '/../../../app/json/cfdi_test.json'), true);
    $factura = \Src\Application\DTOs\Factura\FacturaDTO::fromArray($payload);
    $builder = new \Src\Application\UseCases\CfdiXmlBuilderUseCase();
    $xsdPath = __DIR__ . '/../../../app/XSDs/cfdv40.xsd';

    $xmlResult = $builder->build($factura);
    $useCase = new \Src\Application\UseCases\ValidateXMLUsingXSDUseCase();

    $result = $useCase->validate($xmlResult['xml'], $xsdPath);

    expect($result['valid'])->toBeTrue()
        ->and($result['message'])->toContain('válido')
        ->and($result)->toHaveKey('xml');
});
