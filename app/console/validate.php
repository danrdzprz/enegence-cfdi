<?php

namespace App\Console;

require __DIR__ . '../../../vendor/autoload.php';

use Src\Application\Services\ValidateCFDIService;
use RuntimeException;
use Throwable;


function printSection(string $title): void
{
    echo PHP_EOL;
    echo str_repeat('=', 80) . PHP_EOL;
    echo $title . PHP_EOL;
    echo str_repeat('=', 80) . PHP_EOL;
}

function printFieldErrors(array $errors): void
{
    if (empty($errors)) {
        echo "  No se encontraron errores." . PHP_EOL;
        return;
    }

    foreach ($errors as $field => $items) {
        echo "  [{$field}]" . PHP_EOL;

        foreach ($items as $item) {
            $line = $item['line'] ?? '?';
            $column = $item['column'] ?? '?';
            $message = $item['message'] ?? 'Sin detalle';

            echo sprintf("    - L%d:C%d -> %s%s", $line, $column, $message, PHP_EOL);
        }
    }
}

function printSummary(array $summary, int $level = 0): void
{
    $indent = str_repeat('  ', $level);

    foreach ($summary as $key => $value) {
        if (is_array($value)) {
            echo $indent . "- {$key}:" . PHP_EOL;
            printSummary($value, $level + 1);
            continue;
        }

        echo $indent . sprintf("- %s: %s%s", $key, $value, PHP_EOL);
    }
}

function saveXmlToFile(string $xmlContent, string $filePath): void
{
    $directory = dirname($filePath);

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    file_put_contents($filePath, $xmlContent);
}

function validateInvoice(string $jsonPath): array
{
    $xsdPath = __DIR__ . '/../../app/XSDs/cfdv40.xsd';
    //$jsonPath = __DIR__ . '/../../app/json/cfdi_test.json';

    if (!is_file($xsdPath)) {
        throw new RuntimeException('No se encontró el XSD: ' . $xsdPath);
    }

    if (!is_file($jsonPath)) {
        throw new RuntimeException('No se encontró el JSON de prueba: ' . $jsonPath);
    }

    $payload = json_decode((string) file_get_contents($jsonPath), true);

    if (!is_array($payload)) {
        throw new RuntimeException('El archivo JSON de prueba no tiene un formato válido.');
    }

    $validateInvoiceService = new ValidateCFDIService();
    return $validateInvoiceService->execute((object) $payload, $xsdPath);
}

try {

    $validJsonPath = __DIR__ . '/../../app/json/cfdi_test.json';
    $notValidJsonPath = __DIR__ . '/../../app/json/not_valid_cfdi_test.json';
    do{
        echo "Seleccione el tipo de prueba:" . PHP_EOL;
        echo "1. CFDI válido" . PHP_EOL;
        echo "2. CFDI no válido" . PHP_EOL;
        echo "Ingrese el número de opción (1 o 2): ";
        $option = trim(fgets(STDIN));

    } while (!in_array($option, ['1', '2']));

    $jsonPath = $option === '1' ? $validJsonPath : $notValidJsonPath;

    printSection('CFDI - Validación de comprobante');

    $result = validateInvoice($jsonPath);

    if (!$result['valid']) {
        echo 'Estado: INVALIDO' . PHP_EOL;
        echo 'Mensaje: ' . ($result['message'] ?? 'No se pudo validar el XML.') . PHP_EOL;
        echo PHP_EOL;
        printFieldErrors($result['errors'] ?? []);
        echo PHP_EOL;
        exit(1);
    }

    echo 'Estado: VÁLIDO' . PHP_EOL;
    echo 'Mensaje: ' . ($result['message'] ?? 'El XML cumple con las especificaciones del SAT.') . PHP_EOL;

    $outputPath = __DIR__ . '/../../app/Xmls/cfdi_test.xml';
    saveXmlToFile($result['xml'], $outputPath);

    echo 'Archivo generado: ' . $outputPath . PHP_EOL;
    echo PHP_EOL;
    printSection('Resumen del CFDI');
    printSummary($result['summary'] ?? []);
    echo PHP_EOL;
    exit(0);
} catch (Throwable $exception) {
    printSection('ERROR');
    echo 'No se pudo completar la validación.' . PHP_EOL;
    echo $exception->getMessage() . PHP_EOL;
    exit(2);
}
