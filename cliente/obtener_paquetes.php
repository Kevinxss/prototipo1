<?php
session_start();
include('../conexion.php'); // Sube un nivel para encontrar la conexión

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente') {
    http_response_code(403); // Prohibido
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

// Obtenemos los datos de la sesión y el filtro
$idCliente = $_SESSION['id_usuario'];
$filtro = $_GET['filtro'] ?? 'todos';

// Base de la consulta
// Unimos registro_paquete (rp) con paquete (p)
// Usamos LEFT JOIN para registro_entrega (re) para saber si ya se entregó
$sql = "SELECT 
            p.contenido, 
            p.peso_kg, 
            rp.fecha_registro, 
            re.fecha_entrega 
        FROM 
            registro_paquete rp
        JOIN 
            paquete p ON rp.id_paquete = p.id
        LEFT JOIN 
            registro_entrega re ON rp.id = re.id_registro_paquete
        WHERE 
            rp.id_cliente = ?"; // Solo paquetes de ESTE cliente

// Añadir lógica de filtros
switch ($filtro) {
    case 'pendientes':
        $sql .= " AND re.id IS NULL"; // 're.id' es NULL si no hay entrega
        break;
    case 'realizados':
        $sql .= " AND re.id IS NOT NULL"; // 're.id' NO es NULL si hay entrega
        break;
    case 'todos':
    default:
        // No se añade nada, trae todos
        break;
}

$sql .= " ORDER BY rp.fecha_registro DESC"; // Ordenar por más nuevo

// Preparar y ejecutar la consulta de forma segura
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idCliente);
$stmt->execute();
$resultado = $stmt->get_result();

$paquetes = $resultado->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();

// Devolver los resultados como JSON
header('Content-Type: application/json');
echo json_encode($paquetes);
?>