<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseSala.php';
require_once __DIR__ . '/../clases/clasePartida.php';

$idUsuario = usuarioConectado();
$idPartida = (int)($_POST['idPartida'] ?? 0);

if (!Sala::tieneJugador($idPartida, $idUsuario)) {
    responder(['error' => 'No formas parte de esta partida.']);
}
if (($_POST['orden'] ?? '') !== 'comprobarEstado') {
    responder(['error' => 'Orden no permitida.']);
}

responder(Partida::cerrarSiCorresponde($idPartida));
