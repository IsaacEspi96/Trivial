<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Sala
{
    private static function consultar($sql, $parametros = [])
    {
        $consulta = conexionBD()->prepare($sql);
        $consulta->execute($parametros);
        return $consulta;
    }

    public static function activa($idUsuario)
    {
        return self::consultar(
            'SELECT exu.idEquipo, p.idPartida, p.idUsuario AS idHost, p.fechaInicio
             FROM equipoxusuario exu
             INNER JOIN equipoxpartida exp ON exp.idEquipo = exu.idEquipo
             INNER JOIN partida p ON p.idPartida = exp.idPartida
             WHERE exu.idUsuario = ? AND p.fechaFin IS NULL
             ORDER BY p.idPartida DESC
             LIMIT 1',
            [$idUsuario]
        )->fetch();
    }

    public static function crear($idUsuario, $nombrePartida, $nombresEquipos)
    {
        $conexion = conexionBD();
        $conexion->beginTransaction();
        self::consultar('SELECT idUsuario FROM usuario WHERE idUsuario = ? FOR UPDATE', [$idUsuario]);

        if (self::activa($idUsuario)) {
            $conexion->rollBack();
            return ['error' => 'Ya estás en una sala. Recarga la página.'];
        }

        self::consultar('INSERT INTO partida (nombrePartida, idUsuario) VALUES (?, ?)', [$nombrePartida, $idUsuario]);
        $idPartida = (int)$conexion->lastInsertId();

        $equipos = [];
        foreach ($nombresEquipos as $nombre) {
            self::consultar('INSERT INTO equipo (nombreEquipo) VALUES (?)', [$nombre]);
            $idEquipo = (int)$conexion->lastInsertId();
            self::consultar('INSERT INTO equipoxpartida (idPartida, idEquipo) VALUES (?, ?)', [$idPartida, $idEquipo]);
            $equipos[] = $idEquipo;
        }

        self::consultar('INSERT INTO equipoxusuario (idUsuario, idEquipo) VALUES (?, ?)', [$idUsuario, $equipos[0]]);
        $conexion->commit();

        return ['exito' => 'Sala creada correctamente.'];
    }

    public static function unirse($idUsuario, $idEquipo)
    {
        $conexion = conexionBD();
        $conexion->beginTransaction();
        self::consultar('SELECT idUsuario FROM usuario WHERE idUsuario = ? FOR UPDATE', [$idUsuario]);

        $abierta = self::consultar(
            'SELECT p.idPartida
             FROM equipoxpartida exp
             INNER JOIN partida p ON p.idPartida = exp.idPartida
             WHERE exp.idEquipo = ? AND p.fechaInicio IS NULL AND p.fechaFin IS NULL
             FOR UPDATE',
            [$idEquipo]
        )->fetchColumn();

        if ($abierta === false) {
            $conexion->rollBack();
            return ['error' => 'Esa sala ya ha empezado o no existe.'];
        }

        if (self::activa($idUsuario)) {
            $conexion->rollBack();
            return ['error' => 'Ya estás en una sala. Recarga la página.'];
        }

        self::consultar('INSERT INTO equipoxusuario (idUsuario, idEquipo) VALUES (?, ?)', [$idUsuario, $idEquipo]);
        $conexion->commit();

        return ['exito' => 'Te has unido al equipo.'];
    }

    public static function salir($idUsuario)
    {
        $sala = self::activa($idUsuario);

        if (!$sala) {
            return ['error' => 'No perteneces a ninguna sala.'];
        }
        if ($sala['fechaInicio'] !== null) {
            return ['error' => 'La partida ya ha empezado, no se puede abandonar.'];
        }

        if ((int)$sala['idHost'] === $idUsuario) {
            self::borrar($sala['idPartida']);
        } else {
            self::consultar('DELETE FROM equipoxusuario WHERE idUsuario = ? AND idEquipo = ?', [$idUsuario, $sala['idEquipo']]);
        }

        return ['exito' => 'Has abandonado la sala.'];
    }

    private static function borrar($idPartida)
    {
        $conexion = conexionBD();
        $conexion->beginTransaction();

        $equipos = self::consultar('SELECT idEquipo FROM equipoxpartida WHERE idPartida = ?', [$idPartida])
            ->fetchAll(PDO::FETCH_COLUMN);

        foreach ($equipos as $idEquipo) {
            self::consultar('DELETE FROM equipoxusuario WHERE idEquipo = ?', [$idEquipo]);
            self::consultar('DELETE FROM equipoxpartida WHERE idEquipo = ?', [$idEquipo]);
            self::consultar('DELETE FROM equipo WHERE idEquipo = ?', [$idEquipo]);
        }

        self::consultar('DELETE FROM partidaxpregunta WHERE idPartida = ?', [$idPartida]);
        self::consultar('DELETE FROM partida WHERE idPartida = ?', [$idPartida]);
        $conexion->commit();
    }

    public static function equipos($idPartida)
    {
        return self::consultar(
            'SELECT e.idEquipo, e.nombreEquipo
             FROM equipoxpartida exp
             INNER JOIN equipo e ON e.idEquipo = exp.idEquipo
             WHERE exp.idPartida = ?
             ORDER BY e.nombreEquipo',
            [$idPartida]
        )->fetchAll();
    }

    public static function jugadores($idPartida)
    {
        return self::consultar(
            'SELECT u.idUsuario, u.nombreUsuario, exp.idEquipo
             FROM equipoxpartida exp
             INNER JOIN equipoxusuario exu ON exu.idEquipo = exp.idEquipo
             INNER JOIN usuario u ON u.idUsuario = exu.idUsuario
             WHERE exp.idPartida = ?
             ORDER BY u.nombreUsuario',
            [$idPartida]
        )->fetchAll();
    }

    public static function tieneJugador($idPartida, $idUsuario)
    {
        return in_array((int)$idUsuario, array_map('intval', array_column(self::jugadores($idPartida), 'idUsuario')), true);
    }
}
