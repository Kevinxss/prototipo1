<?php
// Mostrar todos los errores (útil para depurar)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Configuración de la Base de Datos
$servidor = "127.0.0.1"; 
$usuario_db = "root";
$contrasena_db = "";
$nombre_db = "paqueteria";

// 2. Verificar que se envían datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Crear la conexión
    $conn = new mysqli($servidor, $usuario_db, $contrasena_db, $nombre_db);

    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // 3. Obtener datos del formulario

    $peso = $_POST['peso_kg'];
    $dimX = $_POST['dimensionX_cm'];
    $dimY = $_POST['dimensionY_cm'];
    $dimZ = $_POST['dimensionZ_cm'];
    $contenido = $_POST['contenido'];

    // 4. Lógica especial para el Checkbox
    
    
    $fragil = isset($_POST['fragil']) ? 1 : 0; // 1 si está marcado, 0 si no
    
    // 5. Preparar la consulta SQL para la tabla 'paquete'
    $sql = "INSERT INTO paquete (peso_kg, dimensionX_cm, dimensionY_cm, dimensionZ_cm, fragil, contenido) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    // 6. Vincular parámetros
   
    $stmt->bind_param("ddddis", 
        $peso, 
        $dimX, 
        $dimY, 
        $dimZ, 
        $fragil, 
        $contenido
    );

    // 7. Ejecutar la sentencia
    if ($stmt->execute()) {
   
        $nuevo_paquete_id = $conn->insert_id;
        
        echo "¡Paquete registrado con éxito!";
        echo "<br>El ID del nuevo paquete es: " . $nuevo_paquete_id;
        echo "<br>Necesitarás este ID para la tabla 'registro_paquete'.";

    } else {
        echo "Error al registrar el paquete: " . $stmt->error;
    }

    // 8. Cerrar conexiones
    $stmt->close();
    $conn->close();

} else {
    
    echo "Acceso no permitido. Debes llenar el formulario.";
}
?>