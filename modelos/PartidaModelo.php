<?php

class PartidaModelo
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function calcularPuntuacion($idPartida)
    {
        $stmt = $this->conexion->prepare("
            WITH aciertos AS (
                SELECT ra.idUsuario,
                       ROW_NUMBER() OVER (
                           PARTITION BY ra.idPartidaxPregunta
                           ORDER BY ra.tiempoRespuesta, ra.idRespuestaAlmacenada
                       ) AS puesto
                FROM respuestaalmacenada ra
                INNER JOIN partidaxpregunta pxp ON pxp.idPartidaxPregunta = ra.idPartidaxPregunta
                INNER JOIN respuesta r ON r.idRespuesta = ra.idRespuesta
                WHERE pxp.idPartida = :id1 AND r.correcta = 1
            )
            SELECT u.idUsuario, u.nombreUsuario, e.idEquipo, e.nombreEquipo,
                   COUNT(a.idUsuario) AS aciertos,
                   COUNT(a.idUsuario) + COALESCE(SUM(a.puesto = 1), 0) AS puntos
            FROM equipoxpartida exp
            INNER JOIN equipo e ON e.idEquipo = exp.idEquipo
            INNER JOIN equipoxusuario exu ON exu.idEquipo = e.idEquipo
            INNER JOIN usuario u ON u.idUsuario = exu.idUsuario
            LEFT JOIN aciertos a ON a.idUsuario = u.idUsuario
            WHERE exp.idPartida = :id2
            GROUP BY u.idUsuario, u.nombreUsuario, e.idEquipo, e.nombreEquipo
        ");
        $stmt->execute([':id1' => $idPartida, ':id2' => $idPartida]);

        $jugadores = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $jugadores[] = [
                'idUsuario' => (int)$fila['idUsuario'],
                'nombre'    => $fila['nombreUsuario'],
                'idEquipo'  => (int)$fila['idEquipo'],
                'equipo'    => $fila['nombreEquipo'],
                'aciertos'  => (int)$fila['aciertos'],
                'puntos'    => (int)$fila['puntos']
            ];
        }
        return $jugadores;
    }

    public function calcularEquipos($jugadores)
    {
        $equipos = [];
        foreach ($jugadores as $j) {
            $id = $j['idEquipo'];
            if (!isset($equipos[$id])) {
                $equipos[$id] = ['nombre' => $j['equipo'], 'puntos' => 0];
            }
            $equipos[$id]['puntos'] += $j['puntos'];
        }
        return $equipos;
    }

    public function contarPreguntas($idPartida)
    {
        $stmt = $this->conexion->prepare("SELECT COUNT(*) FROM partidaxpregunta WHERE idPartida = :id");
        $stmt->execute([':id' => $idPartida]);
        return (int)$stmt->fetchColumn();
    }

    public function estaTerminada($idPartida)
    {
        $stmt = $this->conexion->prepare("SELECT fechaFin FROM partida WHERE idPartida = :id");
        $stmt->execute([':id' => $idPartida]);
        return !empty($stmt->fetchColumn());
    }
}
