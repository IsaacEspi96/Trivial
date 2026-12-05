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
