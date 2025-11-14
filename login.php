<?php
// ¡Paso 1: Iniciar la sesión SIEMPRE al principio!
session_start();

include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contrasena_form = $_POST['contrasena']; // Contraseña del formulario

    // ¡Paso 2: Usar consultas preparadas para seguridad!
    // Usamos el estilo Orientado a Objetos de 'conexion.php' ($conn)
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();
        $hash_bd = $usuario['contrasena']; // Contraseña de la BD

        $coincide = false;

        // Detectar si la contraseña guardada está en hash o texto plano
        if (preg_match('/^\$2y\$/', $hash_bd)) {
            $coincide = password_verify($contrasena_form, $hash_bd);
        } else {
            $coincide = ($contrasena_form === $hash_bd);
        }

        if ($coincide) {
            // ¡Paso 3: Guardar datos en la SESIÓN!
            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            // --- Lógica de Redirección (esta parte estaba bien) ---
            if ($usuario['rol'] == 'empleado') {
                $stmt_rol = $conn->prepare("SELECT rol FROM empleado WHERE id_usuario = ?");
                $stmt_rol->bind_param("i", $usuario['id']);
                $stmt_rol->execute();
                $resultadoRol = $stmt_rol->get_result();

                if ($resultadoRol->num_rows == 1) {
                    $fila = $resultadoRol->fetch_assoc();
                    $rolEmpleado = strtolower($fila['rol']);

                    switch ($rolEmpleado) {
                        case 'admin':
                            header("Location: admin/admin.html");
                            exit;
                        case 'bodega':
                            header("Location: bodega/bodega.html");
                            exit;
                        case 'recepcionista':
                            header("Location: recepcionista/recepcion.html");
                            exit;
                        case 'transportista':
                            header("Location: transportista/transporte.html");
                            exit;
                        default:
                            echo "Rol de empleado no reconocido.";
                            exit;
                    }
                } else {
                    echo "Error al obtener el rol del empleado.";
                }
                $stmt_rol->close();
            } elseif ($usuario['rol'] == 'cliente') {
                // Lo dirigimos a tu nueva página de cliente
                header("Location: cliente/cliente.php");
                exit;
            } else {
                echo "Rol de usuario no válido.";
            }
        } else {
            echo "❌ Contraseña incorrecta.";
        }
    } else {
        echo "❌ Correo no registrado.";
    }

    $stmt->close();
    $conn->close();
}
?>