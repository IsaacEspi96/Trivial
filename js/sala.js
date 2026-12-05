let usuarioYaEstaEnEquipo = false;
let intervaloSala = null;
let idPartidaActual = null;
let htmlSala = "";

$(document).ready(function () {
  comprobarSalaUsuario();
});

function comprobarSalaUsuario() {
  $.ajax({
    url: "controladores/controladorEquipoxUsuario.php",
    type: "POST",
    dataType: "json",
    data: { orden: "obtenerSalaUsuario" },
  })
    .done(function (respuesta) {
      if (respuesta.asociado) {
        cargarSalaUsuario(respuesta.idPartida);
      } else {
        volverAlBuscador();
      }
    })
    .fail(volverAlBuscador);
}

function detenerSala() {
  clearInterval(intervaloSala);
  idPartidaActual = null;
}

function volverAlBuscador() {
  detenerSala();
  usuarioYaEstaEnEquipo = false;
  htmlSala = "";
  $("#contenedorSalas").empty();
  $("#contenedorCrearSala").show();
  iniciarActualizacionSalas();
}

function cargarSalaUsuario(idPartida) {
  detenerSala();
  clearInterval(intervaloBuscadorSalas);
  usuarioYaEstaEnEquipo = true;
  idPartidaActual = idPartida;
  htmlSala = "";
  $("#contenedorCrearSala").hide();
  $("#contenedorSalas").empty();

  actualizarSala(idPartida);
  intervaloSala = setInterval(function () {
    actualizarSala(idPartida);
  }, 2000);
}

function pedirPartida(orden, idPartida) {
  return $.ajax({
    url: "controladores/controladorPartida.php",
    type: "POST",
    dataType: "json",
    data: { orden: orden, idPartida: idPartida },
  });
}

function actualizarSala(idPartida) {
  pedirPartida("buscar", idPartida).done(function (partida) {
    if (idPartida !== idPartidaActual) return;

    if (partida.error) {
      if (partida.eliminada) {
        volverAlBuscador();
        mostrarAviso("El anfitrión ha cerrado la sala.");
      }
      return;
    }

    if (partida.fechaInicio) {
      detenerSala();
      window.location.href = "juego.php?idPartida=" + idPartida;
      return;
    }

    $.when(
      pedirPartida("getEquipos", idPartida),
      pedirPartida("getJugadores", idPartida),
    ).done(function (equipos, jugadores) {
      if (idPartida !== idPartidaActual) return;
      pintarSala(partida, equipos[0], jugadores[0]);
    });
  });
}

function generarJugadorHTML(partida, jugador) {
  const esHost = jugador.idUsuario == partida.idUsuario;
  const icono = esHost ? "bi-award-fill" : "bi-person-fill";

  return `
    <div class="jugador border border-2 d-flex align-items-center justify-content-between ${esHost ? "jugador-host" : ""}">
      <div>
        <span class="avatar"><i class="bi ${icono}"></i></span>
        ${escapeHTML(jugador.nombreUsuario)}
      </div>
      ${esHost ? '<span class="badge bg-warning text-dark ms-2">HOST</span>' : ""}
    </div>
  `;
}

