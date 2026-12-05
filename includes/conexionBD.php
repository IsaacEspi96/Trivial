<?php

require($_SERVER['DOCUMENT_ROOT'] . '/../vendor/autoload.php');
$dotenv = Dotenv\Dotenv::createImmutable($_SERVER['DOCUMENT_ROOT'] . '/../', 'triviagmatico.env');
$dotenv->load();

function conexionBD()
{
    try {
        $servidor = 'mysql:host=' . $_ENV['bDatosServer'] . ';dbname=' . $_ENV['bDatos'] . ';charset=utf8mb4';
        $user = $_ENV['bDatosUser'];
        $password = $_ENV['bDatosPass'];
        $options = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        );
        $pdo = new PDO($servidor, $user, $password, $options);
    } catch (PDOException $e) {
        $resultado = ['error' => 'Error Temporal: No se puede conectar con la base de datos.'];
        return $resultado;
    }

    return $pdo;
}
