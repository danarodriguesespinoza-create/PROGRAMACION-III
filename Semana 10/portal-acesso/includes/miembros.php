<?php
declare(strict_types=1);

$miembros = [
    ['nombre' => 'Ana Calderón Vargas',    'area' => 'Backend',  'nivel' => 'Intermedio'],
    ['nombre' => 'Aldana Carrera Rodríguez','area' => 'Frontend', 'nivel' => 'Avanzado'],
    ['nombre' => 'María Fernanda Solís',   'area' => 'Frontend', 'nivel' => 'Principiante'],
    ['nombre' => 'Carlos Mora Alfaro',     'area' => 'Backend',  'nivel' => 'Intermedio'],
    ['nombre' => 'Gabriela Ureña Castro',  'area' => 'Datos',    'nivel' => 'Avanzado']
];

function filtrarMiembros(array $miembros, string $texto, string $area): array
{
    $texto = trim($texto);
    return array_values(array_filter($miembros, function (array $miembro) use ($texto, $area): bool {
        $coincideTexto = $texto === '' || stripos($miembro['nombre'], $texto) !== false;
        $coincideArea = $area === '' || $miembro['area'] === $area;
        return $coincideTexto && $coincideArea;
    }));
}