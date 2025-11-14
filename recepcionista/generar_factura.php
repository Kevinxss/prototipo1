<?php
// Mostrar errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Configuración de la Base de Datos
$servidor = "localhost"; 
$usuario_db = "root";
$contrasena_db = "";
$nombre_db = "paqueteria";

// 2. Verificar que se envían datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Obtener los datos del formulario HTML
    
    
    $id_registro_paquete = (int)$_POST['id_registro_paquete']; 
    
    // El total real (del campo oculto 'hidden')
    $total_a_pagar = (float)$_POST['total_a_pagar']; 
    
    // El tipo de pago (ej: "efectivo" o "tarjeta")
    $tipo_pago = $_POST['tipo_pago'];
    
    // La cantidad que el cliente te dio
    $cantidad_pagada = (float)$_POST['cantidad_pagada'];

    // 4. Lógica de Negocio y Cálculo
    $cambio = $cantidad_pagada - $total_a_pagar;

    // Validar si el pago es suficiente
    if ($cantidad_pagada < $total_a_pagar) {
        die("Error: La cantidad pagada ($" . number_format($cantidad_pagada, 2) . ") es menor que el total a pagar ($" . number_format($total_a_pagar, 2) . ").");
    }

    // 5. Guardar en la Base de Datos
    
    // Crear la conexión
    $conn = new mysqli($servidor, $usuario_db, $contrasena_db, $nombre_db);
    
    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Preparar la consulta SQL para la nueva tabla 'factura'
    $sql = "INSERT INTO factura (id_registro_paquete, tipo_pago, cantidad_recibida, cambio_devuelto) 
            VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    
    
    $stmt->bind_param("isdd", 
        $id_registro_paquete, 
        $tipo_pago, 
        $cantidad_pagada, 
        $cambio
    );

    // Ejecutar la sentencia
    if ($stmt->execute()) {
        // Los datos se guardaron con éxito en la BD
        $id_factura_nueva = $conn->insert_id; // Obtenemos el ID de la factura recién creada
    } else {
        // Manejar errores (ej. duplicado en id_registro_paquete)
        if ($conn->errno == 1062) {
            die("Error: Ya existe una factura para este registro de paquete.");
        } else {
            die("Error al guardar la factura: " . $stmt->error);
        }
    }
    
    // Cerrar conexiones
    $stmt->close();
    $conn->close();

    

} else {
    die("Acceso no permitido. Debes completar el formulario de cobro.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura Generada</title>
    <style>
       
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .factura { background-color: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 350px; padding: 2rem; }
        .factura h1 { color: #28a745; text-align: center; margin-top: 0; }
        .factura p { font-size: 1.1rem; line-height: 1.6; margin: 10px 0; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .factura p strong { color: #333; display: inline-block; width: 150px; }
        .factura .cambio { font-size: 1.3rem; font-weight: bold; color: #086972; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="factura">
        <h1>¡Pago Confirmado!</h1>
        
        <p><strong>Factura No.:</strong> <?php echo $id_factura_nueva; ?></p>
        
        <p><strong>Total a Pagar:</strong> $<?php echo number_format($total_a_pagar, 2); ?></p>
        <p><strong>Método de Pago:</strong> <?php echo htmlspecialchars($tipo_pago); ?></p>
        <p><strong>Cantidad Pagada:</strong> $<?php echo number_format($cantidad_pagada, 2); ?></p>
        
        <p class="cambio">
            <strong>Cambio a devolver:</strong> 
            $<?php echo number_format($cambio, 2); ?>
        </p>

    </div>

</body>
</html>