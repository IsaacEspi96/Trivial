<?php require __DIR__ . '/parciales/head.php'; ?>

<body>
    <div class="game-header">
        <span id="contadorPregunta">Cargando…</span>
    </div>

    <div class="progress-track">
        <div class="progress-fill" id="barraProgreso"></div>
    </div>

    <div class="question-container">
        <div id="textoPregunta">Cargando preguntas…</div>
        <div id="feedback" class="feedback" aria-live="polite"></div>
    </div>

    <div class="answers-grid" id="respuestas"></div>

    <?php require __DIR__ . '/parciales/pie.php'; ?>