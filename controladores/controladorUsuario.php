<?php
require __DIR__ . '/../includes/api.php';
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

switch ($_POST['orden'] ?? '') {
    case 'registrarUsuario':
        $nombre = trim($_POST['nombreUsuario'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($nombre === '' || $email === '' || $contrasena === '') {
            responder(['error' => 'Todos los campos son obligatorios.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 50 || mb_strlen($nombre) > 50 || strlen($contrasena) < 6) {
            responder(['error' => 'Revisa el correo, el nombre (máx. 50) y la contraseña (mín. 6).']);
        }
        if (Usuario::buscarPorEmail($email)) {
            responder(['error' => 'Ya existe una cuenta con ese correo electrónico.']);
        }
        Usuario::registrar($nombre, $email, $contrasena);
        responder(['exito' => 'Usuario registrado correctamente.']);

    case 'comprobarUsuario':
        $usuario = Usuario::validar(trim($_POST['email'] ?? ''), $_POST['contrasena'] ?? '');
        if (!$usuario) {
            responder(['error' => 'Usuario o contraseña incorrectos.']);
        }
        session_regenerate_id(true);
        iniciarSesion($usuario);

        $token = ($_POST['recuerdame'] ?? '') === 'true' ? bin2hex(random_bytes(32)) : null;
        cookieRecuerdame($token ?? '', $token ? time() + 10 * 24 * 60 * 60 : time() - 3600);
        Usuario::guardarToken($usuario['idUsuario'], $token);
        responder(['exito' => 'Login correcto.']);

    case 'comprobarSesion':
        if (!isset($_SESSION['idUsuario']) && !empty($_COOKIE['recuerdame_token'])) {
            $usuario = Usuario::buscarPorCookie($_COOKIE['recuerdame_token']);
            if ($usuario) {
                iniciarSesion($usuario);
            }
        }
        if (!isset($_SESSION['idUsuario'])) {
            responder(['activa' => false]);
        }
        responder(['activa' => true, 'usuario' => [
            'nombreUsuario' => $_SESSION['nombreUsuario'],
            'avatar' => $_SESSION['avatar']
        ]]);

    case 'cerrarSesion':
        if (isset($_SESSION['idUsuario'])) {
            Usuario::guardarToken($_SESSION['idUsuario'], null);
        }
        cookieRecuerdame('', time() - 3600);
        $_SESSION = [];
        session_destroy();
        responder(['exito' => 'Sesión cerrada.']);

    case 'obtenerRanking':
        responder(['exito' => true, 'ranking' => Usuario::ranking(5)]);

    case 'mostrarEstadisticas':
        $usuario = Usuario::buscarPorId(usuarioConectado());
        responder([
            'victorias' => $usuario['victorias'],
            'derrotas' => $usuario['derrotas'],
            'aciertos' => $usuario['aciertos']
        ]);

    case 'cambiarNombre':
        $idUsuario = usuarioConectado();
        $nombre = trim($_POST['nombreUsuario'] ?? '');
        if ($nombre === '' || mb_strlen($nombre) > 50) {
            responder(['error' => 'El nombre es obligatorio y de 50 caracteres como máximo.']);
        }
        Usuario::cambiarNombre($idUsuario, $nombre);
        $_SESSION['nombreUsuario'] = $nombre;
        responder(['exito' => 'Nombre actualizado correctamente.']);

    case 'cambiarAvatar':
        $idUsuario = usuarioConectado();
        $archivo = $_FILES['avatar'] ?? null;
        if (!$archivo || $archivo['error'] !== UPLOAD_ERR_OK) {
            responder(['error' => 'No se ha recibido ninguna imagen.']);
        }
        if ($archivo['size'] > 2 * 1024 * 1024) {
            responder(['error' => 'La imagen no puede superar los 2 MB.']);
        }
        $resultado = Usuario::cambiarAvatar($idUsuario, $archivo);
        if (isset($resultado['avatar'])) {
            $_SESSION['avatar'] = $resultado['avatar'];
        }
        responder($resultado);

    default:
        responder(['error' => 'Orden no permitida.']);
}