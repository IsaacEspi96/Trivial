let intervalo = null;
let turno = 0;
let idPartidaActual = null;
let htmlMostrado = "";

$(document).ready(comprobarSala);

function comprobarSala() {
  peticion("controladorEquipoxUsuario", { orden: "obtenerSalaUsuario" })
    .done(function (respuesta) {
      if (respuesta.asociado) {
        verSala(respuesta.idPartida);
      } else {
        verBuscador();
      }
    })
    .fail(verBuscador);
}

function detener() {
  clearInterval(intervalo);
  turno++;
}

function iniciarRefresco(refrescar, cada) {
  detener();
  const miTurno = turno;
  refrescar(miTurno);
  intervalo = setInterval(() => refrescar(miTurno), cada);
}

function verBuscador() {
  idPartidaActual = null;
  $("#contenedorCrearSala").show();
  iniciarRefresco(refrescarBuscador, 5000);
}

function verSala(idPartida) {
  idPartidaActual = idPartida;
  $("#contenedorCrearSala").hide();
  iniciarRefresco((miTurno) => refrescarSala(idPartida, miTurno), 2000);
}

function mostrar(html) {
  if (html === htmlMostrado) return;
  htmlMostrado = html;
  $("#contenedorSalas").html(html);
}

function datosSala(idPartida) {
  return $.when(
    peticion("controladorPartida", { orden: "getEquipos", idPartida }),
    peticion("controladorPartida", { orden: "getJugadores", idPartida }),
  ).then((equipos, jugadores) => ({
    equipos: equipos[0],
    jugadores: jugadores[0],
  }));
}

function refrescarBuscador(miTurno) {
  peticion("controladorPartida", { orden: "listar" }).done(function (partidas) {
    if (miTurno !== turno || !Array.isArray(partidas)) return;

    const pendientes = partidas.map((partida) =>
      datosSala(partida.idPartida).then((datos) => ({ partida, ...datos })),
    );

    Promise.all(pendientes).then(function (salas) {
      if (miTurno !== turno) return;

      const html = salas
        .filter((sala) => sala.jugadores.length)
        .map((sala) =>
          tarjetaSala(sala.partida, sala.equipos, sala.jugadores, true),
        )
        .join("");

      mostrar(
        html ||
          '<div class="col-12 text-center"><p class="text-muted">No hay salas disponibles actualmente.</p></div>',
      );
    });
  });
}

function refrescarSala(idPartida, miTurno) {
  peticion("controladorPartida", { orden: "buscar", idPartida }).done(
    function (partida) {
      if (miTurno !== turno) return;

      if (partida.error) {
        if (partida.eliminada) {
          verBuscador();
          mostrarAviso("El anfitrión ha cerrado la sala.");
        }
        return;
      }

      if (partida.fechaInicio) {
        irAlJuego(idPartida);
        return;
      }

      datosSala(idPartida).then(function ({ equipos, jugadores }) {
        if (miTurno !== turno) return;
        mostrar(tarjetaSala(partida, equipos, jugadores, false));
      });
    },
  );
}

function irAlJuego(idPartida) {
  detener();
  window.location.href = "juego.php?idPartida=" + idPartida;
}

function filaJugador(partida, jugador) {
  const esHost = jugador.idUsuario == partida.idUsuario;

  return `
    <div class="jugador border border-2 d-flex align-items-center justify-content-between ${esHost ? "jugador-host" : ""}">
      <div>
        <span class="avatar"><i class="bi ${esHost ? "bi-award-fill" : "bi-person-fill"}"></i></span>
        ${escapeHTML(jugador.nombreUsuario)}
      </div>
      ${esHost ? '<span class="badge bg-warning text-dark ms-2">HOST</span>' : ""}
    </div>
  `;
}

function columnaEquipo(partida, equipo, jugadores, enBuscador) {
  const filas = jugadores
    .filter((jugador) => jugador.idEquipo == equipo.idEquipo)
    .map((jugador) => filaJugador(partida, jugador))
    .join("");

  const boton = enBuscador
    ? `<button type="button" class="btn-unirse w-100 btn-unirse-equipo mt-2" data-id-partida="${partida.idPartida}" data-id-equipo="${equipo.idEquipo}">Unirse</button>`
    : "";

  return `
    <div class="equipo me-2 ms-2 p-3 border rounded">
      <h6>${escapeHTML(equipo.nombreEquipo)}</h6>
      <div class="jugadores mb-2">${filas || '<div class="text-muted small">Sin jugadores</div>'}</div>
      ${boton}
    </div>
  `;
}

function accionesSala(esHost) {
  const iniciar = esHost
    ? '<button type="button" class="btn btn-success btn-lg px-4 btn-iniciar-partida"><i class="bi bi-controller"></i> ¡Iniciar Partida!</button>'
    : "";

  return `
    <div class="sala-acciones text-center mt-4 pt-3 border-top d-flex justify-content-center gap-3">
      <button type="button" class="btn btn-outline-danger btn-abandonar-sala" data-es-host="${esHost}">Abandonar sala</button>
      ${iniciar}
    </div>
  `;
}

