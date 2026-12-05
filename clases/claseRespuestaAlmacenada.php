<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class RespuestaAlmacenada
{
    public $idRespuestaAlmacenada;
    public $idPartidaxPregunta;
    public $idUsuario;
    public $idRespuesta;
    public $tiempoRespuesta;

    public function __construct($idRespuestaAlmacenada = null, $idPartidaxPregunta = null, $idUsuario = null, $idRespuesta = null, $tiempoRespuesta = null)
    {
        $this->idRespuestaAlmacenada = $idRespuestaAlmacenada;
        $this->idPartidaxPregunta = $idPartidaxPregunta;
        $this->idUsuario = $idUsuario;
        $this->idRespuesta = $idRespuesta;
        $this->tiempoRespuesta = $tiempoRespuesta;
    }

    public function guardarRespuesta()
    {
        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        }

        try {
            $sql = "INSERT INTO respuestaalmacenada
                (idPartidaxPregunta, idUsuario, idRespuesta, tiempoRespuesta)
                VALUES
                (:idPartidaxPregunta, :idUsuario, :idRespuesta, :tiempoRespuesta)";

            $consulta = $conexion->prepare($sql);

            $consulta->bindParam(':idPartidaxPregunta', $this->idPartidaxPregunta);
            $consulta->bindParam(':idUsuario', $this->idUsuario);
            $consulta->bindParam(':idRespuesta', $this->idRespuesta);
            $consulta->bindParam(':tiempoRespuesta', $this->tiempoRespuesta);

            $consulta->execute();

            return [
                'exito' => 'Respuesta almacenada correctamente.'
            ];
        } catch (PDOException $error) {
            return [
                'error' => 'Ocurrió un error al guardar la respuesta.',

            ];
        }
    }
}
