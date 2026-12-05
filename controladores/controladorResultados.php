<?php

session_start();
require_once __DIR__ . '/../includes/conexionBD.php';
require_once __DIR__ . '/../modelos/PartidaModelo.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['idUsuario'])) {
    echo json_encode(['error' => 'Sesión no iniciada']);
    exit;
}

$idPartida = intval($_POST['idPartida'] ?? 0);
$orden = $_POST['orden'] ?? '';

if ($idPartida <= 0) {
    echo json_encode(['error' => 'Partida no válida']);
    exit;
}

require_once __DIR__ . '/../clases/claseJuego.php';

if (Juego::usuarioEnPartida($idPartida, $_SESSION['idUsuario']) !== true) {
    echo json_encode(['error' => 'No formas parte de esta partida.']);
    exit;
}

$conexion = conexionBD();
if (is_array($conexion)) {
    echo json_encode($conexion);
    exit;
}

switch ($orden) {

    case 'comprobarEstado':
        try {
            $modelo = new PartidaModelo($conexion);

            $consulta = $conexion->prepare(
                "SELECT fechaFin, TIMESTAMPDIFF(MINUTE, fechaInicio, NOW()) AS minutos
                 FROM partida WHERE idPartida = :id"
            );
            $consulta->execute([':id' => $idPartida]);
            $partida = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$partida) {
                echo json_encode(['error' => 'La partida no existe.']);
                break;
            }

            if ($partida['fechaFin'] !== null) {
                echo json_encode(['terminada' => true]);
                break;
            }

            $stmt = $conexion->prepare("
                SELECT COUNT(*)
                FROM equipoxpartida exp
                INNER JOIN equipoxusuario exu ON exp.idEquipo = exu.idEquipo
                WHERE exp.idPartida = :id
            ");
            $stmt->execute([':id' => $idPartida]);
            $totalJugadores = (int)$stmt->fetchColumn();

            $stmt = $conexion->prepare("
                SELECT COUNT(*)
                FROM respuestaalmacenada ra
                INNER JOIN partidaxpregunta pxp ON ra.idPartidaxPregunta = pxp.idPartidaxPregunta
                WHERE pxp.idPartida = :id
            ");
            $stmt->execute([':id' => $idPartida]);
            $totalRespuestas = (int)$stmt->fetchColumn();

            $esperadas = $totalJugadores * $modelo->contarPreguntas($idPartida);
            $tiempoAgotado = $partida['minutos'] !== null && $partida['minutos'] >= 5;
            $terminada = $esperadas > 0 && ($totalRespuestas >= $esperadas || $tiempoAgotado);

            if ($terminada) {
                $conexion->beginTransaction();

                $cierre = $conexion->prepare(
                    "UPDATE partida SET fechaFin = NOW() WHERE idPartida = :id AND fechaFin IS NULL"
                );
                $cierre->execute([':id' => $idPartida]);

                if ($cierre->rowCount() === 1) {
                    $jugadores = $modelo->calcularPuntuacion($idPartida);

                    $puntos = array_map(
                        fn($e) => $e['puntos'],
                        $modelo->calcularEquipos($jugadores)
                    );
                    $ganadores = array_keys($puntos, max($puntos));
                    $empate = count($ganadores) > 1;

                    $update = $conexion->prepare("
                        UPDATE usuario
                        SET aciertos = aciertos + ?, victorias = victorias + ?, derrotas = derrotas + ?
                        WHERE idUsuario = ?
                    ");

                    foreach ($jugadores as $j) {
                        $gana = in_array($j['idEquipo'], $ganadores);
                        $update->execute([
                            $j['aciertos'],
                            (int)(!$empate && $gana),
                            (int)(!$empate && !$gana),
                            $j['idUsuario']
                        ]);
                    }
                }

                $conexion->commit();
            }

            echo json_encode(['terminada' => $terminada]);
        } catch (PDOException $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            echo json_encode(['error' => 'Error al procesar los resultados.']);
        }
        break;
}
