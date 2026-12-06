<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Usuario
{
    private static function consultar($sql, $parametros = [])
    {
        $consulta = conexionBD()->prepare($sql);
        $consulta->execute($parametros);
        return $consulta;
    }

    public static function buscarPorId($id)
    {
        return self::consultar('SELECT * FROM usuario WHERE idUsuario = ?', [$id])->fetch();
    }

    public static function buscarPorEmail($email)
    {
        return self::consultar('SELECT * FROM usuario WHERE email = ?', [$email])->fetch();
    }

    public static function buscarPorCookie($token)
    {
        return self::consultar('SELECT * FROM usuario WHERE cookie = ?', [$token])->fetch();
    }

    public static function registrar($nombre, $email, $contrasena)
    {
        self::consultar(
            "INSERT INTO usuario (nombreUsuario, contrasena, email, avatar, aciertos, victorias, derrotas)
             VALUES (?, ?, ?, 'img/avatars/defaultProfile.jpeg', 0, 0, 0)",
            [$nombre, password_hash($contrasena, PASSWORD_BCRYPT), $email]
        );
    }

    public static function validar($email, $contrasena)
    {
        $usuario = self::buscarPorEmail($email);
        return $usuario && password_verify($contrasena, $usuario['contrasena']) ? $usuario : null;
    }

    public static function guardarToken($id, $token)
    {
        self::consultar('UPDATE usuario SET cookie = ? WHERE idUsuario = ?', [$token, $id]);
    }

    public static function cambiarNombre($id, $nombre)
    {
        self::consultar('UPDATE usuario SET nombreUsuario = ? WHERE idUsuario = ?', [$nombre, $id]);
    }

    public static function cambiarAvatar($id, $archivo)
    {
        $extensiones = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $tipo = mime_content_type($archivo['tmp_name']);

        if (!isset($extensiones[$tipo])) {
            return ['error' => 'El formato de imagen no es válido.'];
        }

        $ruta = "img/avatars/avatar_$id." . $extensiones[$tipo];

        if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../' . $ruta)) {
            return ['error' => 'No se pudo guardar la imagen.'];
        }

        self::consultar('UPDATE usuario SET avatar = ? WHERE idUsuario = ?', [$ruta, $id]);

        return ['exito' => 'Avatar actualizado correctamente.', 'avatar' => $ruta];
    }

    public static function ranking($limite)
    {
        return self::consultar(
            'SELECT nombreUsuario, avatar, aciertos, victorias, derrotas,
                    IF(victorias + derrotas > 0, ROUND(victorias / (victorias + derrotas) * 100), 0) AS porcentajeVictoria
             FROM usuario
             ORDER BY victorias DESC, aciertos DESC
             LIMIT ' . (int)$limite
        )->fetchAll();
    }
}
