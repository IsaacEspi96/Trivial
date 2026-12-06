$(document).ready(function () {
  if ($("body").attr("data-terminada") === "1") return;

  const idPartida = $("body").attr("data-id-partida");
  const comprobar = () =>
    peticion("controladorResultados", {
      orden: "comprobarEstado",
      idPartida,
    }).done(function (respuesta) {
      if (respuesta.terminada) location.reload();
    });

  comprobar();
  setInterval(comprobar, 3000);
});
