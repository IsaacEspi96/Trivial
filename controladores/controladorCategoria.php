<?php
session_start();
require_once '../clases/claseCategoria.php';
require __DIR__ . '/../includes/sesionApi.php';

if (($_POST['orden'] ?? '') !== 'listarCategorias') {
    echo json_encode(['error' => 'Orden no permitida.']);
    exit;
}

echo json_encode((new Categoria())->listar());