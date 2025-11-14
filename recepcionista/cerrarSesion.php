<?php
session_start(); // Se une a la sesión existente
session_unset(); // Libera todas las variables de sesión
session_destroy(); // Destruye la sesión

// Redirige al login
header("Location: ../login.html");
exit;
?>