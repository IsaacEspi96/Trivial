<nav class="navbar navbar-expand-lg navbar-kahoot py-3 mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="img/favicon/favicon.svg" alt="" class="me-2" style="height: 35px;">
            TRIVIAGMÁTICO
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <?php if ($usuario): ?>
                <div class="dropdown">
                    <button class="btn user-dropdown-btn dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= e($usuario['avatar']) ?>?t=<?= time() ?>" alt="Avatar" class="rounded-circle avatar-usuario" style="width: 32px; height: 32px; object-fit: cover;">
                        <span class="nombre-usuario"><?= e($usuario['nombre']) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                        <li><a class="dropdown-item" href="perfil.php"><i class="fa-solid fa-user text-primary me-2"></i>Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item logout-item" href="#" id="botonCerrarSesion"><i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-kahoot-login rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalLogin">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                    </button>
                    <button type="button" class="btn btn-kahoot-register rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalRegistro">
                        <i class="fa-solid fa-user-plus me-1"></i> Registrarse
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php if (!$usuario) require __DIR__ . '/modalesAcceso.php'; ?>