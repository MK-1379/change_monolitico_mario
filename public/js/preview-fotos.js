// Previsualiza las fotos elegidas en un <input type="file"> antes de enviar el formulario.
//
// En el HTML, el input lleva:
//   data-preview="id del div donde se pintan las miniaturas"
//   data-contador="id del span donde se escribe cuántas hay" (opcional)
//   data-texto="texto que va detrás del número", por ejemplo "imagen(es) nueva(s)" (opcional)

document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    const contenedor = document.getElementById(input.dataset.preview);
    const contador = document.getElementById(input.dataset.contador);
    const texto = input.dataset.texto || 'imagen(es) seleccionada(s)';

    input.addEventListener('change', () => {
        // Cada vez que se eligen fotos, se borran las miniaturas anteriores
        contenedor.innerHTML = '';
        const fotos = Array.from(input.files);

        if (contador) {
            contador.textContent = fotos.length ? `${fotos.length} ${texto}` : '';
        }

        fotos.forEach((foto) => {
            const figura = document.createElement('figure');
            figura.className = 'text-center mb-0';

            if (foto.type.startsWith('image/')) {
                const img = document.createElement('img');
                // URL temporal que apunta al archivo del ordenador del usuario (no se sube nada)
                img.src = URL.createObjectURL(foto);
                img.alt = foto.name;
                img.className = 'rounded-3 d-block mb-1';
                img.style.cssText = 'height: 110px; width: 150px; object-fit: cover';
                // Cuando la imagen ya se ha pintado, se libera esa URL temporal
                img.addEventListener('load', () => URL.revokeObjectURL(img.src));
                figura.append(img);
            }

            const pie = document.createElement('figcaption');
            pie.className = 'small text-body-secondary text-truncate';
            pie.style.maxWidth = '150px';
            // textContent (no innerHTML): el nombre del archivo se trata como texto, nunca como HTML
            pie.textContent = foto.name;
            figura.append(pie);

            contenedor.append(figura);
        });
    });
});
