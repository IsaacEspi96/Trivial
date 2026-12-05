<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Equipo
{
    public $idEquipo;
    public $nombreEquipo;

    public function crear()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            $consulta = $conexion->prepare('INSERT INTO equipo (nombreEquipo) VALUES (:nombreEquipo)');
            $consulta->execute([':nombreEquipo' => $this->nombreEquipo]);
            $this->idEquipo = (int)$conexion->lastInsertId();
            return ['exito' => 'Equipo creado correctamente'];
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al guardar el equipo.'];
        }
    }
}
