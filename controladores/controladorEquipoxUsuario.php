<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseSala.php';

$idUsuario = usuarioConectado();

switch ($_POST['orden'] ?? '') {
    case 'obtenerSalaUsuario':
        $sala = Sala::activa($idUsuario);
        responder($sala ? ['asociado' => true, 'idPartida' => (int)$sala['idPartida']] : ['asociado' => false]);

    case 'registrarUsuarioEnEquipo':
        responder(Sala::unirse($idUsuario, (int)($_POST['idEquipo'] ?? 0)));

    case 'salirDeSala':
        responder(Sala::salir($idUsuario));

    default:
        responder(['error' => 'Orden no permitida.']);
}
