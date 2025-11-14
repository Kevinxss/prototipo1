<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$baseDeDatos = "paqueteria";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $baseDeDatos);

// Revisar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
