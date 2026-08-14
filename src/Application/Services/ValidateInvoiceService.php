<?php

namespace Src\Application\Services;

use Src\Application\UseCases\CfdiXmlBuilderUseCase;
use Src\Application\UseCases\ValidateXMLUsingXSDUseCase;
use Src\Application\DTOs\Factura\FacturaDTO;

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
        $facturaDTO = FacturaDTO::fromJson(json_encode($data));
        $cfdiBuildResult = $this->cfdiXmlBuilderUseCase->build($facturaDTO);

        $validationResult = $this->validateXMLUsingXSDUseCase->valid($cfdiBuildResult['xml'], $xsdPath);

        $validationResult['summary'] = $cfdiBuildResult['summary'];

        return $validationResult;
    }
}
