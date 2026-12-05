<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Partida
{
    public $idPartida;
    public $nombrePartida;
    public $idUsuario;

    public function __construct($idPartida = null)
    {
        $this->idPartida = $idPartida;
    }

    public function insertar()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare('INSERT INTO partida (nombrePartida, idUsuario) VALUES (:nombre, :usuario)');
            $consulta->execute([':nombre' => $this->nombrePartida, ':usuario' => $this->idUsuario]);
            return ['exito' => 'La partida se creó correctamente.', 'exito_tecnico' => $conexion->lastInsertId()];
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al guardar la partida.'];
        }
    }

    public function listar()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            return $conexion->query('SELECT * FROM partida WHERE fechaInicio IS NULL AND fechaFin IS NULL')->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al obtener el listado.'];
        }
    }

    public function buscar()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare('SELECT * FROM partida WHERE idPartida = :id');
            $consulta->execute([':id' => $this->idPartida]);
            return $consulta->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al buscar la partida.'];
        }
    }

    public function iniciarPartida()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare('UPDATE partida SET fechaInicio = NOW() WHERE idPartida = :id AND fechaInicio IS NULL');
            $consulta->execute([':id' => $this->idPartida]);
            return ['exito' => 'La partida ha comenzado.'];
        } catch (PDOException $error) {
            return ['error' => 'No se pudo iniciar la partida.'];
        }
    }

    public function getEquiposParticipantes()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare(
                'SELECT exp.idEquipoxPartida, e.idEquipo, e.nombreEquipo
                 FROM equipoxpartida exp
                 INNER JOIN equipo e ON exp.idEquipo = e.idEquipo
                 WHERE exp.idPartida = :id
                 ORDER BY e.nombreEquipo'
            );
            $consulta->execute([':id' => $this->idPartida]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al recuperar los equipos de la partida.'];
        }
    }

    public function getJugadoresDeLaPartida()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare(
                'SELECT DISTINCT u.idUsuario, u.nombreUsuario, e.idEquipo, e.nombreEquipo
                 FROM equipoxpartida exp
                 INNER JOIN equipoxusuario exu ON exp.idEquipo = exu.idEquipo
                 INNER JOIN usuario u ON exu.idUsuario = u.idUsuario
                 INNER JOIN equipo e ON exu.idEquipo = e.idEquipo
                 WHERE exp.idPartida = :id
                 ORDER BY e.nombreEquipo, u.nombreUsuario'
            );
            $consulta->execute([':id' => $this->idPartida]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al obtener la lista de jugadores.'];
        }
    }

    public function contarEquiposConJugadores()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare(
                'SELECT COUNT(DISTINCT exp.idEquipo)
                 FROM equipoxpartida exp
                 INNER JOIN equipoxusuario exu ON exu.idEquipo = exp.idEquipo
                 WHERE exp.idPartida = :id'
            );
            $consulta->execute([':id' => $this->idPartida]);
            return (int)$consulta->fetchColumn();
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al comprobar los equipos.'];
        }
    }
}
