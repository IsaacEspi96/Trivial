<?php
session_start();
require_once __DIR__ . '/../clases/claseUsuario.php';

function iniciarSesion($usuario)
{
    $_SESSION['idUsuario'] = (int)$usuario['idUsuario'];
    $_SESSION['nombreUsuario'] = $usuario['nombreUsuario'];
    $_SESSION['avatar'] = $usuario['avatar'];
}

function cookieRecuerdame($valor, $caducidad)
{
    setcookie('recuerdame_token', $valor, ['expires' => $caducidad, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
}

function usuarioSesion()
{
    if (!isset($_SESSION['idUsuario'])) {
        return null;
    }
    return [
        'nombre' => $_SESSION['nombreUsuario'],
        'avatar' => $_SESSION['avatar'] ?: 'img/avatars/defaultProfile.jpeg'
    ];
}

function e($texto)
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

if (!isset($_SESSION['idUsuario']) && !empty($_COOKIE['recuerdame_token'])) {
    $recordado = Usuario::buscarPorCookie($_COOKIE['recuerdame_token']);
    if ($recordado) {
        iniciarSesion($recordado);
    }
}
