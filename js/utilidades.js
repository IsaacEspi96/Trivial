function peticion(controlador, datos) {
  const opciones = {
    url: `controladores/${controlador}.php`,
    type: "POST",
    dataType: "json",
    data: datos,
  };

  if (datos instanceof FormData) {
    opciones.processData = false;
    opciones.contentType = false;
  }

  return $.ajax(opciones);
}

function escapeHTML(texto) {
  return $("<div>")
    .text(texto ?? "")
    .html();
}

function mostrarAviso(mensaje, tipo = "error") {
  let $contenedor = $("#contenedorAvisos");

  if (!$contenedor.length) {
    $contenedor = $("<div>", {
      id: "contenedorAvisos",
      class:
        "toast-container position-fixed top-0 start-50 translate-middle-x p-3",
    }).appendTo("body");
  }

  const icono =
    tipo === "exito" ? "bi-check-circle-fill" : "bi-exclamation-triangle-fill";

  const $aviso = $(`
    <div class="toast aviso-kahoot aviso-${tipo}" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex align-items-center">
        <div class="toast-body d-flex align-items-center gap-2">
          <i class="bi ${icono}"></i>
          <span></span>
        </div>
        <button type="button" class="btn-close btn-close-white me-3 ms-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
      </div>
    </div>
  `);

  $aviso.find("span").text(mensaje);
  $contenedor.append($aviso);
  $aviso.on("hidden.bs.toast", () => $aviso.remove());

  new bootstrap.Toast($aviso[0], { delay: 4000 }).show();
}
