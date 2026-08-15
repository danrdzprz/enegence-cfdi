<?php

use Src\PAC\Infrastructure\Repositories\PACCatalogRepository;
use App\Helpers\LoadCatalogs;

$catalogRepository = new PACCatalogRepository();

$loadCatalogs = new LoadCatalogs($catalogRepository);

$values = $validation['data'] ?? [];
$errors = $validation['errors'] ?? [];


$catalogs = $loadCatalogs->loadCatalogs();

?>
<div class="container py-3">
    <form method="POST" action="javascript:void(0);" id="factura-form">

        <div class="d-flex justify-content-between align-items-center mb-4 sticky py-3 border-bottom">
            <div>
                <a href="/json" class="text-decoration-none text-dark fw-semibold"> Versión JSON </a>
                <h1 class="h2 text-primary fw-bold mb-0">Generación y validación de CFDI 4.0</h1>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4" id="validate-button">Validar</button>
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

        <div class="mb-4">
            <h2 class="h5 text-primary fw-bold border-bottom pb-2">Comprobante</h2>

            <div class="row g-3">
                <div class="col-md-2">
                    <label for="comprobante[version]" class="form-label fw-semibold">Versión</label>
                    <input type="text" name="comprobante[version]" class="form-control rounded-pill" placeholder="Versión" value="4.0" />
                </div>
                <div class="col-md-2">
                    <label for="comprobante[tipoDeComprobante]" class="form-label fw-semibold">Tipo de comprobante</label>
                    <select name="comprobante[tipoDeComprobante]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['TipoDeComprobante'], 'I') ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="comprobante[exportacion]" class="form-label fw-semibold">Exportación</label>
                    <select name="comprobante[exportacion]" class="form-select rounded-pill">
                        <option value="01" selected>01 - No aplica</option>
                        <option value="02">02 - Bienes de exportación</option>
                        <option value="03">03 - Servicios de exportación</option>
                        <option value="04">04 - Otros</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="comprobante[formaPago]" class="form-label fw-semibold">Forma de pago</label>
                    <select name="comprobante[formaPago]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['FormaPago'], '99') ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="comprobante[metodoPago]" class="form-label fw-semibold">Método de pago</label>
                    <select name="comprobante[metodoPago]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['MetodoPago'], 'PPD') ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="comprobante[tipoCambio]" class="form-label fw-semibold">Tipo de cambio</label>
                    <input type="text" name="comprobante[tipoCambio]" class="form-control rounded-pill" placeholder="Tipo cambio" value="1" />
                </div>

                <div class="col-md-2">
                    <label for="comprobante[moneda]" class="form-label fw-semibold">Moneda</label>
                    <select name="comprobante[moneda]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['Moneda'], 'MXN') ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="comprobante[lugarExpedicion]" class="form-label fw-semibold">Lugar de expedición</label>
                    <input type="text" name="comprobante[lugarExpedicion]" class="form-control rounded-pill" placeholder="Lugar expedición" value="05120" />
                </div>
                <div class="col-md-3">
                    <label for="comprobante[serie]" class="form-label fw-semibold">Serie</label>
                    <input type="text" name="comprobante[serie]" class="form-control rounded-pill" placeholder="Serie" value="KUAF" />
                </div>
                <div class="col-md-4">
                    <label for="comprobante[folio]" class="form-label fw-semibold">Folio</label>
                    <input type="text" name="comprobante[folio]" class="form-control rounded-pill" placeholder="Folio" value="7189" />
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h2 class="h5 text-primary fw-bold border-bottom pb-2">Emisor</h2>

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="emisor[rfc]" class="form-label fw-semibold">RFC</label>
                    <input type="text" name="emisor[rfc]" class="form-control rounded-pill" placeholder="Rfc" value="EKU9003173C9" />
                </div>
                <div class="col-md-4">
                    <label for="emisor[nombre]" class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="emisor[nombre]" class="form-control rounded-pill" placeholder="Nombre" value="ESCUELA KEMPER URGATE" />
                </div>
                <div class="col-md-4">
                    <label for="emisor[regimenFiscal]" class="form-label fw-semibold">Régimen fiscal</label>
                    <select name="emisor[regimenFiscal]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['RegimenFiscal'], '601') ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h2 class="h5 text-primary fw-bold border-bottom pb-2">Receptor</h2>

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="receptor[rfc]" class="form-label fw-semibold">RFC</label>
                    <input type="text" name="receptor[rfc]" class="form-control rounded-pill" placeholder="Rfc" value="CNC140828PQ4" />
                </div>
                <div class="col-md-5">
                    <label for="receptor[nombre]" class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="receptor[nombre]" class="form-control rounded-pill" placeholder="Nombre" value="CENTRO NACIONAL DE CONTROL DE ENERGIA" />
                </div>
                <div class="col-md-2">
                    <label for="receptor[regimenFiscalReceptor]" class="form-label fw-semibold">Régimen fiscal</label>
                    <select name="receptor[regimenFiscalReceptor]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['RegimenFiscal'], '603') ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="receptor[domicilioFiscalReceptor]" class="form-label fw-semibold">Código postal</label>
                    <input type="text" name="receptor[domicilioFiscalReceptor]" class="form-control rounded-pill" placeholder="Código postal" value="01010" />
                </div>

                <div class="col-md-3">
                    <label for="receptor[usoCFDI]" class="form-label fw-semibold">Uso CFDI</label>
                    <select name="receptor[usoCFDI]" class="form-select rounded-pill">
                        <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['UsoCFDI'], 'G01') ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h2 class="h5 text-primary fw-bold mb-0">Conceptos</h2>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="add-concepto">
                    + Agregar concepto
                </button>
            </div>

            <div id="conceptos-container" class="d-flex flex-column gap-3">
                <div class="card concepto-item">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label for="conceptos[0][cantidad]" class="form-label fw-semibold">Cantidad</label>
                                <input type="text" data-field="cantidad" class="form-control rounded-pill" placeholder="Cantidad" value="1">
                            </div>
                            <div class="col-md-2">
                                <label for="conceptos[0][claveUnidad]" class="form-label fw-semibold">Clave unidad</label>
                                <select data-field="claveUnidad" class="form-select rounded-pill">
                                    <?= $loadCatalogs->renderKeyUnitsAsSelectOptions($catalogs['ClaveUnidad'], 'ZZ') ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="conceptos[0][unidad]" class="form-label fw-semibold">Unidad</label>
                                <input type="text" data-field="unidad" class="form-control rounded-pill" placeholder="Unidad" value="Mutuamente definido">
                            </div>
                            <div class="col-md-2">
                                <label for="conceptos[0][valorUnitario]" class="form-label fw-semibold">Valor unitario</label>
                                <input type="text" data-field="valorUnitario" class="form-control rounded-pill" placeholder="Valor unitario" value="5567.40">
                            </div>
                            <div class="col-md-3">
                                <label for="conceptos[0][claveProdServ]" class="form-label fw-semibold">Clave prod/serv</label>
                                <select data-field="claveProdServ" class="form-select rounded-pill">
                                    <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['ClaveProdServ'], '83101800') ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="conceptos[0][descripcion]" class="form-label fw-semibold">Descripción</label>
                                <input type="text" data-field="descripcion" class="form-control rounded-pill" placeholder="Descripción"
                                        value="20250206C010K18-A19110:Transacciones bilaterales financieras en el MDA al receptor">
                            </div>
                            <div class="col-md-2">
                                <label for="conceptos[0][objetoImp]" class="form-label fw-semibold">Objeto Imp</label>
                                <select data-field="objetoImp" class="form-select rounded-pill">
                                    <option value="01">01 - No objeto de impuesto</option>
                                    <option value="02" selected>02 - Si objeto de impuesto</option>
                                    <option value="03">03 - SI OBJETO DEL IMPUESTO Y NO OBLIGADO AL DESGLOSE</option>
                                    <option value="04">04 - SI OBJETO DEL IMPUESTO Y NO CAUSA IMPUESTO</option>
                                    <option value="05">05 - SI OBJETO DEL IMPUESTO, IVA CRÉDITO </option>
                                    <option value="06">06 - SÍ OBJETO DEL IVA, NO TRASLADO IVA</option>
                                    <option value="07">07 - NO TRASLADO DEL IVA, SI DESGLOSE IEPS</option>
                                    <option value="08">08 - NO TRASLADO DEL IVA, NO DESGLOSE IEPS</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="conceptos[0][iva]" class="form-label fw-semibold">IVA</label>
                                <input type="text" data-field="iva" class="form-control rounded-pill" placeholder="IVA" value="0.160000">
                            </div>
                            <div class="col-md-2">
                                <label for="conceptos[0][eliminar]" class="form-label fw-semibold">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger rounded-pill w-100 remove-concepto">Eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <template id="concepto-template">
                <div class="card concepto-item">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <input type="text" data-field="cantidad" class="form-control rounded-pill" placeholder="Cantidad" value="1">
                            </div>
                            <div class="col-md-2">
                                <select data-field="claveUnidad" class="form-select rounded-pill">
                                    <?= $loadCatalogs->renderKeyUnitsAsSelectOptions($catalogs['ClaveUnidad'], 'ZZ') ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" data-field="unidad" class="form-control rounded-pill" placeholder="Unidad" value="Mutuamente definido">
                            </div>
                            <div class="col-md-2">
                                <input type="text" data-field="valorUnitario" class="form-control rounded-pill" placeholder="Valor unitario" value="5567.40">
                            </div>
                            <div class="col-md-3">
                                <select data-field="claveProdServ" class="form-select rounded-pill">
                                    <?= $loadCatalogs->renderCatalogsAsSelectOptions($catalogs['ClaveProdServ'], '83101800') ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <input type="text" data-field="descripcion" class="form-control rounded-pill" placeholder="Descripción"
                                        value="20250206C010K18-A19110:Transacciones bilaterales financieras en el MDA al receptor">
                            </div>
                            <div class="col-md-2">
                                <select data-field="objetoImp" class="form-select rounded-pill">
                                    <option value="01">01</option>
                                    <option value="02" selected>02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" data-field="iva" class="form-control rounded-pill" placeholder="IVA" value="0.160000">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger rounded-pill w-100 remove-concepto">Eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <input type="hidden" name="payload_json" id="payload-json" />

        <div class="mb-4">
            <label for="json-preview" class="form-label fw-semibold">Resultado JSON</label>
            <textarea id="json-preview" class="form-control" rows="10" readonly></textarea>
        </div>
    </form>
