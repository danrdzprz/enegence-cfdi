<?php

declare(strict_types=1);

namespace App\Domain\Validators;

use App\Application\Ports\InvoiceValidatorPort;

final class InvoiceInputValidator implements InvoiceValidatorPort
{
    public function validate(array $payload): array
    {
        $errors = [];
        $data = $this->normalize($payload);

        $required = [
            'version',
            'tipoDeComprobante',
            'exportacion',
            'formaPago',
            'metodoPago',
            'moneda',
            'lugarExpedicion',
            'serie',
            'folio',
            'rfc',
            'nombre',
            'regimenFiscal',
            'receptorRfc',
            'receptorNombre',
            'receptorRegimenFiscal',
            'usoCFDI',
        ];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $this->isBlank((string) $data[$field])) {
                $errors[$field] = 'Campo requerido.';
            }
        }

        $this->validateText('version', $data['version'] ?? '', $errors, ['pattern' => '/^4\.0$/', 'message' => 'La versión debe ser 4.0.']);
        $this->validateText('tipoDeComprobante', $data['tipoDeComprobante'] ?? '', $errors, ['pattern' => '/^(I|E|N|T|P)$/', 'message' => 'Tipo de comprobante inválido.']);
        $this->validateText('exportacion', $data['exportacion'] ?? '', $errors, ['pattern' => '/^(01|02)$/', 'message' => 'Exportación inválida.']);
        $this->validateText('moneda', $data['moneda'] ?? '', $errors, ['pattern' => '/^[A-Z]{3}$/', 'message' => 'La moneda debe contener 3 letras mayúsculas.']);
        $this->validateText('lugarExpedicion', $data['lugarExpedicion'] ?? '', $errors, ['pattern' => '/^[0-9]{5}$/', 'message' => 'Código postal inválido.']);
        $this->validateText('folio', $data['folio'] ?? '', $errors, ['pattern' => '/^[A-Za-z0-9-]{1,20}$/', 'message' => 'Folio inválido.']);
        $this->validateText('rfc', $data['rfc'] ?? '', $errors, ['pattern' => '/^[A-Z&Ñ]{3,5}[0-9]{6}[A-Z0-9]{3}$/', 'message' => 'RFC inválido.']);
        $this->validateText('receptorRfc', $data['receptorRfc'] ?? '', $errors, ['pattern' => '/^[A-Z&Ñ]{3,5}[0-9]{6}[A-Z0-9]{3}$/', 'message' => 'RFC del receptor inválido.']);
        $this->validateText('regimenFiscal', $data['regimenFiscal'] ?? '', $errors, ['pattern' => '/^[0-9]{3}$/', 'message' => 'Régimen fiscal inválido.']);
        $this->validateText('receptorRegimenFiscal', $data['receptorRegimenFiscal'] ?? '', $errors, ['pattern' => '/^[0-9]{3}$/', 'message' => 'Régimen fiscal del receptor inválido.']);
        $this->validateText('usoCFDI', $data['usoCFDI'] ?? '', $errors, ['pattern' => '/^[A-Z0-9]{3}$/', 'message' => 'Uso CFDI inválido.']);

        if (!empty($data['tipoCambio']) && !preg_match('/^[0-9]+(\.[0-9]{1,6})?$/', (string) $data['tipoCambio'])) {
            $errors['tipoCambio'] = 'El tipo de cambio debe ser numérico.';
        }

        if (isset($data['formaPago']) && !preg_match('/^[0-9]{2}$/', (string) $data['formaPago'])) {
            $errors['formaPago'] = 'La forma de pago debe ser numérica de dos dígitos.';
        }

        if (isset($data['metodoPago']) && !preg_match('/^(PUE|PPD)$/', (string) $data['metodoPago'])) {
            $errors['metodoPago'] = 'El método de pago debe ser PUE o PPD.';
        }

        if (isset($data['exportacion']) && !preg_match('/^(01|02)$/', (string) $data['exportacion'])) {
            $errors['exportacion'] = 'La exportación debe ser 01 o 02.';
        }

        $conceptos = $data['conceptos'] ?? [];
        if (!is_array($conceptos) || count($conceptos) === 0) {
            $errors['conceptos'] = 'Debe agregar al menos un concepto.';
        } else {
            foreach ($conceptos as $index => $concepto) {
                if (!is_array($concepto)) {
                    $errors['conceptos'][$index] = 'Concepto inválido.';
                    continue;
                }

                if (!isset($concepto['cantidad']) || !is_numeric((string) $concepto['cantidad'])) {
                    $errors['conceptos'][$index]['cantidad'] = 'Cantidad inválida.';
                }

                if (!isset($concepto['descripcion']) || trim((string) $concepto['descripcion']) === '') {
                    $errors['conceptos'][$index]['descripcion'] = 'Descripción requerida.';
                }

                if (!isset($concepto['valorUnitario']) || !is_numeric((string) $concepto['valorUnitario'])) {
                    $errors['conceptos'][$index]['valorUnitario'] = 'Valor unitario inválido.';
                }

                if (!isset($concepto['importe']) || !is_numeric((string) $concepto['importe'])) {
                    $errors['conceptos'][$index]['importe'] = 'Importe inválido.';
                }

                if (!isset($concepto['claveProdServ']) || !preg_match('/^[0-9]{8}$/', (string) $concepto['claveProdServ'])) {
                    $errors['conceptos'][$index]['claveProdServ'] = 'Clave prod/serv inválida.';
                }

                if (!isset($concepto['unidad']) || trim((string) $concepto['unidad']) === '') {
                    $errors['conceptos'][$index]['unidad'] = 'Unidad requerida.';
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $data,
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
