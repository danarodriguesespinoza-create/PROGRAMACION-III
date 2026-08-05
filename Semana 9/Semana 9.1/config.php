<?php
// Constante global
define('SITIO_NOMBRE', 'Mi Tienda Web');

// Función con paso de parámetro por referencia (&)
function aplicarDescuento(&$precio, $porcentaje) {
    $precio -= ($precio * ($porcentaje / 100));
}
?>