<?php
session_start();
include('../conexion.php'); // Sube un nivel para encontrar la conexión

// 1. Guardia de seguridad: ¿Es cliente y mandó el formulario?
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente' || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cliente.php");
    exit;
}

$idCliente = $_SESSION['id_usuario'];
$codigoPaquete = $_POST['codigoPaquete']; // Este 'codigoPaquete' viene del form

// 3. Validar que el código no esté vacío y sea un número
if (empty($codigoPaquete) || !is_numeric($codigoPaquete)) {
    echo "Error: El código ingresado no es válido.";
    header("Refresh: 2; URL=cliente.php");
    exit;
}

// 4. La Lógica de Vinculación (¡Segura!)
// Actualizamos el registro_paquete...
// SÓLO SI el ID coincide Y (AND) el paquete NO TIENE dueño (id_cliente ES NULL).
$sql = "UPDATE registro_paquete 
        SET id_cliente = ? 
        WHERE id = ? AND id_cliente IS NULL";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $idCliente, $codigoPaquete);
$stmt->execute();

// Verificar el resultado
if ($stmt->affected_rows > 0) {
    // ¡Éxito! 1 fila fue actualizada
    echo "¡Paquete vinculado a tu cuenta exitosamente!";
} else {
    // 0 filas actualizadas.
    // Esto pasa si el código no existe o si el paquete YA tiene un dueño.
    echo "Error: El código no es válido o el paquete ya fue reclamado.";
}

$stmt->close();
$conn->close();

// 6. Regresar al panel de cliente después de 2 segundos
header("Refresh: 2; URL=cliente.php");
exit;
?>