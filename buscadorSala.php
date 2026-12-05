<?php require __DIR__ . '/includes/sesionPagina.php'; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivial - Lobby</title>
    <link rel="icon" type="image/svg+xml" href="img/favicon/favicon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/buscadorSala.css">
    <script src="js/jquery-4.0.0.min.js"></script>
</head>

<body>

    <header id="cabecera-container"></header>

    <main class="container py-4">

        <!-- Botón Volver -->
        <div class="mb-4">
            <a href="index.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                </svg>
                Volver al Inicio
            </a>
        </div>

        <!-- Botón Crear Sala -->
        <div id="contenedorCrearSala" class="text-center mb-5">
            <button type="button" class="btn btn-play-kahoot btn-crear-sala" data-bs-toggle="modal" data-bs-target="#modalCrearSala">
                <span>+</span> Crear sala
            </button>
        </div>

        <!-- Contenedor Principal de Salas -->
        <div id="contenedorSalas" class="row justify-content-center g-4">
            <div id="cargandoSalas" class="col-12 text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-3 text-muted">Cargando salas...</p>
            </div>
        </div>

    </main>

    <!-- Modal Crear Sala -->
    <div class="modal fade" id="modalCrearSala" tabindex="-1" aria-labelledby="modalCrearSalaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-kahoot">
                <div class="modal-header modal-kahoot-header">
                    <h5 class="modal-title" id="modalCrearSalaLabel">Crear sala</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nombreSala" class="form-label">Nombre de la sala</label>
                        <input type="text" id="nombreSala" class="form-control input-kahoot" name="nombreSala" placeholder="Ej. Noche de Trivial" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="nombreEquipo1" class="form-label">Nombre del equipo 1</label>
                        <input type="text" id="nombreEquipo1" name="nombreEquipo1" class="form-control input-kahoot" placeholder="Ej. Los cerebritos" maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label for="nombreEquipo2" class="form-label">Nombre del equipo 2</label>
                        <input type="text" id="nombreEquipo2" name="nombreEquipo2" class="form-control input-kahoot" placeholder="Ej. Los campeones" maxlength="50">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-kahoot-register" id="btnCrearSala">Crear sala</button>
                </div>
            </div>
        </div>
    </div>
    <!--MODAL ABANDONAR SALA -->
    <!-- Modal Confirmar Abandonar Sala -->
    <div class="modal fade" id="modalAbandonarSala" tabindex="-1" aria-labelledby="modalAbandonarSalaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-kahoot text-center p-3">
                <div class="modal-body">
                    <div class="mb-3 fs-1">⚠️</div>
                    <h4 class="modal-title mb-2 fw-bold" id="modalAbandonarSalaLabel">¿Abandonar la sala?</h4>
                    <p class="text-dark-50" id="modalAbandonarSalaMensaje">Si sales de la sala, perderás tu lugar en el equipo.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 gap-2">
                    <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="button" id="btnConfirmarAbandonar" class="btn btn-danger px-4 py-2">
                        Sí, salir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/utilidades.js"></script>
    <script src="js/sala.js"></script>
    <script src="js/buscadorSala.js"></script>
    <script src="js/cabecera.js"></script>


</body>

</html>