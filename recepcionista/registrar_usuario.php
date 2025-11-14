<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$servidor = "localhost";
$usuario_db= "root";
$constrasena_db ="";
$nombre_db = "paqueteria";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    //conexion
    $conn = new mysqli($servidor, $usuario_db, $constrasena_db, $nombre_db);

    if($conn -> connect_error){
        die("conexion fallida: ".$conn->connect_error);
    }
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $password = $_POST['password'];

    $rol = 'cliente';

    $contrasena_hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuario(nombre, apellido, correo, contrasena, fecha_nacimiento, numero_telefono, rol) VALUES 
    (?,?,?,?,?,?,?)";

    $stm = $conn->prepare($sql);

    if($stm === false){
        die("Error al preparar la consulta". $conn->error);
    }

    $stm ->bind_param("sssssss",
    $nombre, 
    $apellido,
    $correo,
    $contrasena_hash,
    $fecha_nacimiento,
    $telefono,
    $rol
    );

    if ($stm->execute()) {
        echo "¡Usuario registrado exitosamente!";
        // Opcionalmente, puedes redirigir al login:
        header("Location: recepcion.html");
        exit;
    } else {
        // Manejar errores comunes, como duplicados
        if ($conn->errno == 1062) {
            echo "Error: El correo electrónico o el número de teléfono ya están registrados.";
        } else {
            echo "Error al registrar el usuario: " . $stm->error;
        }
    }

    // 9. Cerrar conexiones
    $stm->close();
    $conn->close();

} else {
    // Si alguien intenta acceder al archivo PHP directamente
    echo "Acceso no permitido.";


}
?>