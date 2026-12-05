<!DOCTYPE html>
<html lang="es-ES">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Triviagmatico</title>
    <link rel="icon" type="image/svg+xml" href="img/favicon/favicon.svg">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts para estilo Kahoot -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
    <script src="js/jquery-4.0.0.min.js"></script>
</head>

<body>

    <header id="cabecera-container"></header>

    <div class="container my-5">
        <div class="row justify-content-center align-items-center g-4">

            <!-- Botón Jugar (oculto por defecto, JS lo muestra si hay sesión activa) -->
            <div class="col-12 col-lg-5 col-xl-4 d-none" id="colBotonJugar">
                <a href="buscadorSala.php" class="btn btn-play-kahoot" id="btnJugar">
                    <i class="fa-solid fa-play"></i>
                    <span>¡JUGAR!</span>
                </a>
            </div>

            <!-- Ranking -->
            <div class="col-12 col-lg-8" id="colRanking">
                <div class="card ranking-card">
                    <div class="ranking-header">
                        <h3 class="m-0"><i class="fa-solid fa-trophy me-2"></i> RANKING GLOBAL DE JUGADORES</h3>
                    </div>
                    <div class="card-body">
                        <!-- Div datos de ranking -->
                        <div id="ranking-container" class="ranking-placeholder text-center p-4">
                            <i class="fa-solid fa-medal trophy-icon"></i>
                            <h4 class="fw-bold text-secondary">Cargando clasificación...</h4>
                            <p class="text-muted mb-0">Los mejores equipos y jugadores aparecerán aquí pronto.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/utilidades.js"></script>
    <script src="js/index.js"></script>
    <script src="js/cabecera.js"></script>
</body>

</html>