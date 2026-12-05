<?php require __DIR__ . '/parciales/head.php'; ?>

<body>
    <?php require __DIR__ . '/parciales/cabecera.php'; ?>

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
            <button type="button" class="btn btn-play-kahoot" data-bs-toggle="modal" data-bs-target="#modalCrearSala">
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

    <?php require __DIR__ . '/parciales/pie.php'; ?>