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

$conexion = conexionBD();
if (is_array($conexion)) {
    echo json_encode($conexion);
    exit;
}

switch ($orden) {

    case 'comprobarEstado':
        try {
            $modelo = new PartidaModelo($conexion);

            if ($modelo->estaTerminada($idPartida)) {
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
            $terminada = $esperadas > 0 && $totalRespuestas >= $esperadas;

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
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'registrarSalidaUsuario':
        try {
            $idUsuario = (int)$_SESSION['idUsuario'];
            $conexion->beginTransaction();

            $stmtSalir = $conexion->prepare("DELETE FROM equipoxusuario WHERE idUsuario = :idUsuario");
            $stmtSalir->execute([':idUsuario' => $idUsuario]);

            $stmtContarQuedan = $conexion->prepare("
                SELECT COUNT(exu.idUsuario) 
                FROM equipoxpartida exp
                INNER JOIN equipoxusuario exu ON exp.idEquipo = exu.idEquipo
                WHERE exp.idPartida = :idPartida
            ");
            $stmtContarQuedan->execute([':idPartida' => $idPartida]);
            $jugadoresRestantes = (int)$stmtContarQuedan->fetchColumn();

            if ($jugadoresRestantes === 0) {
                $stmtBorrarRespuestas = $conexion->prepare("
                    DELETE ra FROM respuestaalmacenada ra
                    INNER JOIN partidaxpregunta pxp ON ra.idPartidaxPregunta = pxp.idPartidaxPregunta
                    WHERE pxp.idPartida = :idPartida
                ");
                $stmtBorrarRespuestas->execute([':idPartida' => $idPartida]);

                $stmtBorrarPreguntas = $conexion->prepare("DELETE FROM partidaxpregunta WHERE idPartida = :idPartida");
                $stmtBorrarPreguntas->execute([':idPartida' => $idPartida]);

                $stmtObtenerEquipos = $conexion->prepare("SELECT idEquipo FROM equipoxpartida WHERE idPartida = :idPartida");
                $stmtObtenerEquipos->execute([':idPartida' => $idPartida]);
                $equiposDeLaPartida = $stmtObtenerEquipos->fetchAll(PDO::FETCH_COLUMN);

                $stmtBorrarEquiposPartida = $conexion->prepare("DELETE FROM equipoxpartida WHERE idPartida = :idPartida");
                $stmtBorrarEquiposPartida->execute([':idPartida' => $idPartida]);

                if (!empty($equiposDeLaPartida)) {
                    $inQuery = implode(',', array_fill(0, count($equiposDeLaPartida), '?'));
                    $stmtBorrarEquiposFisicos = $conexion->prepare("DELETE FROM equipo WHERE idEquipo IN ($inQuery)");
                    $stmtBorrarEquiposFisicos->execute($equiposDeLaPartida);
                }

                $stmtBorrarSala = $conexion->prepare("DELETE FROM partida WHERE idPartida = :idPartida");
                $stmtBorrarSala->execute([':idPartida' => $idPartida]);
            }

            $conexion->commit();
            echo json_encode(['exito' => true, 'usuarios_quedan' => $jugadoresRestantes]);
        } catch (PDOException $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
}
