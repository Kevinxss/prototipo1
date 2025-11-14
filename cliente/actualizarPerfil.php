<?php
session_start();
include('../conexion.php'); // Sube un nivel para encontrar la conexión

// 1. Guardia de seguridad: ¿Es cliente y mandó el formulario (POST)?
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente' || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cliente.php");
    exit;
}

// 2. Obtener datos comunes
$idCliente = $_SESSION['id_usuario'];
$accion = $_POST['accion'] ?? ''; // 'contrasena', 'telefono', o 'correo'

// 3. Un "switch" para manejar cada acción por separado
switch ($accion) {
    // --- CASO 1: ACTUALIZAR CONTRASEÑA ---
    case 'contrasena':
        $claveActual = $_POST['claveActual'];
        $claveNueva = $_POST['claveNueva'];
        $claveConfirmar = $_POST['claveConfirmar'];

        // 3.1. Validar que las nuevas coincidan
        if ($claveNueva !== $claveConfirmar) {
            header("Location: perfil.php?error=noCoincide");
            exit;
        }

        // 3.2. Verificar la contraseña actual
        $stmt = $conn->prepare("SELECT contrasena FROM usuario WHERE id = ?");
        $stmt->bind_param("i", $idCliente);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $hash_bd = $usuario['contrasena'];

        // 3.3. Comparar la clave actual con la de la BD
        if (password_verify($claveActual, $hash_bd)) {
            // ¡Correcto! Hashear la nueva clave
            $nuevoHash = password_hash($claveNueva, PASSWORD_DEFAULT);

            // 3.4. Actualizar en la BD
            $stmt_update = $conn->prepare("UPDATE usuario SET contrasena = ? WHERE id = ?");
            $stmt_update->bind_param("si", $nuevoHash, $idCliente);
            $stmt_update->execute();
            header("Location: perfil.php?exito=clave");
        } else {
            // Error, la clave actual no es correcta
            header("Location: perfil.php?error=claveIncorrecta");
        }
        $stmt->close();
        break;

    // --- CASO 2: ACTUALIZAR TELÉFONO ---
    case 'telefono':
        $telefono = $_POST['telefono'];
        $stmt = $conn->prepare("UPDATE usuario SET numero_telefono = ? WHERE id = ?");
        $stmt->bind_param("si", $telefono, $idCliente);
        $stmt->execute();
        header("Location: perfil.php?exito=telefono");
        $stmt->close();
        break;

    // --- CASO 3: ACTUALIZAR CORREO ---
    case 'correo':
        $correo = $_POST['correo'];
        $stmt = $conn->prepare("UPDATE usuario SET correo = ? WHERE id = ?");
        $stmt->bind_param("si", $correo, $idCliente);
        $stmt->execute();
        header("Location: perfil.php?exito=correo");
        $stmt->close();
        break;

    default:
        // Si la acción no es válida, solo regresa
        header("Location: perfil.php");
        break;
}

$conn->close();
exit;
?>