<?php
require __DIR__ . '/includes/sesion.php';

$usuario = usuarioSesion();
$titulo = 'Triviagmático';
$estilos = [];
$scripts = ['index', 'cabecera'];

require __DIR__ . '/vistas/vistaInicio.php';
