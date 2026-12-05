<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivial - Resultados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/resultados.css">
    <script src="js/jquery-4.0.0.min.js"></script>
</head>

<body data-id-partida="<?php echo $idPartida; ?>" data-terminada="<?php echo $partidaTerminada ? '1' : '0'; ?>">

    <div id="pantalla-espera" class="contenedor" style="<?php echo $partidaTerminada ? 'display:none;' : ''; ?>">
        <h2> <i class="bi bi-hourglass-split"></i> Esperando a que todos los jugadores terminen...</h2>
        <p>Calculando estadísticas de velocidad y actualizando perfiles históricos en el servidor.</p>
        <div class="loader"></div>
    </div>

    <div id="pantalla-resultados" class="contenedor" style="<?php echo $partidaTerminada ? '' : 'display:none;'; ?>">
        <h1><i class="bi bi-trophy-fill"></i> Resultados de la Partida <i class="bi bi-trophy-fill"></i></h1>

        <h2>Clasificación por Equipos</h2>
        <table class="tabla-ranking">
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Equipo</th>
                    <th>Puntos Totales</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equiposFinales as $eq): ?>
                    <?php $posicion = 1 + count(array_filter($equiposFinales, fn($o) => $o['puntos'] > $eq['puntos'])); ?>
                    <tr class="<?php echo $posicion === 1 ? 'top-team' : ''; ?>">
                        <td>#<?php echo $posicion; ?></td>
                        <td><?php echo htmlspecialchars($eq['nombre']); ?></td>
                        <td><strong><?php echo $eq['puntos']; ?> pts</strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Rendimiento Individual</h2>
        <table class="tabla-ranking">
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th>Aciertos</th>
                    <th>Puntos Logrados</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jugadoresFinales as $jug): ?>
                    <?php $posicion = 1 + count(array_filter($jugadoresFinales, fn($o) => $o['puntos'] > $jug['puntos'])); ?>
                    <tr class="<?php echo $posicion === 1 ? 'top-player' : ''; ?>">
                        <td>#<?php echo $posicion; ?></td>
                        <td><?php echo htmlspecialchars($jug['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($jug['equipo']); ?></td>
                        <td><?php echo $jug['aciertos']; ?> / <?php echo $totalPreguntas; ?></td>
                        <td><strong><?php echo $jug['puntos']; ?> pts</strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="contenedor-boton">
            <a href="<?php echo $_ENV['urlBase'] ?>" id="btnVolverInicio" class="btn btn-play-kahoot"> <i class="bi bi-arrow-left"></i> Volver al Inicio <i class="bi bi-house-fill"></i> </a>
        </div>
    </div>

    <script src="js/utilidades.js"></script>
    <script src="js/resultados.js"></script>
</body>

</html>