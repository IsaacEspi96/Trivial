<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Partida
{
    const NUM_PREGUNTAS = 10;
    const MINUTOS_MAXIMOS = 5;

    private static function consultar($sql, $parametros = [])
    {
        $consulta = conexionBD()->prepare($sql);
        $consulta->execute($parametros);
        return $consulta;
    }

    public static function abiertas()
    {
        return self::consultar('SELECT * FROM partida WHERE fechaInicio IS NULL AND fechaFin IS NULL')->fetchAll();
    }

    public static function buscar($idPartida)
    {
        return self::consultar('SELECT * FROM partida WHERE idPartida = ?', [$idPartida])->fetch();
    }

    public static function iniciar($idPartida, $idUsuario)
    {
        $conexion = conexionBD();
        $conexion->beginTransaction();
        $partida = self::consultar('SELECT * FROM partida WHERE idPartida = ? FOR UPDATE', [$idPartida])->fetch();
        $error = null;

        if (!$partida) {
            $error = 'La partida no existe.';
        } elseif ((int)$partida['idUsuario'] !== $idUsuario) {
            $error = 'Solo el creador de la partida puede iniciarla.';
        } elseif (self::equiposConJugadores($idPartida) !== 2) {
            $error = 'Los dos equipos necesitan al menos un jugador.';
        }

        if ($error) {
            $conexion->rollBack();
            return ['error' => $error];
        }

        if (self::contarPreguntas($idPartida) === 0) {
            self::consultar(
                'INSERT INTO partidaxpregunta (idPartida, idPregunta)
                 SELECT ?, p.idPregunta
                 FROM pregunta p
                 WHERE EXISTS (SELECT 1 FROM respuesta r WHERE r.idPregunta = p.idPregunta AND r.correcta = 1)
                 ORDER BY RAND()
                 LIMIT ' . self::NUM_PREGUNTAS,
                [$idPartida]
            );
        }

        if (self::contarPreguntas($idPartida) === 0) {
            $conexion->rollBack();
            return ['error' => 'No hay preguntas disponibles para jugar.'];
        }

        self::consultar('UPDATE partida SET fechaInicio = NOW() WHERE idPartida = ? AND fechaInicio IS NULL', [$idPartida]);
        $conexion->commit();

        return ['exito' => 'La partida ha comenzado.'];
    }

    private static function equiposConJugadores($idPartida)
    {
        return (int)self::consultar(
            'SELECT COUNT(DISTINCT exp.idEquipo)
             FROM equipoxpartida exp
             INNER JOIN equipoxusuario exu ON exu.idEquipo = exp.idEquipo
             WHERE exp.idPartida = ?',
            [$idPartida]
        )->fetchColumn();
    }

    public static function contarPreguntas($idPartida)
    {
        return (int)self::consultar('SELECT COUNT(*) FROM partidaxpregunta WHERE idPartida = ?', [$idPartida])->fetchColumn();
    }

    public static function puntuacion($idPartida)
    {
        $filas = self::consultar(
            'WITH aciertos AS (
                 SELECT ra.idUsuario,
                        ROW_NUMBER() OVER (
                            PARTITION BY ra.idPartidaxPregunta
                            ORDER BY ra.tiempoRespuesta, ra.idRespuestaAlmacenada
                        ) AS puesto
                 FROM respuestaalmacenada ra
                 INNER JOIN partidaxpregunta pxp ON pxp.idPartidaxPregunta = ra.idPartidaxPregunta
                 INNER JOIN respuesta r ON r.idRespuesta = ra.idRespuesta
                 WHERE pxp.idPartida = ? AND r.correcta = 1
             )
             SELECT u.idUsuario, u.nombreUsuario AS nombre, e.idEquipo, e.nombreEquipo AS equipo,
                    COUNT(a.idUsuario) AS aciertos,
                    COUNT(a.idUsuario) + COALESCE(SUM(a.puesto = 1), 0) AS puntos
             FROM equipoxpartida exp
             INNER JOIN equipo e ON e.idEquipo = exp.idEquipo
             INNER JOIN equipoxusuario exu ON exu.idEquipo = e.idEquipo
             INNER JOIN usuario u ON u.idUsuario = exu.idUsuario
             LEFT JOIN aciertos a ON a.idUsuario = u.idUsuario
             WHERE exp.idPartida = ?
             GROUP BY u.idUsuario, u.nombreUsuario, e.idEquipo, e.nombreEquipo',
            [$idPartida, $idPartida]
        )->fetchAll();

        return array_map(function ($fila) {
            foreach (['idUsuario', 'idEquipo', 'aciertos', 'puntos'] as $campo) {
                $fila[$campo] = (int)$fila[$campo];
            }
            return $fila;
        }, $filas);
    }

    public static function puntosPorEquipo($jugadores)
    {
        $equipos = [];
        foreach ($jugadores as $j) {
            $equipos[$j['idEquipo']] ??= ['nombre' => $j['equipo'], 'puntos' => 0];
            $equipos[$j['idEquipo']]['puntos'] += $j['puntos'];
        }
        return $equipos;
    }

    public static function cerrarSiCorresponde($idPartida)
    {
        $partida = self::consultar(
            'SELECT fechaFin, TIMESTAMPDIFF(MINUTE, fechaInicio, NOW()) AS minutos FROM partida WHERE idPartida = ?',
            [$idPartida]
        )->fetch();

        if (!$partida) {
            return ['error' => 'La partida no existe.'];
        }
        if ($partida['fechaFin'] !== null) {
            return ['terminada' => true];
        }

        $esperadas = count(Sala::jugadores($idPartida)) * self::contarPreguntas($idPartida);
        $respondidas = (int)self::consultar(
            'SELECT COUNT(*)
             FROM respuestaalmacenada ra
             INNER JOIN partidaxpregunta pxp ON pxp.idPartidaxPregunta = ra.idPartidaxPregunta
             WHERE pxp.idPartida = ?',
            [$idPartida]
        )->fetchColumn();

        $agotado = $partida['minutos'] !== null && $partida['minutos'] >= self::MINUTOS_MAXIMOS;

        if ($esperadas === 0 || ($respondidas < $esperadas && !$agotado)) {
            return ['terminada' => false];
        }

        $conexion = conexionBD();
        $conexion->beginTransaction();
        $cierre = self::consultar('UPDATE partida SET fechaFin = NOW() WHERE idPartida = ? AND fechaFin IS NULL', [$idPartida]);

        if ($cierre->rowCount() === 1) {
            self::guardarEstadisticas(self::puntuacion($idPartida));
        }

        $conexion->commit();

        return ['terminada' => true];
    }

    private static function guardarEstadisticas($jugadores)
    {
        $puntos = array_map(fn($equipo) => $equipo['puntos'], self::puntosPorEquipo($jugadores));
        $ganadores = array_keys($puntos, max($puntos));
        $empate = count($ganadores) > 1;

        foreach ($jugadores as $j) {
            $gana = in_array($j['idEquipo'], $ganadores);
            self::consultar(
                'UPDATE usuario SET aciertos = aciertos + ?, victorias = victorias + ?, derrotas = derrotas + ? WHERE idUsuario = ?',
                [$j['aciertos'], (int)(!$empate && $gana), (int)(!$empate && !$gana), $j['idUsuario']]
            );
        }
    }
}
