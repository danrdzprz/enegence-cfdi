<?php

namespace Src\Application\Services;

use Src\Application\UseCases\CfdiXmlBuilderUseCase;
use Src\Application\UseCases\ValidateXMLUsingXSDUseCase;
use Src\Application\Dtos\FacturaDTO;

final class ValidateInvoiceService
{
    public function __construct(
        private readonly CfdiXmlBuilderUseCase $cfdiXmlBuilderUseCase,
        private readonly ValidateXMLUsingXSDUseCase $validateXMLUsingXSDUseCase
    ) {}

    public function execute(object $data): array
    {
        $xsdPath = $_ENV['XSD_CFDI_4'];

        $facturaDTO = FacturaDTO::fromJson(json_encode($data));
        $xmlDocument = $this->cfdiXmlBuilderUseCase->build($facturaDTO);

        $validationResult = $this->validateXMLUsingXSDUseCase->valid($xmlDocument, $xsdPath);

        return [
            'valid' => $validationResult['valid'],
            'errors' => $validationResult['errors'],
            'message' => $validationResult['message'],
            'xml' => $xmlDocument->saveXML(),
        ];
    }
}
