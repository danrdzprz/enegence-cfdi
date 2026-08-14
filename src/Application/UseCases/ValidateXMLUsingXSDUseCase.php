<?php

declare(strict_types=1);

namespace Src\Application\UseCases;

use DOMDocument;
use Exception;
use App\Helpers\CfdiXmlErrorTranslator;

final class ValidateXMLUsingXSDUseCase
{
    private CfdiXmlErrorTranslator $errorTranslator;

    public function __construct(
    ) {
        $this->errorTranslator = new CfdiXmlErrorTranslator();
    }

    public function valid(DOMDocument $xmlDocument, string $xsdPath): array
    {
        libxml_use_internal_errors(true);
        $valid = $xmlDocument->schemaValidate($xsdPath);

        if (!$valid) {
            $errors = $this->getLibXmlErrors();
        }

        libxml_clear_errors();

        return [
            'valid' => $valid,
            'errors' => $errors ?? [],
            'message' => $valid ? 'El XML es válido según el XSD proporcionado.' : 'El XML no es válido según el XSD proporcionado.',
        ];
    }

    private function getLibXmlErrors(): array
    {
        $errors = libxml_get_errors();
        
        $formattedErrors = $this->errorTranslator->translate($errors);

        return $formattedErrors;
    }
}
