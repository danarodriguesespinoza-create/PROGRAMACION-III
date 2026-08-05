<?php
declare(strict_types=1);

$usuarios = [
    'aldana.carrera@castrocarazo.ac.cr' => [
        'nombre' => 'Aldana Carrera Rodríguez',
        'rol'    => 'Estudiante',
        // Hash oficial para la contraseña: Portal.2026
        'hash'   => password_hash('Portal.2026', PASSWORD_DEFAULT)
    ]
];

function buscarUsuario(string $correo): ?array
{
    global $usuarios;
    $correo = strtolower(trim($correo));
    return $usuarios[$correo] ?? null;
}