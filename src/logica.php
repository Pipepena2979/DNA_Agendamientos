<?php
// src/logica.php
// Punto 1: Lógica de programación en PHP para agendamientos
// Filtrar agendamientos pendientes, agrupar por sede y retornar JSON.

header('Content-Type: application/json; charset=utf-8');

// Arreglo base según el enunciado de la prueba
$agendamientos = [
    ["estudiante" => "Juan",   "sede" => "Bogotá",   "estado" => "pendiente", "fecha" => "2025-02-10"],
    ["estudiante" => "María",  "sede" => "Cali",     "estado" => "asistido",  "fecha" => "2025-02-11"],
    ["estudiante" => "Andrés", "sede" => "Medellín", "estado" => "cancelado", "fecha" => "2025-02-12"],
    ["estudiante" => "Laura",  "sede" => "Bogotá",   "estado" => "pendiente", "fecha" => "2025-02-13"],
    ["estudiante" => "Felipe Peña",  "sede" => "Soacha",   "estado" => "pendiente", "fecha" => "2025-11-26"],
];

// 1. Filtrar agendamientos pendientes
$pendientes = array_filter($agendamientos, function ($item) {
    return strtolower($item['estado']) === 'pendiente';
});

// 2. Agrupar pendientes por sede
$agrupadosPorSede = [];
foreach ($pendientes as $ag) {
    $sede = $ag['sede'];
    if (!isset($agrupadosPorSede[$sede])) {
        $agrupadosPorSede[$sede] = [];
    }
    $agrupadosPorSede[$sede][] = $ag;
}

// 3. Retornar el resultado como JSON
echo json_encode($agrupadosPorSede, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
