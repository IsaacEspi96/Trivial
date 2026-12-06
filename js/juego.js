const PAUSA_FEEDBACK = 1800;
const ESTILOS_BOTON = [
  { color: "red", forma: "triangle" },
  { color: "blue", forma: "diamond" },
  { color: "yellow", forma: "circle" },
  { color: "green", forma: "square" },
];

const idPartida = parseInt(
  new URLSearchParams(window.location.search).get("idPartida"),
  10,
);
let preguntas = [];
let indice = 0;
let bloqueado = false;
let inicioPregunta = 0;

$(document).ready(function () {
  $("#respuestas").on("click", ".btn-answer", function () {
    responder($(this));
  });

  cargarPreguntas();
});

function pedirJuego(orden, datos = {}) {
  return peticion("controladorJuego", { orden, idPartida, ...datos });
}

function cargarPreguntas() {
  pedirJuego("cargarPreguntas")
    .done(function (datos) {
      if (datos.error) {
        mostrarError(datos.error);
        return;
      }

      preguntas = datos.preguntas;

      if (!preguntas.length) {
        mostrarError("Esta partida no tiene preguntas.");
        return;
      }

      indice = preguntas.findIndex((pregunta) => !pregunta.respondida);

      if (indice === -1) {
        irAResultados();
        return;
      }

      mostrarPregunta();
    })
    .fail(() => mostrarError("No se pudo conectar con el servidor."));
}

function mostrarPregunta() {
  const pregunta = preguntas[indice];
  const clave = "inicio_" + pregunta.idPartidaxPregunta;

  if (!sessionStorage.getItem(clave)) {
    sessionStorage.setItem(clave, Date.now());
  }

  inicioPregunta = Number(sessionStorage.getItem(clave));
  bloqueado = false;

  $("#textoPregunta").text(pregunta.nombrePregunta);
  $("#feedback").text("").removeClass("ok ko");
  $("#contadorPregunta").text(`Pregunta ${indice + 1} de ${preguntas.length}`);
  $("#barraProgreso").css("width", (indice / preguntas.length) * 100 + "%");

  const botones = pregunta.respuestas.map(function (respuesta, i) {
    const estilo = ESTILOS_BOTON[i % ESTILOS_BOTON.length];

    return $("<button>", {
      type: "button",
      class: `btn-answer ${estilo.color}`,
    })
      .attr("data-id-respuesta", respuesta.idRespuesta)
      .append($("<span>", { class: `shape ${estilo.forma}` }))
      .append(document.createTextNode(respuesta.nombreRespuesta));
  });

  $("#respuestas").removeClass("bloqueado").empty().append(botones);
}

function responder($boton) {
  if (bloqueado) return;
  bloqueado = true;
  $("#respuestas").addClass("bloqueado");

  const pregunta = preguntas[indice];

  pedirJuego("responder", {
    idPartidaxPregunta: pregunta.idPartidaxPregunta,
    idRespuesta: $boton.data("id-respuesta"),
    tiempoRespuesta: Date.now() - inicioPregunta,
  })
    .done(function (datos) {
      if (datos.terminada && datos.error) {
        irAResultados();
        return;
      }
      if (datos.recargar) {
        location.reload();
        return;
      }
      if (datos.error) {
        permitirReintento(datos.error);
        return;
      }

      mostrarFeedback($boton, datos);

      setTimeout(function () {
        if (datos.terminada || indice >= preguntas.length - 1) {
          terminar();
        } else {
          indice++;
          mostrarPregunta();
        }
      }, PAUSA_FEEDBACK);
    })
    .fail(() =>
      permitirReintento("No se pudo guardar la respuesta. Inténtalo de nuevo."),
    );
}

function permitirReintento(mensaje) {
  $("#feedback").text(mensaje).removeClass("ok").addClass("ko");
  $("#respuestas").removeClass("bloqueado");
  bloqueado = false;
}

function mostrarFeedback($boton, datos) {
  $("#respuestas .btn-answer").each(function () {
    const esCorrecta =
      $(this).data("id-respuesta") === datos.idRespuestaCorrecta;
    $(this).addClass(esCorrecta ? "correcta" : "atenuada");
  });

  if (!datos.acierto) {
    $boton.addClass("incorrecta");
  }

  $("#feedback")
    .text(
      datos.acierto
        ? "¡Correcto!"
        : "Respuesta incorrecta. La correcta está marcada.",
    )
    .removeClass("ok ko")
    .addClass(datos.acierto ? "ok" : "ko");
}

function terminar() {
  $("#barraProgreso").css("width", "100%");
  $("#respuestas").empty();
  $("#contadorPregunta").text("Partida terminada");
  $("#textoPregunta").text("¡Has terminado! Cargando resultados…");
  $("#feedback").text("").removeClass("ok ko");

  setTimeout(irAResultados, 1200);
}

function irAResultados() {
  window.location.href = "resultados.php?idPartida=" + idPartida;
}

function mostrarError(mensaje) {
  $("#respuestas").empty();
  $("#textoPregunta").text(mensaje);
  $("#feedback").html(
    '<a href="buscadorSala.php">Volver al buscador de salas</a>',
  );
}
