<?php
require_once __DIR__ . '/sesion.php';

if (!isset($_SESSION['idUsuario'])) {
    header('Location: index.php');
    exit;
}
