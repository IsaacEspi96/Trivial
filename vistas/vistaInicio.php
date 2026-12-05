<?php require __DIR__ . '/parciales/head.php'; ?>

<body>
    <?php require __DIR__ . '/parciales/cabecera.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center align-items-center g-4">
            <?php if ($usuario): ?>
                <div class="col-12 col-lg-5 col-xl-4">
                    <a href="buscadorSala.php" class="btn btn-play-kahoot">
                        <i class="fa-solid fa-play"></i>
                        <span>¡JUGAR!</span>
                    </a>
                </div>
            <?php endif; ?>

            <div class="col-12 <?= $usuario ? 'col-lg-7 col-xl-8' : 'col-lg-8' ?>">
                <div class="card ranking-card">
                    <div class="ranking-header">
                        <h3 class="m-0"><i class="fa-solid fa-trophy me-2"></i> RANKING GLOBAL DE JUGADORES</h3>
                    </div>
                    <div class="card-body">
                        <div id="ranking-container" class="ranking-placeholder text-center p-4">
                            <i class="fa-solid fa-medal trophy-icon"></i>
                            <h4 class="fw-bold text-secondary">Cargando clasificación...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require __DIR__ . '/parciales/pie.php'; ?>