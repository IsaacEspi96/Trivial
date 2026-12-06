<?php
require_once __DIR__ . '/../includes/conexionBD.php';

class Juego
{
    private static function consultar($sql, $parametros = [])
    {
        $consulta = conexionBD()->prepare($sql);
        $consulta->execute($parametros);
        return $consulta;
    }

    public static function preguntas($idPartida, $idUsuario)
    {
        $preguntas = self::consultar(
            'SELECT pxp.idPartidaxPregunta, p.idPregunta, p.nombrePregunta
             FROM partidaxpregunta pxp
             INNER JOIN pregunta p ON p.idPregunta = pxp.idPregunta
             WHERE pxp.idPartida = ?
             ORDER BY pxp.idPartidaxPregunta',
            [$idPartida]
        )->fetchAll();

        $respondidas = self::consultar(
            'SELECT idPartidaxPregunta FROM respuestaalmacenada WHERE idUsuario = ?',
            [$idUsuario]
        )->fetchAll(PDO::FETCH_COLUMN);

        foreach ($preguntas as &$pregunta) {
            $respuestas = self::consultar(
                'SELECT idRespuesta, nombreRespuesta FROM respuesta WHERE idPregunta = ?',
                [$pregunta['idPregunta']]
            )->fetchAll();
            shuffle($respuestas);

            $pregunta['respuestas'] = $respuestas;
            $pregunta['respondida'] = in_array($pregunta['idPartidaxPregunta'], $respondidas);
        }

        return ['preguntas' => $preguntas];
    }

    public static function responder($idPartida, $idUsuario, $idPartidaxPregunta, $idRespuesta, $tiempo)
    {
        $partida = self::consultar('SELECT fechaFin FROM partida WHERE idPartida = ?', [$idPartida])->fetch();

        if ($partida['fechaFin'] !== null) {
            return ['error' => 'La partida ya ha terminado.', 'terminada' => true];
        }

        $opciones = self::consultar(
            'SELECT r.idRespuesta, r.correcta
             FROM partidaxpregunta pxp
             INNER JOIN respuesta r ON r.idPregunta = pxp.idPregunta
             WHERE pxp.idPartidaxPregunta = ? AND pxp.idPartida = ?',
            [$idPartidaxPregunta, $idPartida]
        )->fetchAll();

        $correctas = array_column($opciones, 'correcta', 'idRespuesta');

        if (!isset($correctas[$idRespuesta])) {
            return ['error' => 'La respuesta no pertenece a esta pregunta.'];
        }

        $repetida = self::consultar(
            'SELECT COUNT(*) FROM respuestaalmacenada WHERE idPartidaxPregunta = ? AND idUsuario = ?',
            [$idPartidaxPregunta, $idUsuario]
        )->fetchColumn();

        if ($repetida > 0) {
            return ['error' => 'Ya has respondido a esta pregunta.', 'recargar' => true];
        }

        self::consultar(
            'INSERT INTO respuestaalmacenada (idPartidaxPregunta, idUsuario, idRespuesta, tiempoRespuesta) VALUES (?, ?, ?, ?)',
            [$idPartidaxPregunta, $idUsuario, $idRespuesta, $tiempo]
        );

        $acierto = (int)$correctas[$idRespuesta] === 1;

        return [
            'acierto' => $acierto,
            'idRespuestaCorrecta' => $acierto ? $idRespuesta : (int)array_search(1, $correctas)
        ];
    }
}
