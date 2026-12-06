<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Categoria
{
    public static function listar()
    {
        return conexionBD()->query('SELECT * FROM categoria')->fetchAll();
    }
}
