<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-dark">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold" id="loginModalLabel">
                    <i class="fa-solid fa-right-to-bracket text-primary me-2"></i>Iniciar sesión
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formLogin">
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control border-dark" id="loginEmail" placeholder="Correo electrónico">
                        <label for="loginEmail">Correo electrónico</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control border-dark" id="loginPassword" placeholder="Contraseña">
                        <label for="loginPassword">Contraseña</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" id="recordar" type="checkbox">
                        <label for="recordar" class="small">Recuérdeme durante 10 días</label>
                    </div>
                </form>
                <div id="errorLogin" class="text-danger fw-bold mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="botonAceptarLogin">Entrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-dark">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold" id="registroModalLabel">
                    <i class="fa-solid fa-user-plus text-success me-2"></i>Registrarse
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formRegistro">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border-dark" id="regNombre" placeholder="Nombre" maxlength="50">
                        <label for="regNombre">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control border-dark" id="regEmail" placeholder="Correo electrónico" maxlength="50">
                        <label for="regEmail">Correo electrónico</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control border-dark" id="regPassword" placeholder="Contraseña">
                        <label for="regPassword">Contraseña</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control border-dark" id="regPasswordConfirm" placeholder="Confirmar contraseña">
                        <label for="regPasswordConfirm">Confirmar contraseña</label>
                    </div>
                </form>
                <div id="errorRegistro" class="text-danger fw-bold mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success rounded-pill px-4" id="botonAceptarRegistro">Registrarse</button>
            </div>
        </div>
    </div>
</div>