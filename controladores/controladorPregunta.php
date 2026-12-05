<?php
session_start();
require_once '../includes/conexionBD.php';
require __DIR__ . '/../includes/sesionApi.php';

function responder($datos)
{
    echo json_encode($datos);
    exit;
}

if (($_POST['orden'] ?? '') !== 'crearPregunta') {
    responder(['error' => 'Orden no permitida.']);
}

$idCategoria = intval($_POST['idCategoria'] ?? 0);
$textos = [];
foreach (['nombrePregunta', 'respuestaCorrecta', 'respuestaIncorrecta1', 'respuestaIncorrecta2', 'respuestaIncorrecta3'] as $campo) {
    $texto = trim($_POST[$campo] ?? '');
    if ($texto === '' || mb_strlen($texto) > 255) {
        responder(['error' => 'Todos los campos son obligatorios y de 255 caracteres como máximo.']);
    }
    $textos[] = $texto;
}

if ($idCategoria <= 0) {
    responder(['error' => 'Selecciona una categoría.']);
}

$conexion = conexionBD();
if (is_array($conexion)) {
    responder($conexion);
}

try {
    $conexion->beginTransaction();

    $consulta = $conexion->prepare("INSERT INTO pregunta (idCategoria, nombrePregunta) VALUES (?, ?)");
    $consulta->execute([$idCategoria, array_shift($textos)]);
    $idPregunta = (int)$conexion->lastInsertId();

    $consulta = $conexion->prepare("INSERT INTO respuesta (idPregunta, nombreRespuesta, correcta) VALUES (?, ?, ?)");
    foreach ($textos as $i => $texto) {
        $consulta->execute([$idPregunta, $texto, $i === 0 ? 1 : 0]);
    }

    $conexion->commit();
    responder(['exito' => 'Pregunta creada correctamente.', 'idPregunta' => $idPregunta]);
} catch (PDOException $e) {
    $conexion->rollBack();
    responder(['error' => 'No se pudo guardar la pregunta. Comprueba que no exista ya.']);
}