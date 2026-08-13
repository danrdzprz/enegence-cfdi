<?php

declare(strict_types=1);

namespace Src\Application\UseCases;

use DOMDocument;
use Exception;

final class ValidateXMLUsingXSDUseCase
{
    public function __construct(
    ) {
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
        $formattedErrors = [];

        foreach ($errors as $error) {
            $formattedErrors[] = sprintf(
                "Error %d en línea %d, columna %d: %s",
                $error->code,
                $error->line,
                $error->column,
                trim($error->message)
            );
        }

        return $formattedErrors;
    }
}
