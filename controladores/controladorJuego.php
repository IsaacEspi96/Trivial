<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseSala.php';
require_once __DIR__ . '/../clases/clasePartida.php';
require_once __DIR__ . '/../clases/claseJuego.php';

$idUsuario = usuarioConectado();
$idPartida = (int)($_POST['idPartida'] ?? 0);
$partida = Partida::buscar($idPartida);

if (!$partida || $partida['fechaInicio'] === null || !Sala::tieneJugador($idPartida, $idUsuario)) {
    responder(['error' => 'No puedes acceder a esta partida.']);
}

switch ($_POST['orden'] ?? '') {
    case 'cargarPreguntas':
        responder(Juego::preguntas($idPartida, $idUsuario));

    case 'responder':
        responder(Juego::responder(
            $idPartida,
            $idUsuario,
            (int)($_POST['idPartidaxPregunta'] ?? 0),
            (int)($_POST['idRespuesta'] ?? 0),
            max(0, (int)($_POST['tiempoRespuesta'] ?? 0))
        ));

    default:
        responder(['error' => 'Orden no permitida.']);
}
