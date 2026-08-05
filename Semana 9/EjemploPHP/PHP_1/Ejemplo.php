
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Primer Proyecto PHP</title>
</head>
<body>

    <h1>Bienvenido a mi servidor PHP</h1>

    <?php
        // Esto es un comentario en PHP
        $nombre = "Aldana"; 
        echo "<p>¡Hola, " . $nombre . "! El servidor PHP está activo y corriendo perfectamente.</p>";
        
        // Mostrar la fecha y hora actual
        date_default_timezone_set('America/Costa_Rica');
        echo "<p>La fecha de hoy es: " . date('d/m/Y g:i a') . "</p>";
    ?>

</body>
</html>