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
        $formatted = [];

        foreach ($errors as $error) {
            $translated = $this->translateMessage(trim($error->message));

            foreach ($translated as $field => $messages) {
                foreach ((array) $messages as $message) {
                    $formatted[$field][] = [
                        'line' => $error->line,
                        'column' => $error->column,
                        'message' => $message
                    ];
                }
            }
        }

        return $formatted;
    }

    /**
     * Traduce un mensaje de error específico a un formato más amigable.
     * Devuelve un arreglo con la clave del campo y los mensajes asociados.
     *
     * @param string $error
     * @return array<string, array<int, string>>
     */
    private function translateMessage(string $error): array
    {
        $field = $this->extractFieldName($error);

        // Atributo requerido
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)' is required but missing/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "Falta el atributo obligatorio '%s'.",
                $matches[2]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)':\s*The attribute '([^']+)' is required but missing/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "Falta el atributo obligatorio '%s'.",
                $matches[2]
            )]];
        }

        // Atributo no permitido
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)' is not allowed/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El atributo '%s' no está permitido en este elemento.",
                $matches[2]
            )]];
        }

        // Elemento o atributo no esperado
        if (
            preg_match(
                "/Element '([^']+)': This element is not expected\.(.*)/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "El elemento '%s' no es válido en esta posición.",
                $this->cleanElementName($matches[1])
            )]];
        }

        // Elemento no definido
        if (
            preg_match(
                "/Element '([^']+)' is not a member of the element declaration/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "El elemento '%s' no está definido en el esquema CFDI.",
                $this->cleanElementName($matches[1])
            )]];
        }

        // Contenido inválido
        if (
            preg_match(
                "/Element '([^']+)' has invalid content/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "El contenido del elemento '%s' no es válido.",
                $this->cleanElementName($matches[1])
            )]];
        }

        // Valor inválido
        if (
            preg_match(
                "/Element '([^']+)': '([^']+)' is not a valid value/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "El valor '%s' no es válido para el elemento '%s'.",
                $matches[2],
                $this->cleanElementName($matches[1])
            )]];
        }

        // Valor menor al mínimo permitido
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'minInclusive'\]\s*The value '([^']+)' is less than the minimum value allowed \('([^']+)'\)/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor '%s' es menor que el mínimo permitido ('%s').",
                $matches[3],
                $matches[4]
            )]];
        }

        if (
            preg_match(
                "/The value '([^']+)' is less than the minimum value allowed \('([^']+)'\)/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor '%s' es menor que el mínimo permitido ('%s').",
                $matches[1],
                $matches[2]
            )]];
        }

        // Valor fijo requerido
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)':\s*The value '([^']+)' does not match the fixed value constraint '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor '%s' no coincide con el valor fijo requerido '%s'.",
                $matches[3],
                $matches[4]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)':\s*The value '' does not match the fixed value constraint '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor no puede estar vacío. Debe ser '%s'.",
                $matches[3]
            )]];
        }

        if (
            preg_match(
                "/The value '([^']+)' does not match the fixed value constraint '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor '%s' no coincide con el valor fijo requerido '%s'.",
                $matches[1],
                $matches[2]
            )]];
        }

        // Longitud exacta
        if (
            preg_match(
                "/value has a length of '(\d+)'; this differs from the allowed length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "La longitud del valor es incorrecta. Tiene %s caracteres y debe tener %s.",
                $matches[1],
                $matches[2]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'length'\]\s*The value '' has a length of '0'; this differs from the allowed length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor no puede estar vacío. Debe tener exactamente %s caracteres.",
                $matches[3]
            )]];
        }

        // Longitud mínima
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'minLength'\]\s*The value '([^']+)' has a length of '(\d+)'; this underruns the allowed minimum length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor '%s' es demasiado corto. Tiene %s caracteres y debe tener al menos %s.",
                $matches[3],
                $matches[4],
                $matches[5]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'minLength'\]\s*The value '' has a length of '0'; this underruns the allowed minimum length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor no puede estar vacío. Debe tener al menos %s caracteres.",
                $matches[3]
            )]];
        }

        if (
            preg_match(
                "/value has a length of '(\d+)'; this underruns the allowed minimum length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor es demasiado corto. Tiene %s caracteres y debe tener al menos %s.",
                $matches[1],
                $matches[2]
            )]];
        }

        // Longitud máxima
        if (
            preg_match(
                "/value has a length of '(\d+)'; this exceeds the allowed maximum length of '(\d+)'/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor es demasiado largo. Tiene %s caracteres y no puede superar %s.",
                $matches[1],
                $matches[2]
            )]];
        }

        // Error de patrón
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'pattern'\]\s*The value '([^']+)' is not accepted by the pattern/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => [sprintf(
                "El valor '%s' no cumple con el formato requerido.",
                $matches[3]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'pattern'\]\s*The value '' is not accepted by the pattern/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => ['El valor no puede estar vacío y no cumple con el formato requerido.']];
        }

        if (
            preg_match(
                "/The value '([^']+)' is not accepted by the pattern/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor '%s' no cumple con el formato requerido.",
                $matches[1]
            )]];
        }

        // Valor fuera de catálogo
        if (
            preg_match(
                "/The value '([^']+)' is not an element of the set/i",
                $error,
                $matches
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => [sprintf(
                "El valor '%s' no está permitido para este campo.",
                $matches[1]
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)': \[facet 'enumeration'\]\s*The value '' is not an element of the set/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => ['El valor no puede estar vacío. Debe seleccionar una opción válida del catálogo.']];
        }
        // var_dump($error);
        // Tipo de dato incorrecto
        if (
            str_contains(
                strtolower($error),
                'not a valid value of the atomic type'
            )
        ) {
            $field = $field ?? 'xml';

            return [$field => ['El valor proporcionado no tiene el tipo de dato esperado.']];
        }

        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)':\s*'' is not a valid value of the local atomic type/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1], $matches[2]);

            return [$field => ['El valor no puede estar vacío y no tiene el tipo de dato esperado.']];
        }

        // Elemento hijo requerido faltante
        if (
            preg_match(
                "/Element '([^']+)': Missing child element\(s\)\. Expected is \( \{[^}]+\}([^\)]+) \)/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "Falta el elemento requerido '%s'.",
                trim($this->cleanElementName($matches[2]))
            )]];
        }

        if (
            preg_match(
                "/Element '([^']+)': Missing child element\(s\)\. Expected is \( \{[^}]+\}([^\)]+) \)/i",
                $error,
                $matches
            )
        ) {
            $field = $this->buildFieldName($matches[1]);

            return [$field => [sprintf(
                "Falta el elemento requerido '%s'.",
                trim($matches[2])
            )]];
        }

        // XML mal formado
        if (stripos($error, 'Opening and ending tag mismatch') !== false) {
            return ['xml' => ['Existe una diferencia entre una etiqueta de apertura y su etiqueta de cierre.']];
        }

        if (stripos($error, 'Premature end of data') !== false) {
            return ['xml' => ['El XML está incompleto o terminó inesperadamente.']];
        }

        if (stripos($error, 'Extra content at the end of the document') !== false) {
            return ['xml' => ['Existe contenido adicional después del elemento principal del XML.']];
        }

        // Error genérico
        return ['xml' => ['Error de validación XML: ' . $error]];
    }

    private function extractFieldName(string $error): ?string
    {
        if (
            preg_match(
                "/Element '([^']+)',\s*attribute '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            return $this->buildFieldName($matches[1], $matches[2]);
        }

        if (
            preg_match(
                "/Element '([^']+)':\s*The attribute '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            return $this->buildFieldName($matches[1], $matches[2]);
        }

        if (
            preg_match(
                "/Element '([^']+)'/i",
                $error,
                $matches
            )
        ) {
            return $this->buildFieldName($matches[1]);
        }

        return null;
    }

    private function buildFieldName(string $element, ?string $attribute = null): string
    {
        $cleanElement = $this->cleanElementName($element);

        if ($attribute === null || trim($attribute) === '') {
            return $cleanElement;
        }

        return sprintf('%s.%s', $cleanElement, $attribute);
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
