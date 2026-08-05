<?php
declare(strict_types=1);

$clave = $_GET['clave'] ?? '';

if ($clave === '') {
    echo '<p>Agregue el parámetro <code>clave</code> a la dirección (ej: ?clave=Portal.2026).</p>';
} else {
    $hash = password_hash($clave, PASSWORD_DEFAULT);
    echo '<p>Hash generado para la clave:</p>';
    echo '<textarea rows="4" cols="80">' . htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') . '</textarea>';
}