</div>
<script src="/js/helpers.js"></script>

<script>
        (() => {
            const form = document.getElementById('factura-form');
            const container = document.getElementById('conceptos-container');
            const template = document.getElementById('concepto-template');
            const addButton = document.getElementById('add-concepto');
            const payloadInput = document.getElementById('payload-json');
            const jsonPreview = document.getElementById('json-preview');

            const reindexConceptos = () => {
                const items = container.querySelectorAll('.concepto-item');

                items.forEach((item, index) => {
                    item.querySelectorAll('[data-field]').forEach((field) => {
                        const key = field.getAttribute('data-field');
                        field.name = `conceptos[${index}][${key}]`;
                    });
                });
            };

            const buildPayload = () => {
                const getGroup = (groupName) => {
                    const group = {};

                    form.querySelectorAll(`[name^="${groupName}["]`).forEach((input) => {
                        const match = input.name.match(/\[(.+?)\]/);
                        if (!match) {
                            return;
                        }

                        group[match[1]] = input.value;
                    });

                    return group;
                };

                const conceptos = Array.from(container.querySelectorAll('.concepto-item')).map((item) => {
                    const concepto = {};

                    item.querySelectorAll('[data-field]').forEach((field) => {
                        concepto[field.getAttribute('data-field')] = field.value;
                    });

                    return concepto;
                });

                return {
                    comprobante: getGroup('comprobante'),
                    emisor: getGroup('emisor'),
                    receptor: getGroup('receptor'),
                    conceptos,
                };
            };

            addButton.addEventListener('click', () => {
                const fragment = template.content.cloneNode(true);
                container.appendChild(fragment);
                reindexConceptos();
            });

            container.addEventListener('click', (event) => {
                if (!event.target.classList.contains('remove-concepto')) {
                    return;
                }

                const items = container.querySelectorAll('.concepto-item');

                if (items.length === 1) {
                    return;
                }

                event.target.closest('.concepto-item')?.remove();
                reindexConceptos();
                const payload = buildPayload();
                jsonPreview.value = JSON.stringify(payload, null, 2);
                payloadInput.value = JSON.stringify(payload);
            });

            form.addEventListener('input', () => {
                const payload = buildPayload();
                jsonPreview.value = JSON.stringify(payload, null, 2);
                payloadInput.value = JSON.stringify(payload);
            });

            form.addEventListener('submit', async (event) => {
                const payload = buildPayload();
                
                payloadInput.value = JSON.stringify(payload);
                jsonPreview.value = JSON.stringify(payload, null, 2);
                //disabled button 
                document.getElementById('validate-button').disabled = true;
                
                await verify(payload);

                document.getElementById('validate-button').disabled = false;
                // Remove this line if you want real submit immediately.
                event.preventDefault();
            });

            const verify = async (payload) => {
                clearErrorMessages();
                clearSuccessMessages();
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
                }
            };

            // const clearErrorMessages = () => {
            //     const errorAlert = document.getElementById('error-alert');
            //     const errorList = document.getElementById('error-list');

            //     errorList.innerHTML = '';
            //     errorAlert.classList.add('d-none');
            // };

            // const setErrorMessages = (errors) => {
            //     const errorAlert = document.getElementById('error-alert');
            //     const errorList = document.getElementById('error-list');
            //     for (const field in errors) {
            //         if (errors.hasOwnProperty(field)) {
            //             const fieldErrors = errors[field];
            //             fieldErrors.forEach((error) => {
            //                 const li = document.createElement('li');
            //                 li.innerHTML = `Campo <strong>${field}</strong>: ${error.message} Línea ${error.line}, Columna ${error.column}`;
            //                 errorList.appendChild(li);
            //             });
            //         }
            //     }
            //     if (Object.keys(errors).length > 0) {
            //         errorAlert.classList.remove('d-none');
            //     } else {
            //         errorAlert.classList.add('d-none');
            //     }
            // };

            // const clearSuccessMessages = () => {
            //     const successAlert = document.getElementById('success-alert');
            //     const successConceptos = document.getElementById('success-conceptos');
            //     const successSummary = document.getElementById('success-summary');
            //     successConceptos.innerHTML = '';
            //     successSummary.innerHTML = '';
            //     successAlert.classList.add('d-none');
            // };

            // const setSuccessMessages = (messages) => {
            //     const successAlert = document.getElementById('success-alert');
            //     const successConceptos = document.getElementById('success-conceptos');
            //     const successSummary = document.getElementById('success-summary');
                
            //     if(messages.conceptos && messages.conceptos.length > 0) {
            //         messages.conceptos.forEach((concepto) => {
            //             const tr = document.createElement('tr');
            //             tr.innerHTML = `
            //                 <td>${concepto.descripcion}</td>
            //                 <td>${concepto.cantidad}</td>
            //                 <td>${concepto.valor_unitario}</td>
            //                 <td>${concepto.importe}</td>
            //                 <td>${concepto.base_impuestos}</td>
            //                 <td>${concepto.iva}</td>
            //                 <td>${concepto.total}</td>
            //             `;
            //             successConceptos.appendChild(tr);
            //         });
            //     }
                
            //     for (const key in messages) {
            //         if (messages.hasOwnProperty(key) && key !== 'conceptos') {
            //             const li = document.createElement('li');
            //             li.innerHTML = `<strong>${key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}</strong>: ${messages[key]}`;
            //             successSummary.appendChild(li);
            //         }
            //     }


            //     if ((messages.conceptos && messages.conceptos.length > 0) || messages.subtotal) {
            //         successAlert.classList.remove('d-none');
            //     } else {
            //         successAlert.classList.add('d-none');
            //     }
            // };

            // const downloadXML = (xmlContent) => {
            //     const blob = new Blob([xmlContent], { type: 'application/xml' });
            //     const url = URL.createObjectURL(blob);
            //     const a = document.createElement('a');
            //     a.href = url;
            //     a.download = 'invoice.xml';
            //     document.body.appendChild(a);
            //     a.click();
            //     document.body.removeChild(a);
            //     URL.revokeObjectURL(url);
            // };
            

            reindexConceptos();
            const initialPayload = buildPayload();
            payloadInput.value = JSON.stringify(initialPayload);
            jsonPreview.value = JSON.stringify(initialPayload, null, 2);
        })();
</script>
