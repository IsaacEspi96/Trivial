<?php
require __DIR__ . '/includes/sesionPagina.php';

$usuario = usuarioSesion();
$estadisticas = Usuario::buscarPorId($_SESSION['idUsuario']);
$titulo = 'Trivialocal - Perfil';
$estilos = ['perfil'];
$scripts = ['perfil', 'cabecera'];

require __DIR__ . '/vistas/vistaPerfil.php';
