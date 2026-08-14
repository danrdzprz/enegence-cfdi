

    const clearErrorMessages = () => {
        const errorAlert = document.getElementById('error-alert');
        const errorList = document.getElementById('error-list');

        errorList.innerHTML = '';
        errorAlert.classList.add('d-none');
    };

    const setErrorMessages = (errors) => {
        const errorAlert = document.getElementById('error-alert');
        const errorList = document.getElementById('error-list');
        if (Array.isArray(errors)) {
            errors.forEach((error) => {
                const li = document.createElement('li');
                li.textContent = error;
                errorList.appendChild(li);
            });
        } else {
            for (const field in errors) {
                if (errors.hasOwnProperty(field)) {
                    const fieldErrors = errors[field];
                    fieldErrors.forEach((error) => {
                        const li = document.createElement('li');
                        if (error.line && error.column) {
                            li.innerHTML = `Campo <strong>${field}</strong>: ${error.message} Línea ${error.line}, Columna ${error.column}`;
                        } else {
                            li.innerHTML = `Campo <strong>${field}</strong>: ${error.message}`;
                        }
                        errorList.appendChild(li);
                    });
                }
            }
        }
        if (Object.keys(errors).length > 0) {
            errorAlert.classList.remove('d-none');
        } else {
            errorAlert.classList.add('d-none');
        }
    };

    const clearSuccessMessages = () => {
        const successAlert = document.getElementById('success-alert');
        const successConceptos = document.getElementById('success-conceptos');
        const successSummary = document.getElementById('success-summary');
        successConceptos.innerHTML = '';
        successSummary.innerHTML = '';
        successAlert.classList.add('d-none');
    };

    const setSuccessMessages = (messages) => {
        const successAlert = document.getElementById('success-alert');
        const successConceptos = document.getElementById('success-conceptos');
        const successSummary = document.getElementById('success-summary');

        if (messages.conceptos && messages.conceptos.length > 0) {
            messages.conceptos.forEach((concepto) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                            <td>${concepto.descripcion}</td>
                            <td>${concepto.cantidad}</td>
                            <td>${concepto.valor_unitario}</td>
                            <td>${concepto.importe}</td>
                            <td>${concepto.base_impuestos}</td>
                            <td>${concepto.iva}</td>
                            <td>${concepto.total}</td>
                        `;
                successConceptos.appendChild(tr);
            });
        }

        for (const key in messages) {
            if (messages.hasOwnProperty(key) && key !== 'conceptos') {
                const li = document.createElement('li');
                li.innerHTML = `<strong>${key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}</strong>: ${messages[key]}`;
                successSummary.appendChild(li);
            }
        }


        if ((messages.conceptos && messages.conceptos.length > 0) || messages.subtotal) {
            successAlert.classList.remove('d-none');
        } else {
            successAlert.classList.add('d-none');
        }
    };

    const downloadXML = (xmlContent) => {
        const blob = new Blob([xmlContent], { type: 'application/xml' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'invoice.xml';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    };