<?php

namespace Src\Domain\Validators;

class InvoiceInputValidator
{
    public function validate(array $payload): array
    {
        $errors = [];
        $data = $this->normalize($payload);

        $required = [
            'comprobante.version',
            'comprobante.tipoDeComprobante',
            'comprobante.exportacion',
            'comprobante.formaPago',
            'comprobante.metodoPago',
            'comprobante.tipoCambio',
            'comprobante.moneda',
            'comprobante.lugarExpedicion',
            'emisor.rfc',
            'emisor.nombre',
            'emisor.regimenFiscal',
            'receptor.rfc',
            'receptor.nombre',
            'receptor.regimenFiscalReceptor',
            'receptor.domicilioFiscalReceptor',
            'receptor.usoCFDI',
            'conceptos',
        ];

        $required_conceptos = [
            'cantidad',
            'claveUnidad',
            'unidad',
            'valorUnitario',
            'claveProdServ',
            'descripcion',
            'objetoImp',
            'iva',
        ];

        $mandatory_numeric_fields = [
            'comprobante.tipoCambio',
            'conceptos.*.cantidad',
            'conceptos.*.valorUnitario',
            'conceptos.*.iva',
        ]; 

        foreach ($required as $field) {
            $keys = explode('.', $field);
            $value = $data;

            foreach ($keys as $key) {
                if (is_array($value) && array_key_exists($key, $value)) {
                    $value = $value[$key];
                } else {
                    $errors[$field][] = [
                        'message' => "El campo {$field} es obligatorio.",
                    ];
                    break;
                }
            }
        }

        foreach ($data['conceptos'] ?? [] as $index => $concepto) {
            foreach ($required_conceptos as $field) {
                if (!isset($concepto[$field]) || $this->isBlank((string) $concepto[$field])) {
                    $errors["conceptos.{$index}.{$field}"][] = [
                        'message' => "El campo conceptos[{$index}].{$field} es obligatorio.",
                    ];
                }
            }
        }

        foreach ($mandatory_numeric_fields as $field) {
            if (strpos($field, 'conceptos.*') !== false) {
                foreach ($data['conceptos'] ?? [] as $index => $concepto) {
                    $subField = str_replace('conceptos.*.', '', $field);
                    if (isset($concepto[$subField]) && !is_numeric($concepto[$subField])) {
                        $errors["conceptos.{$index}.{$subField}"][] = [
                            'message' => "El campo conceptos[{$index}].{$subField} debe ser numérico.",
                        ];
                    }
                }
            } else {
                $keys = explode('.', $field);
                $value = $data;

                foreach ($keys as $key) {
                    if (is_array($value) && array_key_exists($key, $value)) {
                        $value = $value[$key];
                    } else {
                        continue 2; // Skip to the next field if not found
                    }
                }

                if (!is_numeric($value)) {
                    $errors[$field][] = [
                        'message' => "El campo {$field} debe ser numérico.",
                    ];
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'validated' => $data,
        ];
    }

    private function normalize(array $payload): array
    {
        $normalized = [];
        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $normalized[$key] = $this->normalize($value);
                continue;
            }

            $normalized[$key] = is_string($value) ? trim(strip_tags($value)) : $value;
        }

        return $normalized;
    }

    private function isBlank(string $value): bool
    {
        return trim($value) === '';
    }

    private function validateText(string $field, string $value, array &$errors, array $config): void
    {
        $value = trim($value);

        if ($value === '') {
            return;
        }

        if (!preg_match($config['pattern'], $value)) {
            $errors[$field] = $config['message'];
        }
    }
}
