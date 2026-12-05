<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Categoria
{
    public function listar()
    {
        $conexion = conexionBD();
        if (is_array($conexion)) {
            return $conexion;
        }
        try {
            return $conexion->query('SELECT * FROM categoria')->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return ['error' => 'Ocurrió un error al obtener el listado de categorías.'];
        }
    }
}
