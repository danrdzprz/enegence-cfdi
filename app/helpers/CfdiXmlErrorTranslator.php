<?php

namespace App\Helpers;

use LibXMLError;

class CfdiXmlErrorTranslator
{
    /**
     * Traduce los errores de validación XML/XSD
     * a un formato amigable.
     *
     * @param LibXMLError[] $errors
     * @return array<int, array{
     *     line: int,
     *     column: int,
     *     message: string
     * }>
     */
    public function translate(array $errors): array
    {
        return array_map(function (LibXMLError $error) {
            return [
                'line' => $error->line,
                'column' => $error->column,
                'message' => $this->translateMessage(
                    trim($error->message)
                ),
            ];
        }, $errors);
    }

    private function translateMessage(string $error): string
    {
        // Atributo requerido
        if (preg_match(
            "/The attribute '([^']+)' is required but missing/i",
            $error,
            $matches
        )) {
            return sprintf(
                "Falta el atributo obligatorio '%s'.",
                $matches[1]
            );
        }

        // Atributo no permitido
        if (preg_match(
            "/The attribute '([^']+)' is not allowed/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El atributo '%s' no está permitido en este elemento.",
                $matches[1]
            );
        }

        // Elemento no esperado
        if (preg_match(
            "/Element '([^']+)': This element is not expected\.(.*)/i",
            $error,
            $matches
        )) {
            $element = $this->cleanElementName($matches[1]);

            return sprintf(
                "El elemento '%s' no es válido en esta posición.",
                $element
            );
        }

        // Elemento no definido
        if (preg_match(
            "/Element '([^']+)' is not a member of the element declaration/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El elemento '%s' no está definido en el esquema CFDI.",
                $this->cleanElementName($matches[1])
            );
        }

        // Contenido inválido
        if (preg_match(
            "/Element '([^']+)' has invalid content/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El contenido del elemento '%s' no es válido.",
                $this->cleanElementName($matches[1])
            );
        }

        // Valor inválido
        if (preg_match(
            "/Element '([^']+)': '([^']+)' is not a valid value/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El valor '%s' no es válido para el elemento '%s'.",
                $matches[2],
                $this->cleanElementName($matches[1])
            );
        }

        // Longitud exacta
        if (preg_match(
            "/value has a length of '(\d+)'; this differs from the allowed length of '(\d+)'/i",
            $error,
            $matches
        )) {
            return sprintf(
                "La longitud del valor es incorrecta. Tiene %s caracteres y debe tener %s.",
                $matches[1],
                $matches[2]
            );
        }

        // Longitud mínima
        if (preg_match(
            "/value has a length of '(\d+)'; this underruns the allowed minimum length of '(\d+)'/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El valor es demasiado corto. Tiene %s caracteres y debe tener al menos %s.",
                $matches[1],
                $matches[2]
            );
        }

        // Longitud máxima
        if (preg_match(
            "/value has a length of '(\d+)'; this exceeds the allowed maximum length of '(\d+)'/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El valor es demasiado largo. Tiene %s caracteres y no puede superar %s.",
                $matches[1],
                $matches[2]
            );
        }

        // Error de patrón
        if (preg_match(
            "/The value '([^']+)' is not accepted by the pattern/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El valor '%s' no cumple con el formato requerido.",
                $matches[1]
            );
        }

        // Valor fuera de catálogo
        if (preg_match(
            "/The value '([^']+)' is not an element of the set/i",
            $error,
            $matches
        )) {
            return sprintf(
                "El valor '%s' no está permitido para este campo.",
                $matches[1]
            );
        }

        // Tipo de dato incorrecto
        if (str_contains(
            strtolower($error),
            'not a valid value of the atomic type'
        )) {
            return 'El valor proporcionado no tiene el tipo de dato esperado.';
        }

        // XML mal formado
        if (stripos($error, 'Opening and ending tag mismatch') !== false) {
            return 'Existe una diferencia entre una etiqueta de apertura y su etiqueta de cierre.';
        }

        if (stripos($error, 'Premature end of data') !== false) {
            return 'El XML está incompleto o terminó inesperadamente.';
        }

        if (stripos($error, 'Extra content at the end of the document') !== false) {
            return 'Existe contenido adicional después del elemento principal del XML.';
        }

        // Error genérico
        return 'Error de validación XML: ' . $error;
    }

    private function cleanElementName(string $element): string
    {
        return str_replace(
            [
                '{http://www.sat.gob.mx/cfd/4}',
                'cfdi:',
            ],
            '',
            $element
        );
    }
}