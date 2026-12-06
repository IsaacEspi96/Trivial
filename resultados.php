<?php
require __DIR__ . '/includes/accesoPartida.php';

$jugadoresFinales = Partida::puntuacion($idPartida);
$equiposFinales = array_values(Partida::puntosPorEquipo($jugadoresFinales));
$totalPreguntas = Partida::contarPreguntas($idPartida);
$partidaTerminada = $partida['fechaFin'] !== null;

usort($jugadoresFinales, fn($a, $b) => $b['puntos'] <=> $a['puntos']);
usort($equiposFinales, fn($a, $b) => $b['puntos'] <=> $a['puntos']);

$titulo = 'Trivialocal - Resultados';
$estilos = ['resultados'];
$scripts = ['resultados'];

require __DIR__ . '/vistas/vistaResultados.php';
