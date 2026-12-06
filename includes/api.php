<?php
function responder($datos)
{
    echo json_encode($datos);
    exit;
}

function usuarioConectado()
{
    if (!isset($_SESSION['idUsuario'])) {
        responder(['error' => 'Debes iniciar sesión.']);
    }
    return (int)$_SESSION['idUsuario'];
}

set_exception_handler(function ($error) {
    error_log($error->getMessage());
    //responder(['error' => 'Ha ocurrido un error. Inténtalo de nuevo.']);
    responder(['error' => $error->getMessage() . ' | ' . basename($error->getFile()) . ':' . $error->getLine()]);
});

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/sesion.php';
