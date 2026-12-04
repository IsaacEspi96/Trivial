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
<body data-id-partida="<?php echo $idPartida; ?>">

    <div id="pantalla-espera" class="contenedor">
        <h2> <i class="bi bi-hourglass-split"></i> Esperando a que todos los jugadores terminen...</h2>
        <p>Calculando estadísticas de velocidad y actualizando perfiles históricos en el servidor.</p>
        <div class="loader"></div>
    </div>

    <div id="pantalla-resultados" class="contenedor" style="display:none;">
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
                <?php foreach ($equiposFinales as $index => $eq): ?>
                <tr class="<?php echo $index === 0 ? 'top-team' : ''; ?>">
                    <td>#<?php echo $index + 1; ?></td>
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
                <?php foreach ($jugadoresFinales as $index => $jug): ?>
                <tr class="<?php echo $index === 0 ? 'top-player' : ''; ?>">
                    <td>#<?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($jug['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($jug['equipo']); ?></td>
                    <td><?php echo $jug['aciertos']; ?> / 10</td>
                    <td><strong><?php echo $jug['puntos']; ?> pts</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="contenedor-boton">
            <a href="<?php echo $_ENV['urlBase'] ?>" id="btnVolverInicio" data-id="<?php echo $idPartida; ?>" class="btn btn-play-kahoot"> <i class="bi bi-arrow-left"></i> Volver al Inicio <i class="bi bi-house-fill"></i> </a>
        </div>
    </div>

    <script src="js/resultados.js"></script>
</body>
</html>