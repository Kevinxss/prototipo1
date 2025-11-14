<?php
session_start(); // Unirse a la sesión
include('../conexion.php'); // Subimos un nivel

// 1. Guardia de seguridad
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../login.html");
    exit;
}

// 2. Obtener datos de sesión
$idCliente = $_SESSION['id_usuario'];
$nombreCliente = htmlspecialchars($_SESSION['nombre']); // htmlspecialchars previene ataques XSS

// 3. Consultar datos frescos para rellenar los campos
$stmt = $conn->prepare("SELECT correo, numero_telefono FROM usuario WHERE id = ?");
$stmt->bind_param("i", $idCliente);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

$correoActual = htmlspecialchars($usuario['correo']);
$telefonoActual = htmlspecialchars($usuario['numero_telefono'] ?? ''); // ?? '' para evitar error si es NULL

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Celeris</title>
    <link rel="stylesheet" href="/paginaAmazon/styles/styles.css">
    
    <style>
        body { background-color: #f4f4f4; }
        .barraNavPerfil {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
            background-color: white;
            border-bottom: 1px solid #ddd;
        }
        .cajaPerfil {
            max-width: 500px;
            margin: 20px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
        }
        .saludoUsuario {
            font-size: 1.8em;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }
        .grupoForm {
            margin-bottom: 25px;
        }
        .grupoForm label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        .grupoForm input[type="text"],
        .grupoForm input[type="email"],
        .grupoForm input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
        }
        /* Mensajes de feedback */
        .mensaje {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .enlaceVolver {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
        }
        .mensajeExito { background-color: #d4edda; color: #155724; }
        .mensajeError { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <nav class="barraNavPerfil">
        <a href="contacto.php" class="boton botonPrimario" style="margin-right: 10px;">Contáctanos</a>
        <a href="cerrar_sesion.php" class="boton botonPrimario" style="background-color: #dc3545;">Cerrar sesión</a>
    </nav>

    <div class="cajaPerfil">
        <h1 class="saludoUsuario">Bienvenido, <?php echo $nombreCliente; ?></h1>

        <?php if (isset($_GET['exito'])): ?>
            <div class="mensaje mensajeExito">
                <?php
                    switch ($_GET['exito']) {
                        case 'clave': echo "¡Contraseña actualizada con éxito!"; break;
                        case 'telefono': echo "¡Teléfono actualizado con éxito!"; break;
                        case 'correo': echo "¡Correo actualizado con éxito!"; break;
                    }
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="mensaje mensajeError">
                <?php
                    switch ($_GET['error']) {
                        case 'noCoincide': echo "Error: Las nuevas contraseñas no coinciden."; break;
                        case 'claveIncorrecta': echo "Error: Tu contraseña actual es incorrecta."; break;
                    }
                ?>
            </div>
        <?php endif; ?>

        <form action="actualizarPerfil.php" method="POST">
            <input type="hidden" name="accion" value="contrasena">
            <div class="grupoForm">
                <label for="claveActual">Contraseña Actual</label>
                <input type="password" id="claveActual" name="claveActual" required>
            </div>
            <div class="grupoForm">
                <label for="claveNueva">Nueva Contraseña</label>
                <input type="password" id="claveNueva" name="claveNueva" required>
            </div>
            <div class="grupoForm">
                <label for="claveConfirmar">Confirmar Nueva Contraseña</label>
                <input type="password" id="claveConfirmar" name="claveConfirmar" required>
            </div>
            <button type="submit" class="boton botonPrimario" style="width: 100%;">Actualizar Contraseña</button>
        </form>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

        <form action="actualizarPerfil.php" method="POST">
            <input type="hidden" name="accion" value="telefono">
            <div class="grupoForm">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" value="<?php echo $telefonoActual; ?>">
            </div>
            <button type="submit" class="boton botonPrimario" style="width: 100%;">Actualizar Teléfono</button>
        </form>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

        <form action="actualizarPerfil.php" method="POST">
            <input type="hidden" name="accion" value="correo">
            <div class="grupoForm">
                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" value="<?php echo $correoActual; ?>">
            </div>
            <button type="submit" class="boton botonPrimario" style="width: 100%;">Actualizar Correo</button>
        </form>
        <a href="cliente.php" class="enlaceVolver">&larr; Volver a mis paquetes</a>
    </div>

</body>
</html>