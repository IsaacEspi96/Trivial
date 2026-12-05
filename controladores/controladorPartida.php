<?php
session_start();
require_once '../clases/clasePartida.php';
require_once '../clases/claseEquipo.php';
require_once '../clases/claseEquipoxUsuario.php';
require_once '../clases/claseEquipoxPartida.php';
require_once '../clases/claseJuego.php';
require __DIR__ . '/../includes/sesionApi.php';

function responder($datos)
{
    echo json_encode($datos);
    exit;
}

$idUsuario = (int)$_SESSION['idUsuario'];
$partida = new Partida((int)($_POST['idPartida'] ?? 0));

switch ($_POST['orden'] ?? '') {

    case 'listar':
        responder($partida->listar());

    case 'buscar':
        $datos = $partida->buscar();
        if (!$datos) {
            responder(['error' => 'La partida no existe.', 'eliminada' => true]);
        }
        if (!isset($datos['error'])) {
            $datos['esHost'] = (int)$datos['idUsuario'] === $idUsuario;
        }
        responder($datos);

    case 'getEquipos':
        responder($partida->getEquiposParticipantes());

    case 'getJugadores':
        responder($partida->getJugadoresDeLaPartida());

    case 'crear':
        $sala = (new EquipoxUsuario())->obtenerSalaUsuario($idUsuario);
        if (!empty($sala['asociado'])) {
            responder(['error' => 'Ya estás en una sala. Recarga la página.']);
        }

        $nombrePartida = trim($_POST['nombrePartida'] ?? '');
        $nombres = [trim($_POST['nombreEquipo1'] ?? ''), trim($_POST['nombreEquipo2'] ?? '')];

        if ($nombrePartida === '') {
            responder(['error' => 'El nombre de la partida es obligatorio.']);
        }
        if (in_array('', $nombres, true)) {
            responder(['error' => 'Los nombres de los equipos son obligatorios.']);
        }

        $partida->nombrePartida = $nombrePartida;
        $partida->idUsuario = $idUsuario;
        $resultado = $partida->insertar();
        if (isset($resultado['error'])) {
            responder($resultado);
        }
        $idPartida = (int)$resultado['exito_tecnico'];

        $equipos = [];
        foreach ($nombres as $nombre) {
            $equipo = new Equipo();
            $equipo->nombreEquipo = $nombre;
            $resultado = $equipo->crear();
            if (isset($resultado['error'])) {
                responder($resultado);
            }
            (new EquipoxPartida(null, $equipo->idEquipo, $idPartida))->insertar();
            $equipos[] = $equipo->idEquipo;
        }

        $resultado = (new EquipoxUsuario(null, $idUsuario, $equipos[0]))->registrarUsuarioEnEquipo();
        if (isset($resultado['error'])) {
            responder($resultado);
        }
        responder(['exito' => 'Sala creada correctamente.']);

    case 'iniciar':
        $datos = $partida->buscar();
        if (!$datos || isset($datos['error'])) {
            responder(['error' => 'La partida no existe.']);
        }
        if ((int)$datos['idUsuario'] !== $idUsuario) {
            responder(['error' => 'Solo el creador de la partida puede iniciarla.']);
        }
        if ($partida->contarEquiposConJugadores() !== 2) {
            responder(['error' => 'Los dos equipos necesitan al menos un jugador.']);
        }
        $conexion = conexionBD();
        if (is_array($conexion)) {
            responder($conexion);
        }
        $error = Juego::asegurarPreguntas($conexion, $partida->idPartida);
        if ($error !== null) {
            responder($error);
        }
        responder($partida->iniciarPartida());

    default:
        responder(['error' => 'Orden no permitida.']);
}