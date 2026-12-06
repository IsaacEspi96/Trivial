<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../clases/claseSala.php';
require_once __DIR__ . '/../clases/clasePartida.php';

$idPartida = (int)($_GET['idPartida'] ?? 0);
$partida = Partida::buscar($idPartida);

if (
    !isset($_SESSION['idUsuario']) ||
    !$partida ||
    $partida['fechaInicio'] === null ||
    !Sala::tieneJugador($idPartida, $_SESSION['idUsuario'])
) {
    header('Location: buscadorSala.php');
    exit;
}
