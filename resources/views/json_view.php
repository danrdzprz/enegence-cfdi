<?php

$payload = $validation['data'] ?? [];
$pretty = json_encode($payload ?: ['comprobante' => []], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
<div class="container py-3">
    <form method="POST" action="javascript:void(0);" id="factura-form">
        <div class="d-flex justify-content-between align-items-center mb-4 sticky py-3 border-bottom">
            <div>
                <div class="custom-links">
                    <a href="/" class="text-decoration-none text-dark fw-semibold">Ir a versión HTML </a>
                </div>
                <h1 class="h2 text-primary fw-bold mb-0">Generación y validación de CFDI 4.0</h1>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary rounded-pill px-4" id="validate-button" type="button">Validar</button>
                <!-- <button class="btn btn-outline-dark rounded-pill px-4">Timbrar</button> -->
            </div>
        </div>

        <hr>


        <div class="alert alert-danger d-none" id="error-alert">
            <h4 class="alert-heading">CFDI No Válido</h4>

            <ul id="error-list" class="mb-0"> 
            </ul>
        </div>

        <div class="alert alert-success d-none" role="alert" id="success-alert">
            <h4 class="alert-heading">CFDI Valido</h4>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="d-flex flex-row">
                        <p class="me-2"><strong>Resumen</strong></p>
                    </div>
                    <div class="d-flex flex-row">
                        <ul class="mb-0" id="success-summary">
                        </ul>
                    </div>

                </div>
                <div class="col-md-8">
                    <div class="d-flex flex-row">
                        <p class="me-2"><strong>Conceptos</strong></p>
                    </div>
                
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                        <table class="table table-sm table-bordered custom-success-table">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                    <th>Cantidad</th>
                                    <th>Valor Unitario</th>
                                    <th>Importe</th>
                                    <th>Base Impuestos</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="success-conceptos">
                            </tbody>
                        </table>

                    </div>

                    
                </div>
            </div>
        </div>


        <div class="container mt-4">
            <div class="card text-light">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center" style="background-color: #21242a;">
                    <span class="font-monospace small">JSON Console</span>
                    <div>
                        <button class="btn btn-sm btn-outline-light" onclick="reInit()">Reiniciar</button>
                        <button class="btn btn-sm btn-outline-light" onclick="clearConsole()">Limpiar</button>
                    </div>
                </div>
                <div class="card-body font-monospace small" style="height: 500px; overflow-y: auto;">
                    <pre id="json-output" class="text-black m-0" contenteditable="true" spellcheck="false"></pre>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="/js/helpers.js"></script>
<script>
    (() => {

        document.getElementById('validate-button').addEventListener('click', async () => {

            clearErrorMessages();
            clearSuccessMessages();

            const jsonOutput = document.getElementById('json-output');
            let payload;
            try {
                payload = JSON.parse(jsonOutput.textContent);
            } catch (e) {
                setErrorMessages(['Invalid JSON format.']);
                return;
            }
            //disabled button 
            document.getElementById('validate-button').disabled = true;

            await verify(payload);
        });

        const verify = async (payload) => {
            
            
            try {
                const response = await fetch('/methods/validate.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if(response.ok) {
                    // download the xml file
                    downloadXML(result.xml);
                    if(Object.keys(result).length > 0 && result.summary ) {
                        setSuccessMessages(result.summary);
                    }
                } else {
                    if(result.errors && Object.keys(result.errors).length > 0) {
                        setErrorMessages(result.errors);
                    } else {
                        setErrorMessages(['Unknown error occurred during verification.']);
                    }
                }
                
            } catch (error) {
                console.error('Error during verification:', error);
            } finally {
                // enable button
                document.getElementById('validate-button').disabled = false;
            }
        };

    })();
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

        function reInit() {
            document.getElementById('json-output').textContent = JSON.stringify(sampleData, null, 2);
        }
</script>
