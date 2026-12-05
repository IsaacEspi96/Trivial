<?php

require($_SERVER['DOCUMENT_ROOT'] . '/../vendor/autoload.php');
$dotenv = Dotenv\Dotenv::createImmutable($_SERVER['DOCUMENT_ROOT'] . '/../', 'triviagmatico.env');
$dotenv->load();

function conexionBD()
{
    static $pdo = null;

    if ($pdo === null) {
        $servidor = 'mysql:host=' . $_ENV['bDatosServer'] . ';dbname=' . $_ENV['bDatos'] . ';charset=utf8mb4';
        $user = $_ENV['bDatosUser'];
        $password = $_ENV['bDatosPass'];
        $options = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        );
        $pdo = new PDO($servidor, $user, $password, $options);
    }

    return $pdo;
}
