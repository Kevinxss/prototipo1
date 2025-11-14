<?php
session_start(); // OBLIGATORIO para saber qué cliente es

// Guardia de seguridad: Si no hay sesión o no es 'cliente', lo saca.
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos - Celeris</title>
    <link rel="stylesheet" href="/paginaAmazon/styles/styles.css">
    
    <style>
        .cajaContacto {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .cajaContacto h1 {
            color: #007bff;
        }
        .grupoForm {
            margin-bottom: 20px;
        }
        .grupoForm label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .grupoForm select,
        .grupoForm textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box; /* Importante para que el padding no rompa el ancho */
        }
        .grupoForm textarea {
            height: 150px;
            resize: vertical;
        }
        .enlaceVolver {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="cajaContacto">
        <h1>Contáctanos</h1>
        <p>¿Tienes dudas o sugerencias? Escríbenos.</p>

        <form action="enviarComentario.php" method="POST">
            
            <div class="grupoForm">
                <label for="categoriaComentario">Categorías del comentario</label>
                <select id="categoriaComentario" name="categoriaComentario" required>
                    <option value="">-- Elige una categoría --</option>
                    <option value="duda">Duda general</option>
                    <option value="sugerencia">Sugerencia</option>
                    <option value="problema">Problema con un paquete</option>
                    <option value="reporte">Reportar un error</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="grupoForm">
                <label for="textoComentario">Escriba su comentario:</label>
                <textarea id="textoComentario" name="textoComentario" placeholder="Escriba su comentario y se va a enviar..." required></textarea>
            </div>

            <button type="submit" class="boton botonPrimario">Enviar</button>
        </form>

        <a href="cliente.php" class="enlaceVolver">&larr; Volver a mis paquetes</a>
    </div>

</body>
</html>