<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Pregunta
{
    public static function crear($idCategoria, $texto, $respuestas)
    {
        $conexion = conexionBD();
        $conexion->beginTransaction();

        $conexion->prepare('INSERT INTO pregunta (idCategoria, nombrePregunta) VALUES (?, ?)')
            ->execute([$idCategoria, $texto]);
        $idPregunta = (int)$conexion->lastInsertId();

        $consulta = $conexion->prepare('INSERT INTO respuesta (idPregunta, nombreRespuesta, correcta) VALUES (?, ?, ?)');
        foreach ($respuestas as $i => $respuesta) {
            $consulta->execute([$idPregunta, $respuesta, $i === 0 ? 1 : 0]);
        }

        $conexion->commit();
    }
}
