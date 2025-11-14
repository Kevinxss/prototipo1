<?php
session_start();
include('../conexion.php');

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente' || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cliente.php");
    exit;
}

$idCliente = $_SESSION['id_usuario'];
$codigo_paquete = $_POST['codigo_paquete']; // ¡Aquí habría que limpiar y validar este código!

// Ejemplo de consulta (¡AJUSTAR SEGÚN LA LÓGICA REAL!):
// Asignamos el id_cliente al registro_paquete donde el ID coincida y no tenga cliente
$sql = "UPDATE registro_paquete SET id_cliente = ? WHERE id = ? AND id_cliente IS NULL";

$stmt = $conn->prepare($sql);
// Asumiendo que el código es numérico (id). Si es un código de texto, cambia "i" por "s".
$stmt->bind_param("ii", $idCliente, $codigo_paquete); 
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Paquete registrado a tu cuenta exitosamente.";
    // Aquí podrías agregar un mensaje de éxito
} else {
    echo "Error: El código no es válido o el paquete ya tiene dueño.";
    // Aquí un mensaje de error
}

$stmt->close();
$conn->close();

// Esperar 2 segundos y redirigir
header("Refresh: 2; URL=cliente.php");
exit;
?>