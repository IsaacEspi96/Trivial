<?php
if (!isset($_SESSION['idUsuario'])) {
    echo json_encode(['error' => 'Debes iniciar sesión.']);
    exit;
}