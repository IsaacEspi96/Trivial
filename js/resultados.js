$(document).ready(function () {
  // Si la página ya trae los resultados definitivos, no hay que preguntar más
  if ($("body").attr("data-terminada") === "1") return;

  const idPartida = $("body").attr("data-id-partida");

  comprobarEstadoPartida(idPartida);
  setInterval(function () {
    comprobarEstadoPartida(idPartida);
  }, 3000);
});

function comprobarEstadoPartida(idPartida) {
  $.ajax({
    url: "controladores/controladorResultados.php",
    type: "POST",
    dataType: "json",
    data: { orden: "comprobarEstado", idPartida: idPartida },
    success: function (respuesta) {
      if (respuesta.error) {
        console.error("Error del controlador:", respuesta.error);
        return;
      }
      // Recargamos para que PHP calcule la tabla con todas las respuestas
      if (respuesta.terminada === true) {
        location.reload();
      }
    },
  });
}

// INTERCEPTOR DE SALIDA: Saca al usuario y destruye la sala en cascada
$(document).on("click", "#btnVolverInicio", function (e) {
  e.preventDefault(); // Congelamos un instante la redirección

  const urlDestino = $(this).attr("href");
  // Leemos el ID de forma científica directamente desde el botón pulsado
  const idPartida = $(this).attr("data-id");

  if (!idPartida) {
    window.location.href = urlDestino;
    return;
  }

  $.ajax({
    url: "controladores/controladorResultados.php",
    type: "POST",
    dataType: "json",
    data: {
      orden: "registrarSalidaUsuario",
      idPartida: idPartida,
    },
    success: function (response) {
      console.log(
        "Servidor procesó la salida. Usuarios restantes: " +
          response.usuarios_quedan,
      );
    },
    error: function (error) {
      console.error("Error técnico al salir de la sala:", error);
    },
    complete: function () {
      // Rompemos la pausa y mandamos al jugador al menú de inicio limpio
      window.location.href = urlDestino;
    },
  });
});
