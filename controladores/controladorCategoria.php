<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseCategoria.php';

usuarioConectado();

if (($_POST['orden'] ?? '') !== 'listarCategorias') {
    responder(['error' => 'Orden no permitida.']);
}

responder(Categoria::listar());
