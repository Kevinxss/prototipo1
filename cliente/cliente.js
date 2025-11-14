// Espera a que el HTML esté cargado
document.addEventListener('DOMContentLoaded', () => {

    // Referencias a los botones y al contenedor
    const btnTodos = document.getElementById('btn-todos');
    const btnPendientes = document.getElementById('btn-pendientes');
    const btnRealizados = document.getElementById('btn-realizados');
    const listaContainer = document.getElementById('lista-paquetes-container');
    const botonesFiltro = [btnTodos, btnPendientes, btnRealizados];

    // Función para cargar paquetes desde el servidor
    async function cargarPaquetes(filtro = 'todos') {
        listaContainer.innerHTML = '<p>Cargando paquetes...</p>';
        try {
            // Hacemos la petición al backend (que crearemos ahora)
            const response = await fetch(`obtener_paquetes.php?filtro=${filtro}`);

            if (!response.ok) {
                throw new Error('Error al cargar los datos.');
            }

            const paquetes = await response.json();
            renderPaquetes(paquetes);

        } catch (error) {
            listaContainer.innerHTML = `<p style="color: red;">${error.message}</p>`;
        }
    }

    // Función para "dibujar" los paquetes en el HTML
    function renderPaquetes(paquetes) {
        // Limpiamos el contenedor
        listaContainer.innerHTML = '';

        if (paquetes.length === 0) {
            listaContainer.innerHTML = '<p>No se encontraron paquetes para este filtro.</p>';
            return;
        }

        paquetes.forEach(paquete => {
            const esRealizado = paquete.fecha_entrega !== null;
            const estadoTexto = esRealizado ? 'Realizado' : 'Pendiente';
            const estadoClase = esRealizado ? 'status-realizado' : 'status-pendiente';

            const item = document.createElement('div');
            item.className = 'paquete-item';
            item.innerHTML = `
                <div>
                    <strong>Contenido:</strong> ${paquete.contenido || 'No especificado'} <br>
                    <strong>Peso:</strong> ${paquete.peso_kg} kg <br>
                    <strong>Registrado:</strong> ${paquete.fecha_registro}
                </div>
                <div class="paquete-item-status ${estadoClase}">
                    ${estadoTexto}
                </div>
            `;
            listaContainer.appendChild(item);
        });
    }

    // Añadir eventos a los botones de filtro
    botonesFiltro.forEach(boton => {
        boton.addEventListener('click', () => {
            // Quitar 'active' de todos
            botonesFiltro.forEach(b => b.classList.remove('active'));
            // Poner 'active' al clickeado
            boton.classList.add('active');

            const filtro = boton.dataset.filtro;
            cargarPaquetes(filtro);
        });
    });

    // Carga inicial al abrir la página
    cargarPaquetes('todos');
});