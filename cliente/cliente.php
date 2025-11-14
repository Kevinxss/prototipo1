<?php
session_start(); // Unirse a la sesión que inició el login

// Guardia de seguridad: Si no hay sesión o no es 'cliente', lo saca.
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../login.html"); // Redirige al login
    exit;
}

// Si llegó hasta aquí, es un cliente logueado.
$nombre_cliente = htmlspecialchars($_SESSION['nombre']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Cliente - Celeris</title>
    <link rel="stylesheet" href="cliente.css">
</head>

<body>

    <header class="navbar">
        <div class="navbar-left">
            <span class="navbar-username"><?php echo $nombre_cliente; ?></span>
        </div>
        <div class="navbar-right">
            <a href="perfil.php" class="nav-button">Ver perfil</a>
            <a href="contacto.php" class="nav-button">Contáctanos</a>
            <a href="cerrar_sesion.php" class="nav-button nav-button-danger">Cerrar sesión</a>
        </div>
    </header>

    <main class="container">
        <div class="registro-section">
            <form action="registrar_paquete.php" method="POST">
                <label for="codigo_paquete">Ingresar código:</label>
                <input type="text" id="codigo_paquete" name="codigo_paquete" placeholder="Ej: PQT-12345">
                <button type-="submit" class="btn btn-primary">Registrar paquete</button>
            </form>
        </div>

        <div class="paquetes-section">
            <h2>Lista de paquetes</h2>
            <div class="filtros">
                <button id="btn-todos" class="btn-filtro active" data-filtro="todos">Ver todos</button>
                <button id="btn-pendientes" class="btn-filtro" data-filtro="pendientes">Ver pendientes</button>
                <button id="btn-realizados" class="btn-filtro" data-filtro="realizados">Ver realizados</button>
            </div>

            <div id="lista-paquetes-container" class="lista-paquetes">
                <p>Cargando paquetes...</p>
            </div>
        </div>
    </main>

    <script src="cliente.js"></script>
</body>

</html>