function pintarSala(partida, equipos, jugadores) {
  const equiposHTML = equipos
    .map(function (equipo) {
      const lista = jugadores
        .filter((jugador) => jugador.idEquipo == equipo.idEquipo)
        .map((jugador) => generarJugadorHTML(partida, jugador))
        .join("");

      return `
        <div class="equipo me-2 ms-2 p-3 border rounded">
          <h6>${escapeHTML(equipo.nombreEquipo)}</h6>
          <div class="jugadores mb-2">
            ${lista || '<div class="text-muted small">Sin jugadores</div>'}
          </div>
        </div>
      `;
    })
    .join("");

  const botonIniciar = partida.esHost
    ? `<button type="button" class="btn btn-success btn-lg px-4 btn-iniciar-partida" data-id-partida="${partida.idPartida}">
         <i class="bi bi-controller"></i> ¡Iniciar Partida!
       </button>`
    : "";

  const html = `
    <div class="col-12 col-md-10 col-lg-8" id="salaActual">
      <div class="sala card p-3 shadow-sm mb-4">
        <div class="sala-header h4 text-center mb-3 text-white">
          ${escapeHTML(partida.nombrePartida)}
        </div>
        <div class="sala-body">
          <div class="equipos d-flex justify-content-around">${equiposHTML}</div>
          <div class="sala-acciones text-center mt-4 pt-3 border-top d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-outline-danger btn-abandonar-sala" data-es-host="${partida.esHost}">
              Abandonar sala
            </button>
            ${botonIniciar}
          </div>
        </div>
      </div>
    </div>
  `;

  $("#contenedorSalas .sala-item, #mensajeSinSalas").remove();

  if (html !== htmlSala || !$("#salaActual").length) {
    htmlSala = html;
    $("#contenedorSalas").html(html);
  }
}

$(document).on("click", ".btn-iniciar-partida", function () {
  const boton = $(this);
  const idPartida = boton.data("id-partida");
  const textoOriginal = boton.html();

  boton
    .prop("disabled", true)
    .html(
      '<span class="spinner-border spinner-border-sm"></span> Iniciando...',
    );

  pedirPartida("iniciar", idPartida)
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        boton.prop("disabled", false).html(textoOriginal);
        return;
      }
      window.location.href = "juego.php?idPartida=" + idPartida;
    })
    .fail(function () {
      mostrarAviso("Ocurrió un error al iniciar la partida.");
      boton.prop("disabled", false).html(textoOriginal);
    });
});

$(document).on("click", ".btn-unirse-equipo", function () {
  const boton = $(this);
  const idEquipo = boton.data("id-equipo");
  const idPartida = boton.data("id-partida");

  boton.prop("disabled", true).text("Uniéndose...");

  $.ajax({
    url: "controladores/controladorEquipoxUsuario.php",
    type: "POST",
    dataType: "json",
    data: { orden: "registrarUsuarioEnEquipo", idEquipo: idEquipo },
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        boton.prop("disabled", false).text("Unirse");
        cargarSalas();
        return;
      }
      cargarSalaUsuario(idPartida);
    })
    .fail(function () {
      mostrarAviso("No se ha podido unir al equipo.");
      boton.prop("disabled", false).text("Unirse");
    });
});

$(document).on("click", ".btn-abandonar-sala", function () {
  const esHost = $(this).data("es-host") === true;

  $("#modalAbandonarSalaMensaje").text(
    esHost
      ? "Si abandonas la sala como anfitrión, la partida terminará para todos los jugadores."
      : "Si sales de la sala, perderás tu lugar en el equipo.",
  );
  $("#btnConfirmarAbandonar")
    .prop("disabled", false)
    .text(esHost ? "Sí, terminar partida" : "Sí, salir");

  bootstrap.Modal.getOrCreateInstance(
    document.getElementById("modalAbandonarSala"),
  ).show();
});

$(document).on("click", "#btnConfirmarAbandonar", function () {
  const boton = $(this);
  const idPartida = idPartidaActual;
  const modal = bootstrap.Modal.getOrCreateInstance(
    document.getElementById("modalAbandonarSala"),
  );

  boton.prop("disabled", true).text("Saliendo...");
  detenerSala();

  $.ajax({
    url: "controladores/controladorEquipoxUsuario.php",
    type: "POST",
    dataType: "json",
    data: { orden: "salirDeSala" },
  })
    .done(function (respuesta) {
      modal.hide();
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        cargarSalaUsuario(idPartida);
        return;
      }
      volverAlBuscador();
    })
    .fail(function () {
      modal.hide();
      mostrarAviso("No se pudo salir de la sala.");
      cargarSalaUsuario(idPartida);
    });
});

function escapeHTML(texto) {
  return $("<div>")
    .text(texto ?? "")
    .html();
}
