$(document).ready(function () {
  $("#cabecera-container").load("cabecera.html", function (respuesta, estado) {
    if (estado !== "error") comprobarSesion();
  });
});

function comprobarSesion() {
  peticion("controladorUsuario", { orden: "comprobarSesion" }).done(function (respuesta) {
    if (respuesta.activa) {
      mostrarUsuario(respuesta.usuario);
    } else {
      mostrarInvitado();
    }
  });
}

function mostrarUsuario(usuario) {
  const avatar = usuario.avatar || "img/avatars/defaultProfile.jpeg";
  const avatarSinCache = `${avatar}?t=${Date.now()}`;

  $("#contenedorUsuarioCabecera").html(`
    <div class="dropdown">
      <button class="btn user-dropdown-btn dropdown-toggle d-flex align-items-center gap-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="${escapeHTML(avatarSinCache)}" alt="Avatar" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
        <span>${escapeHTML(usuario.nombreUsuario)}</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu" aria-labelledby="userDropdown">
        <li>
          <a class="dropdown-item d-flex align-items-center gap-2" href="perfil.php">
            <i class="fa-solid fa-user text-primary"></i> Perfil
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item logout-item d-flex align-items-center gap-2" href="#" id="botonCerrarSesion">
            <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
          </a>
        </li>
      </ul>
    </div>
  `);

  $("#nombre").text(usuario.nombreUsuario);
  $("#fotoPerfil").attr("src", avatarSinCache);
  $("#colBotonJugar").removeClass("d-none");
  $("#colRanking").removeClass("col-lg-8").addClass("col-lg-7 col-xl-8");
}

function mostrarInvitado() {
  if ($("#nombre").length) {
    window.location.href = "index.php";
    return;
  }

  $("#contenedorUsuarioCabecera").html(`
    <button type="button" class="btn btn-kahoot-login rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalLogin">
      <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
    </button>
    <button type="button" class="btn btn-kahoot-register rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalRegistro">
      <i class="fa-solid fa-user-plus me-1"></i> Registrarse
    </button>
  `);
}

$(document).on("click", "#botonAceptarRegistro", function () {
  const contrasena = $("#regPassword").val();
  const $error = $("#errorRegistro");

  $("#formRegistro input").removeClass("is-invalid");
  $error.removeClass("text-success").addClass("text-danger").text("");

  if (contrasena !== $("#regPasswordConfirm").val()) {
    $("#regPassword, #regPasswordConfirm").addClass("is-invalid");
    $error.text("Las contraseñas no coinciden.");
    return;
  }

  peticion("controladorUsuario", {
    orden: "registrarUsuario",
    nombreUsuario: $("#regNombre").val().trim(),
    email: $("#regEmail").val().trim(),
    contrasena: contrasena,
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        $error.text(respuesta.error);
        $("#regNombre, #regEmail, #regPassword").addClass("is-invalid");
        return;
      }
      $error.removeClass("text-danger").addClass("text-success").text(respuesta.exito);
      $("#formRegistro")[0].reset();
      setTimeout(() => location.reload(), 1500);
    })
    .fail(() => $error.text("Error de conexión con el servidor."));
});

$(document).on("click", "#botonAceptarLogin", function () {
  const email = $("#loginEmail").val().trim();
  const contrasena = $("#loginPassword").val();
  const $error = $("#errorLogin");

  $("#loginEmail, #loginPassword").removeClass("is-invalid");
  $error.text("");

  if (!email || !contrasena) {
    $error.text("Todos los campos son obligatorios.");
    if (!email) $("#loginEmail").addClass("is-invalid");
    if (!contrasena) $("#loginPassword").addClass("is-invalid");
    return;
  }

  peticion("controladorUsuario", {
    orden: "comprobarUsuario",
    email: email,
    contrasena: contrasena,
    recuerdame: $("#recordar").is(":checked"),
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        $("#loginEmail, #loginPassword").addClass("is-invalid");
        $error.text(respuesta.error);
        return;
      }
      location.reload();
    })
    .fail(() => $error.text("Error de conexión con el servidor."));
});

$(document).on("click", "#botonCerrarSesion", function (evento) {
  evento.preventDefault();

  peticion("controladorUsuario", { orden: "cerrarSesion" }).always(function () {
    window.location.href = "index.php";
  });
});