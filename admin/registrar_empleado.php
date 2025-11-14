<?php
// Habilitar los encabezados para recibir JSON desde fetch
header("Content-Type: application/json; charset=UTF-8");

// Incluir conexión
include('../conexion.php');

// Leer los datos enviados desde el formulario (JSON)
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validar que existan todos los campos necesarios
if (
    !isset($data['nombre'], $data['apellido'], $data['correo'],
    $data['contrasena'], $data['telefono'], $data['fecha_nacimiento'], $data['rol'])
) {
    echo json_encode("Error: faltan datos obligatorios.");
    exit;
}

// Escapar variables para evitar inyección SQL
$nombre = mysqli_real_escape_string($conn, $data['nombre']);
$apellido = mysqli_real_escape_string($conn, $data['apellido']);
$correo = mysqli_real_escape_string($conn, $data['correo']);
$contrasena = password_hash($data['contrasena'], PASSWORD_DEFAULT); // Encriptar contraseña
$telefono = mysqli_real_escape_string($conn, $data['telefono']);
$fecha_nacimiento = mysqli_real_escape_string($conn, $data['fecha_nacimiento']);
$rol_empleado = strtolower(mysqli_real_escape_string($conn, $data['rol']));

// Determinar rol general del usuario (siempre será "empleado" en este caso)
$rol_usuario = "empleado";

// Verificar si el correo ya existe
$checkCorreo = "SELECT id FROM usuario WHERE correo = '$correo'";
$result = mysqli_query($conn, $checkCorreo);

if (mysqli_num_rows($result) > 0) {
    echo json_encode("Error: el correo ya está registrado.");
    exit;
}

// Insertar en tabla usuario
$sql_usuario = "INSERT INTO usuario (nombre, apellido, correo, contrasena, fecha_nacimiento, numero_telefono, rol)
                VALUES ('$nombre', '$apellido', '$correo', '$contrasena', '$fecha_nacimiento', '$telefono', '$rol_usuario')";

if (mysqli_query($conn, $sql_usuario)) {
    $id_usuario = mysqli_insert_id($conn); // Obtener el ID del nuevo usuario

    // Insertar en tabla empleado
    $sql_empleado = "INSERT INTO empleado (id_usuario, rol)
                     VALUES ('$id_usuario', '$rol_empleado')";

    if (mysqli_query($conn, $sql_empleado)) {
        echo json_encode("Empleado registrado correctamente.");
        header("Location: ../index.html");
        exit;

    } else {
        // Si falla al crear el empleado, eliminar usuario para mantener consistencia
        mysqli_query($conn, "DELETE FROM usuario WHERE id = '$id_usuario'");
        echo json_encode("Error al registrar el empleado en la tabla 'empleado'.");
    }
} else {
    echo json_encode("Error al registrar el usuario en la tabla 'usuario'.");
}

// Cerrar conexión
mysqli_close($conn);
?>
