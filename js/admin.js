document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('empleadoForm');
    const reiniciarBtn = document.getElementById('reiniciarBtn');

    // Botón de reinicio
    reiniciarBtn.addEventListener('click', () => {
        form.reset();
    });

    // Botón de enviar
    form.addEventListener('submit', (e) => {
        e.preventDefault(); // Evita que el formulario se recargue

        // Recoger los datos del formulario
        const datos = {
            nombre: document.getElementById('nombre').value.trim(),
            apellido: document.getElementById('apellido').value.trim(),
            correo: document.getElementById('correo').value.trim(),
            contrasena: document.getElementById('contrasena').value.trim(),
            telefono: document.getElementById('telefono').value.trim(),
            fecha_nacimiento: document.getElementById('fecha_nacimiento').value,
            rol: document.getElementById('rol').value
        };

        // Enviar los datos a PHP usando fetch
        fetch('../admin/registrar_empleado.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datos),
        })
        .then(response => response.text())
        .then(data => {
            alert(data); // Muestra mensaje de éxito o error
            form.reset(); // Reinicia el formulario tras enviar
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hubo un error al registrar al empleado.');
        });
    });
});
