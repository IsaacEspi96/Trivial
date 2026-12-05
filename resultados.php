<?php

session_start();
require_once __DIR__ . '/includes/conexionBD.php';
require_once __DIR__ . '/modelos/PartidaModelo.php';

$idPartida = intval($_GET['idPartida'] ?? 0);
if ($idPartida <= 0) {
    die("Partida no válida.");
}

$conexion = conexionBD();
if (is_array($conexion)) {
    die("Error de conexión a la base de datos.");
}

$modelo = new PartidaModelo($conexion);

$jugadoresFinales = $modelo->calcularPuntuacion($idPartida);
$equiposFinales = array_values($modelo->calcularEquipos($jugadoresFinales));
$totalPreguntas = $modelo->contarPreguntas($idPartida);
$partidaTerminada = $modelo->estaTerminada($idPartida);

usort($jugadoresFinales, fn($a, $b) => $b['puntos'] <=> $a['puntos']);
usort($equiposFinales, fn($a, $b) => $b['puntos'] <=> $a['puntos']);

require_once __DIR__ . '/vistas/vistaResultados.php';
