<?php
session_start();
include('../conexion.php'); // Sube un nivel para encontrar la conexión

// 1. Guardia de seguridad: ¿Es cliente y mandó el formulario (POST)?
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente' || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cliente.php");
    exit;
}

// 2. Obtener los datos (¡Usando camelCase!)
$idCliente = $_SESSION['id_usuario'];
$categoria = $_POST['categoriaComentario'];
$comentario = $_POST['textoComentario'];

// 3. Validar que los datos no estén vacíos
if (empty($idCliente) || empty($categoria) || empty($comentario)) {
    echo "Error: Todos los campos son obligatorios.";
    header("Refresh: 2; URL=contacto.php"); // Regresa a la pág. de contacto
    exit;
}

// 4. Insertar en la Base de Datos (¡De forma segura!)
$sql = "INSERT INTO comentariosContacto (id_cliente, categoria, comentario) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
// "iss" significa: (i)nteger, (s)tring, (s)tring
$stmt->bind_param("iss", $idCliente, $categoria, $comentario);

// 5. Ejecutar y dar retroalimentación
if ($stmt->execute()) {
    echo "¡Comentario enviado con éxito! Gracias por tu opinión.";
    // Redirigir a la página principal del cliente
    header("Refresh: 2; URL=cliente.php"); 
} else {
    echo "Error al guardar tu comentario. Por favor, inténtalo de nuevo.";
    header("Refresh: 2; URL=contacto.php");
}

$stmt->close();
$conn->close();
exit;
?>