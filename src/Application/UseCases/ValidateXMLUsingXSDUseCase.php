<?php

declare(strict_types=1);

namespace Src\Application\UseCases;

use DOMDocument;
use Exception;
use App\Helpers\CfdiXmlErrorTranslator;
use DOMElement;

final class ValidateXMLUsingXSDUseCase
{
    private CfdiXmlErrorTranslator $errorTranslator;

    public function __construct()
    {
        $this->errorTranslator = new CfdiXmlErrorTranslator();
    }

    public function validate(string $xmlDocument, string $xsdPath): array
    {
        $dom = new DOMDocument();

        $dom->loadXML($xmlDocument);

        libxml_use_internal_errors(true);

        $valid = $dom->schemaValidate($xsdPath);


        $result = [];
        if (!$valid) {
            $errors = $this->getLibXmlErrors();

            $result = [
                'valid' => false,
                'errors' => $errors,
                'message' => 'El XML no es válido y no cumple con las especificaciones del SAT.',
            ];
        } else {
            $result = [
                'valid' => true,
                'xml' => $xmlDocument,
                'message' => 'El XML es válido y cumple con las especificaciones del SAT.',
            ];
        }

        libxml_clear_errors();

        return $result;
    }

    private function getLibXmlErrors(): array
    {
        $errors = libxml_get_errors();

        $formattedErrors = $this->errorTranslator->translate($errors);

        return $formattedErrors;
    }
}
