<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseSala.php';
require_once __DIR__ . '/../clases/clasePartida.php';

$idUsuario = usuarioConectado();
$idPartida = (int)($_POST['idPartida'] ?? 0);

switch ($_POST['orden'] ?? '') {
    case 'listar':
        responder(Partida::abiertas());

    case 'buscar':
        $partida = Partida::buscar($idPartida);
        if (!$partida) {
            responder(['error' => 'La partida no existe.', 'eliminada' => true]);
        }
        $partida['esHost'] = (int)$partida['idUsuario'] === $idUsuario;
        responder($partida);

    case 'getEquipos':
        responder(Sala::equipos($idPartida));

    case 'getJugadores':
        responder(Sala::jugadores($idPartida));

    case 'crear':
        $nombrePartida = trim($_POST['nombrePartida'] ?? '');
        $equipos = [trim($_POST['nombreEquipo1'] ?? ''), trim($_POST['nombreEquipo2'] ?? '')];

        if ($nombrePartida === '' || mb_strlen($nombrePartida) > 100) {
            responder(['error' => 'El nombre de la sala es obligatorio (máx. 100).']);
        }
        foreach ($equipos as $nombre) {
            if ($nombre === '' || mb_strlen($nombre) > 50) {
                responder(['error' => 'Los nombres de los equipos son obligatorios (máx. 50).']);
            }
        }
        responder(Sala::crear($idUsuario, $nombrePartida, $equipos));

    case 'iniciar':
        responder(Partida::iniciar($idPartida, $idUsuario));

    default:
        responder(['error' => 'Orden no permitida.']);
}
