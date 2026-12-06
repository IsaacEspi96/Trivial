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
      $error
        .removeClass("text-danger")
        .addClass("text-success")
        .text(respuesta.exito);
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