function tarjetaSala(partida, equipos, jugadores, enBuscador) {
  return `
    <div class="col-12 col-md-10 col-lg-8">
      <div class="sala card p-3 shadow-sm mb-4">
        <div class="sala-header h4 text-center mb-3 text-white">${escapeHTML(partida.nombrePartida)}</div>
        <div class="sala-body">
          <div class="equipos d-flex justify-content-around">
            ${equipos.map((equipo) => columnaEquipo(partida, equipo, jugadores, enBuscador)).join("")}
          </div>
          ${enBuscador ? "" : accionesSala(partida.esHost)}
        </div>
      </div>
    </div>
  `;
}

$(document).on("click", ".btn-unirse-equipo", function () {
  const $boton = $(this);
  const idPartida = $boton.data("id-partida");
  const restaurar = () => $boton.prop("disabled", false).text("Unirse");

  $boton.prop("disabled", true).text("Uniéndose...");

  peticion("controladorEquipoxUsuario", {
    orden: "registrarUsuarioEnEquipo",
    idEquipo: $boton.data("id-equipo"),
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        restaurar();
        return;
      }
      verSala(idPartida);
    })
    .fail(function () {
      mostrarAviso("No se ha podido unir al equipo.");
      restaurar();
    });
});

$(document).on("click", ".btn-iniciar-partida", function () {
  const $boton = $(this);
  const idPartida = idPartidaActual;
  const textoOriginal = $boton.html();
  const restaurar = () => $boton.prop("disabled", false).html(textoOriginal);

  $boton
    .prop("disabled", true)
    .html(
      '<span class="spinner-border spinner-border-sm"></span> Iniciando...',
    );

  peticion("controladorPartida", { orden: "iniciar", idPartida })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        restaurar();
        return;
      }
      irAlJuego(idPartida);
    })
    .fail(function () {
      mostrarAviso("Ocurrió un error al iniciar la partida.");
      restaurar();
    });
});

function modalAbandonar() {
  return bootstrap.Modal.getOrCreateInstance(
    document.getElementById("modalAbandonarSala"),
  );
}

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

  modalAbandonar().show();
});

$(document).on("click", "#btnConfirmarAbandonar", function () {
  const idPartida = idPartidaActual;
  const volver = (mensaje) => {
    mostrarAviso(mensaje);
    verSala(idPartida);
  };

  $(this).prop("disabled", true).text("Saliendo...");
  detener();

  peticion("controladorEquipoxUsuario", { orden: "salirDeSala" })
    .done(function (respuesta) {
      if (respuesta.error) {
        volver(respuesta.error);
        return;
      }
      verBuscador();
    })
    .fail(() => volver("No se pudo salir de la sala."))
    .always(() => modalAbandonar().hide());
});

function marcarError(selector, mensaje) {
  $(selector)
    .addClass("is-invalid")
    .after(
      $("<div>", {
        class: "mensaje-error-sala text-danger mt-1 small",
        text: mensaje,
      }),
    );
}

$(document).on("input", ".input-kahoot", function () {
  $(this).removeClass("is-invalid").next(".mensaje-error-sala").remove();
});

$(document).on("click", "#btnCrearSala", function () {
  const nombrePartida = $("#nombreSala").val().trim();
  const nombreEquipo1 = $("#nombreEquipo1").val().trim();
  const nombreEquipo2 = $("#nombreEquipo2").val().trim();
  let valido = true;
  const comprobar = (condicion, selector, mensaje) => {
    if (!condicion) return;
    marcarError(selector, mensaje);
    valido = false;
  };

  $(".mensaje-error-sala").remove();
  $(".input-kahoot").removeClass("is-invalid");

  comprobar(
    nombrePartida.length < 3,
    "#nombreSala",
    "El nombre de la sala debe tener al menos 3 caracteres.",
  );
  comprobar(
    nombreEquipo1.length < 2,
    "#nombreEquipo1",
    "El nombre del equipo debe tener al menos 2 caracteres.",
  );
  comprobar(
    nombreEquipo2.length < 2,
    "#nombreEquipo2",
    "El nombre del equipo debe tener al menos 2 caracteres.",
  );
  comprobar(
    nombreEquipo2.length >= 2 &&
      nombreEquipo1.toLowerCase() === nombreEquipo2.toLowerCase(),
    "#nombreEquipo2",
    "Los dos equipos deben tener nombres diferentes.",
  );

  if (!valido) return;

  const $boton = $(this);
  $boton.prop("disabled", true).text("Creando sala...");

  peticion("controladorPartida", {
    orden: "crear",
    nombrePartida,
    nombreEquipo1,
    nombreEquipo2,
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }
      bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalCrearSala"),
      ).hide();
      $("#modalCrearSala input").val("");
      comprobarSala();
    })
    .fail(() => mostrarAviso("No se ha podido crear la sala."))
    .always(() => $boton.prop("disabled", false).text("Crear sala"));
});
