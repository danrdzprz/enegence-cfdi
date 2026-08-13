<?php

$activePage = $view ?? 'form';
$baseUrl = '/';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'CFDI'); ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>

    <main class="container main-container my-5">

        <?php if ($activePage === 'json'): ?>
            <?php require __DIR__ . '/json_view.php'; ?>
        <?php else: ?>
            <?php require __DIR__ . '/form_view.php'; ?>
        <?php endif; ?>
       
    </main>

    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <span class="text-muted">© <?php echo date('Y'); ?> Designed by Daniel Rodriguez.</span>
        </div>
    </footer>

    <script src="/js/bootstrap.bundle.min.js"></script>
    <script>
        const conceptTemplate = () => ({
            cantidad: '',
            claveProdServ: '',
            descripcion: '',
            unidad: '',
            valorUnitario: '',
            importe: '',
            objetoImp: '02',
            impuesto: '0.0000',
            claveUnidad: 'ZZ'
        });

        const addConcept = () => {
            const container = document.getElementById('concept-list');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'concept-row';
            const value = conceptTemplate();
            row.innerHTML = `
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][cantidad]" value="${value.cantidad}" placeholder="Cantidad">
                </div>
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][claveProdServ]" value="${value.claveProdServ}" placeholder="Clave prod/serv">
                </div>
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][descripcion]" value="${value.descripcion}" placeholder="Descripción">
                </div>
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][unidad]" value="${value.unidad}" placeholder="Unidad">
                </div>
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][valorUnitario]" value="${value.valorUnitario}" placeholder="Valor unitario">
                </div>
                <div class="field-group">
                    <input class="form-control" name="conceptos[${Date.now()}][importe]" value="${value.importe}" placeholder="Importe">
                </div>
                <div class="field-group">
                    <button type="button" class="remove-btn" onclick="this.parentElement.remove();">Eliminar</button>
                </div>
            `;
            container.appendChild(row);
        };

        document.addEventListener('DOMContentLoaded', function () {
            const addBtn = document.getElementById('add-concept-btn');
            if (addBtn) addBtn.addEventListener('click', addConcept);

            const jsonButton = document.getElementById('json-submit-btn');
            const jsonTextarea = document.getElementById('json-input');
            const jsonOutput = document.getElementById('json-output');

            if (jsonButton && jsonTextarea && jsonOutput) {
                jsonButton.addEventListener('click', async function () {
                    const raw = jsonTextarea.value.trim();
                    if (!raw) {
                        jsonOutput.textContent = '{"error":"El JSON no puede estar vacío."}';
                        jsonOutput.className = 'json-console text-danger';
                        return;
                    }

                    try {
                        const payload = JSON.parse(raw);
                        const response = await fetch('/', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
                            body: JSON.stringify(payload)
                        });

                        const data = await response.json();
                        jsonOutput.textContent = JSON.stringify(data, null, 2);
                        jsonOutput.className = 'json-console';
                    } catch (error) {
                        jsonOutput.textContent = '{"error":"JSON inválido: ' + error.message + '"}';
                        jsonOutput.className = 'json-console text-danger';
                    }
                });
            }
        });
    </script>
</body>
</html>
