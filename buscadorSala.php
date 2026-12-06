<?php
require __DIR__ . '/includes/sesionPagina.php';

$usuario = usuarioSesion();
$titulo = 'Trivial - Lobby';
$estilos = ['buscadorSala'];
$scripts = ['sala', 'cabecera'];

require __DIR__ . '/vistas/vistaBuscadorSala.php';
