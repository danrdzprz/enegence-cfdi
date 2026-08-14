<?php

namespace Src\Application\Services;

use Src\Application\UseCases\CfdiXmlBuilderUseCase;
use Src\Application\UseCases\ValidateXMLUsingXSDUseCase;
use Src\Application\DTOs\Factura\FacturaDTO;
use Src\Domain\Validators\InvoiceInputValidator;

final class ValidateInvoiceService
{
    private CfdiXmlBuilderUseCase $cfdiXmlBuilderUseCase;
    private ValidateXMLUsingXSDUseCase $validateXMLUsingXSDUseCase;

    public function __construct()
    {
        $this->cfdiXmlBuilderUseCase = new CfdiXmlBuilderUseCase();
        $this->validateXMLUsingXSDUseCase = new ValidateXMLUsingXSDUseCase();
    }

    public function execute(object $data, string $xsdPath): array
    {
        $validator = new InvoiceInputValidator();
        $validation = $validator->validate((array) $data);
        if (!$validation['valid']) {
            return [
                'valid' => false,
                'errors' => $validation['errors'],
                'summary' => [],
                'message' => 'El payload de la factura no es válido.',
            ];
        }

        $validated = $validation['validated'];

        $facturaDTO = FacturaDTO::fromArray($validated);

        $cfdiBuildResult = $this->cfdiXmlBuilderUseCase->build($facturaDTO);

        $validationResult = $this->validateXMLUsingXSDUseCase->validate($cfdiBuildResult['xml'], $xsdPath);

        $validationResult['summary'] = $cfdiBuildResult['summary'];

        return $validationResult;
    }
}
