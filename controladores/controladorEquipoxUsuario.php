<?php
session_start();
require_once '../clases/claseEquipoxUsuario.php';
require __DIR__ . '/../includes/sesionApi.php';

$idUsuario = (int)$_SESSION['idUsuario'];

switch ($_POST['orden'] ?? '') {

    case 'obtenerSalaUsuario':
        echo json_encode((new EquipoxUsuario())->obtenerSalaUsuario($idUsuario));
        break;

    case 'registrarUsuarioEnEquipo':
        $idEquipo = (int)($_POST['idEquipo'] ?? 0);
        if ($idEquipo <= 0) {
            echo json_encode(['error' => 'El equipo no es válido.']);
            break;
        }
        echo json_encode((new EquipoxUsuario(null, $idUsuario, $idEquipo))->registrarUsuarioEnEquipo());
        break;

    case 'salirDeSala':
        echo json_encode(EquipoxUsuario::salirDeSala($idUsuario));
        break;

    default:
        echo json_encode(['error' => 'Orden no permitida.']);
}