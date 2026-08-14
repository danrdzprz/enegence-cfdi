<?php

$payload = $validation['data'] ?? [];
$pretty = json_encode($payload ?: ['comprobante' => []], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
<div class="container py-3">
    <form method="POST" action="#" id="factura-form">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="/" class="text-decoration-none text-dark fw-semibold"> Versión HTML </a>
                <h1 class="h2 text-primary fw-bold mb-0">Generación y validación de CFDI 4.0</h1>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Validar</button>
                <button type="submit" class="btn btn-outline-dark rounded-pill px-4">Timbrar</button>
            </div>
        </div>

        <hr>


        <div class="container mt-4">
            <div class="card bg-dark text-light shadow">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <span class="font-monospace small">JSON Console</span>
                    <button class="btn btn-sm btn-outline-light" onclick="clearConsole()">Clear</button>
                </div>
                <div class="card-body bg-black font-monospace small" style="height: 250px; overflow-y: auto;">
                    <pre id="json-output" class="text-success m-0"></pre>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    // Sample JSON data to log
    const sampleData = {
        "comprobante": {
                "version": "4.0",
                "tipoDeComprobante": "I",
                "exportacion": "01",
                "formaPago": "99",
                "metodoPago": "PPD",
                "tipoCambio": "1",
                "moneda": "MXN",
                "lugarExpedicion": "05120",
                "serie": "KUAF",
                "folio": "7189"
            },
            "emisor": {
                "rfc": "EKU9003173C9",
                "nombre": "ESCUELA KEMPER URGATE",
                "regimenFiscal": "601"
            },
            "receptor": {
                "rfc": "CNC140828PQ4",
                "nombre": "CENTRO NACIONAL DE CONTROL DE ENERGIA",
                "regimenFiscalReceptor": "603",
                "domicilioFiscalReceptor": "01010",
                "usoCFDI": "G01"
            },
            "conceptos": [{
                    "cantidad": "1",
                    "claveUnidad": "ZZ",
                    "unidad": "Mutuamente definido",
                    "valorUnitario": "2296.26",
                    "claveProdServ": "83101800",
                    "descripcion": "20250206C010K18-A15030:Excedente de la liquidación de los DFT en el MDA a cargas indirectamente modeladas",
                    "objetoImp": "02",
                    "iva": "0.160000"
                },
                {
                    "cantidad": "1",
                    "claveUnidad": "ZZ",
                    "unidad": "Mutuamente definido",
                    "valorUnitario": "5567.40",
                    "claveProdServ": "83101800",
                    "descripcion": "20250206C010K18-A19110:Transacciones bilaterales financieras en el MDA al receptor",
                    "objetoImp": "02",
                    "iva": "0.160000"
                },
                {
                    "cantidad": "1",
                    "claveUnidad": "ZZ",
                    "unidad": "Mutuamente definido",
                    "valorUnitario": "162.80",
                    "claveProdServ": "83101800",
                    "descripcion": "20250206C010K18-B25180:Reembolso del exceso de cobro por congestión colectado en el MTR",
                    "objetoImp": "02",
                    "iva": "0.160000"
                }
            ]
        };

    // Print formatted JSON to the console box
    document.getElementById('json-output').textContent = JSON.stringify(sampleData, null, 2);

    function clearConsole() {
        document.getElementById('json-output').textContent = '';
    }
</script>
