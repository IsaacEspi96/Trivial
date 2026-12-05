<?php require __DIR__ . '/includes/accesoPartida.php'; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Trivial - Juego</title>
    <link rel="stylesheet" href="css/juego.css">
    <link rel="icon" type="image/svg+xml" href="img/favicon/favicon.svg">

</head>

<body>

    <!-- CABECERA Y PROGRESO -->

    <div class="game-header">

        <span id="contadorPregunta">
            Cargando…
        </span>

    </div>

    <div class="progress-track">

        <div class="progress-fill" id="barraProgreso"></div>

    </div>

    <!-- PREGUNTA -->

    <div class="question-container">

        <div id="textoPregunta">
            Cargando preguntas…
        </div>

        <div id="feedback" class="feedback" aria-live="polite"></div>

    </div>

    <!-- RESPUESTAS -->

    <div class="answers-grid" id="respuestas"></div>

    <!-- JAVASCRIPT -->

    <script src="js/jquery-4.0.0.min.js"></script>
    <script src="js/utilidades.js"></script>
    <script src="js/juego.js"></script>

</body>

</html>