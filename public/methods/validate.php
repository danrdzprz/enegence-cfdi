<?php

require __DIR__ . '../../../vendor/autoload.php';

use Src\Application\Services\ValidateInvoiceService;
use App\Helpers\LoadEnv;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'JSON inválido']);
    exit;
}


$input = json_decode(file_get_contents('php://input'), true);
$result = validateInvoice($input);

//return bad request if the validation fails
if (!$result['valid']) {
    http_response_code(400);
    echo json_encode($result);
    exit;
}
echo json_encode($result);


function validateInvoice(array $payload): array
{
    $env = new LoadEnv();
    $xsdPath = __DIR__ . '/../../App/XSDs/cfdv40.xsd.xml'; // Ruta local al archivo XSD

    $validateInvoiceService = new ValidateInvoiceService();
    return $validateInvoiceService->execute((object) $payload, $xsdPath);
}