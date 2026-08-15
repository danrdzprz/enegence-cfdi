<?php

use Src\Application\Services\ValidateCFDIService;

test('it validates a real CFDI payload end-to-end', function () {
    $payload = json_decode(file_get_contents(__DIR__ . '/../../app/json/cfdi_test.json'), true);
    $xsdPath = __DIR__ . '/../../app/XSDs/cfdv40.xsd';

    $service = new ValidateCFDIService();
    $result = $service->execute((object) $payload, $xsdPath);

    expect($result['valid'])->toBeTrue()
        ->and($result['message'])->toContain('válido')
        ->and($result['summary'])->not->toBeEmpty()
        ->and($result['xml'])->toContain('<?xml version="1.0"');
});

test('it rejects an invalid invoice payload before XML validation', function () {
    $payload = json_decode(file_get_contents(__DIR__ . '/../../app/json/cfdi_test.json'), true);
    $payload['emisor'] = [];
    $xsdPath = __DIR__ . '/../../app/XSDs/cfdv40.xsd';

    $service = new ValidateCFDIService();
    $result = $service->execute((object) $payload, $xsdPath);

    expect($result['valid'])->toBeFalse()
        ->and($result['message'])->toBe('El payload de la factura no es válido.')
        ->and($result['errors'])->toHaveKey('emisor.rfc');
});
