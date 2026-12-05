<?php require __DIR__ . '/parciales/head.php'; ?>

<body>
    <?php require __DIR__ . '/parciales/cabecera.php'; ?>

    <div class="perfil-container">

        <div class="perfil-card">

            <!-- CABECERA -->
            <div class="perfil-header">
                <i class="bi bi-person-circle"></i>
                Mi perfil
            </div>

            <div class="perfil-content">

                <div class="row align-items-center g-5">

                    <!-- PERFIL -->
                    <div class="col-md-6 text-center">

                        <!-- Nombre -->
                        <h1 id="nombre" class="nombre nombre-usuario"><?= e($usuario['nombre']) ?></h1>

                        <!-- FOTO DE PERFIL -->
                        <div class="foto-container">

                            <img id="fotoPerfil"
                                src="<?= e($usuario['avatar']) ?>?t=<?= time() ?>"
                                alt="Foto de perfil"
                                class="avatar rounded-circle avatar-usuario">

                            <!-- Botón lápiz -->
                            <button type="button"
                                class="btn-foto"
                                id="btnFoto"
                                title="Cambiar foto de perfil"
                                aria-label="Cambiar foto de perfil">
                                <i class="bi bi-pencil-fill"></i>
                            </button>

                            <!-- Input oculto -->
                            <input type="file"
                                id="inputFoto"
                                accept="image/*"
                                hidden>

                        </div>

                        <!-- CAMBIAR NOMBRE -->
                        <div class="formulario-nombre">

                            <label for="nuevoNombre" class="form-label">
                                Cambia tu nombre
                            </label>

                            <input type="text"
                                id="nuevoNombre"
                                class="form-control mb-3"
                                maxlength="50"
                                placeholder="Escribe tu nuevo nombre">

                            <div class="d-flex justify-content-center gap-2">

                                <button type="button"
                                    class="btn-perfil-cambiar"
                                    id="btnCambiarNombre">
                                    <i class="bi bi-check-lg"></i>
                                    Cambiar nombre
                                </button>

                                <button type="button"
                                    class="btn-perfil-borrar"
                                    id="btnBorrarNombre">
                                    <i class="bi bi-x-lg"></i>
                                    Borrar
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- ESTADÍSTICAS -->
                    <div class="col-md-6">

                        <div class="estadisticas">

                            <h2>
                                <i class="bi bi-bar-chart-fill"></i>
                                Estadísticas
                            </h2>

                            <div class="estadistica estadistica-victorias">
                                <i class="bi bi-trophy-fill"></i>
                                &nbsp; Victorias:
                                <strong><?= (int)$estadisticas['victorias'] ?></strong>
                            </div>

                            <div class="estadistica estadistica-derrotas">
                                <i class="bi bi-x-circle-fill"></i>
                                &nbsp; Derrotas:
                                <strong><?= (int)$estadisticas['derrotas'] ?></strong>
                            </div>

                            <div class="estadistica estadistica-aciertos">
                                <i class="bi bi-bullseye"></i>
                                &nbsp; Aciertos:
                                <strong><?= (int)$estadisticas['aciertos'] ?></strong>
                            </div>

                            <!-- CREAR PREGUNTA -->
                            <div class="text-center mt-4">
                                <button type="button"
                                    class="btn btn-play-kahoot"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCrearPregunta">
                                    <i class="bi bi-plus-circle-fill"></i>
                                    Crear pregunta
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- MODAL CREAR PREGUNTA -->
    <div class="modal fade"
        id="modalCrearPregunta"
        tabindex="-1"
        aria-labelledby="modalCrearPreguntaLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content modal-kahoot">

                <div class="modal-header modal-kahoot-header">
                    <h5 class="modal-title" id="modalCrearPreguntaLabel">
                        <i class="bi bi-question-circle-fill me-2"></i>
                        Crear pregunta
                    </h5>
                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                    </button>
                </div>

                <div class="modal-body p-4">

                    <form id="formCrearPregunta">

                        <!-- PREGUNTA -->
                        <div class="mb-4">
                            <label for="pregunta" class="form-label fw-semibold">
                                <i class="bi bi-question-lg me-1"></i>
                                Pregunta
                            </label>
                            <textarea id="pregunta"
                                name="pregunta"
                                class="form-control input-kahoot"
                                rows="3"
                                placeholder="Escribe aquí la pregunta..."
                                required></textarea>
                        </div>

                        <!-- CATEGORÍA -->
                        <div class="mb-4">
                            <label for="idCategoria" class="form-label fw-semibold">
                                <i class="bi bi-folder-fill me-1"></i>
                                Categoría
                            </label>
                            <select id="idCategoria"
                                name="idCategoria"
                                class="form-select input-kahoot"
                                required>
                                <option value="">Selecciona una categoría</option>
                            </select>
                        </div>

                        <!-- RESPUESTA CORRECTA -->
                        <div class="mb-3">
                            <label for="respuestaCorrecta" class="form-label fw-semibold text-success">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Respuesta correcta
                            </label>
                            <input type="text"
                                id="respuestaCorrecta"
                                name="respuestaCorrecta"
                                class="form-control input-kahoot"
                                placeholder="Escribe la respuesta correcta..."
                                required>
                        </div>

                        <!-- RESPUESTAS INCORRECTAS -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-danger">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                Respuestas incorrectas
                            </label>

                            <input type="text"
                                id="respuestaIncorrecta1"
                                name="respuestaIncorrecta1"
                                class="form-control input-kahoot mb-2"
                                placeholder="Respuesta incorrecta 1"
                                required>

                            <input type="text"
                                id="respuestaIncorrecta2"
                                name="respuestaIncorrecta2"
                                class="form-control input-kahoot mb-2"
                                placeholder="Respuesta incorrecta 2"
                                required>

                            <input type="text"
                                id="respuestaIncorrecta3"
                                name="respuestaIncorrecta3"
                                class="form-control input-kahoot"
                                placeholder="Respuesta incorrecta 3"
                                required>
                        </div>

                    </form>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Cancelar
                    </button>

                    <button type="submit" form="formCrearPregunta" class="btn btn-kahoot-register" id="btnCrearPregunta">
                        <i class="bi bi-check-lg me-1"></i>
                        Crear pregunta
                    </button>
                </div>

            </div>

        </div>

    </div>

    <?php require __DIR__ . '/parciales/pie.php'; ?>