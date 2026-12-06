<?php
require __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/clasePregunta.php';

usuarioConectado();

if (($_POST['orden'] ?? '') !== 'crearPregunta') {
    responder(['error' => 'Orden no permitida.']);
}

$idCategoria = (int)($_POST['idCategoria'] ?? 0);
if ($idCategoria <= 0) {
    responder(['error' => 'Selecciona una categoría.']);
}

$textos = [];
foreach (['nombrePregunta', 'respuestaCorrecta', 'respuestaIncorrecta1', 'respuestaIncorrecta2', 'respuestaIncorrecta3'] as $campo) {
    $texto = trim($_POST[$campo] ?? '');
    if ($texto === '' || mb_strlen($texto) > 255) {
        responder(['error' => 'Todos los campos son obligatorios y de 255 caracteres como máximo.']);
    }
    $textos[] = $texto;
}

try {
    Pregunta::crear($idCategoria, array_shift($textos), $textos);
} catch (PDOException $error) {
    responder(['error' => 'No se pudo guardar la pregunta. Comprueba que no exista ya.']);
}

responder(['exito' => 'Pregunta creada correctamente.']);
