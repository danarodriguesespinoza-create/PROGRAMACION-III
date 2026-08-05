<?php
// 1. Incluir archivo externo
require_once('config.php');

// 2. Variables y asignación por referencia
$usuario = "Juan";
$precioBase = 150.00;
$precioFinal = &$precioBase; // Referencia a $precioBase

// 3. Modificar precio mediante función que recibe referencia
aplicarDescuento($precioFinal, 20); // Modifica $precioBase a 120.00

// 4. Array asociativo
$producto = [
    "nombre"    => "Laptop Gamer",
    "categoria" => "Electrónica",
    "precio"    => $precioBase
];

// 5. Variable Global y Superglobal ($_SERVER)
global $metodoHTTP;
$metodoHTTP = $_SERVER['REQUEST_METHOD'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= SITIO_NOMBRE ?></title>
</head>
<body>

  <!-- Evaluación e inserción en línea con <?= ?> -->
  <h1>Bienvenido, <?= $usuario ?> a <?= SITIO_NOMBRE ?></h1>

  <?php
    // Generación de HTML con echo e interpolación de variables {$var['clave']}
    echo "<p>Producto: {$producto['nombre']} (<strong>{$producto['categoria']}</strong>)</p>";
    
    // Salida formateada con printf (%f para flotante con 2 decimales, %s para string)
    printf("<p>Precio final: <b>%.2f USD</b> (Petición realizada mediante: %s)</p>", 
           $producto['precio'], $metodoHTTP);
  ?>

</body>
</html>