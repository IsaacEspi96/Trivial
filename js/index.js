$(document).ready(cargarRanking);

function cargarRanking() {
  peticion("controladorUsuario", { orden: "obtenerRanking" })
    .done(function (respuesta) {
      if (respuesta.exito && respuesta.ranking.length) {
        pintarRanking(respuesta.ranking);
      } else {
        mostrarMensajeRanking("info", "fa-info-circle", "Aún no hay partidas registradas para mostrar el ranking.");
      }
    })
    .fail(() => mostrarMensajeRanking("danger", "fa-exclamation-triangle", "Error al cargar la clasificación."));
}

function mostrarMensajeRanking(tipo, icono, texto) {
  $("#ranking-container").html(`
    <div class="alert alert-${tipo} my-3">
      <i class="fa-solid ${icono} me-2"></i>${texto}
    </div>
  `);
}

function iconoPosicion(posicion) {
  const colores = ["#ffc107", "#6c757d", "#cd7f32"];

  if (posicion > colores.length) {
    return `<span class="fw-bold text-muted">${posicion}</span>`;
  }

  return `<i class="fa-solid fa-medal fa-lg" style="color: ${colores[posicion - 1]};" title="${posicion}º Puesto"></i>`;
}

function pintarRanking(jugadores) {
  const filas = jugadores
    .map(
      (jugador, indice) => `
        <tr>
          <td class="fw-bold fs-5">${iconoPosicion(indice + 1)}</td>
          <td class="text-start fw-bold">
            <img src="${escapeHTML(jugador.avatar || "img/avatars/defaultProfile.jpeg")}" alt="Avatar" class="rounded-circle me-2 border" style="width: 32px; height: 32px; object-fit: cover;">
            ${escapeHTML(jugador.nombreUsuario)}
          </td>
          <td><span class="badge bg-success rounded-pill px-3 py-2 fs-6">${jugador.victorias}</span></td>
          <td><span class="badge bg-danger rounded-pill px-3 py-2 fs-6">${jugador.derrotas}</span></td>
          <td class="fw-bold text-primary fs-6">${jugador.aciertos}</td>
          <td><span class="badge bg-info text-dark rounded-pill px-2 py-1">${jugador.porcentajeVictoria}%</span></td>
        </tr>
      `,
    )
    .join("");

  $("#ranking-container")
    .removeClass("text-center p-4 ranking-placeholder")
    .html(`
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0 text-center">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th class="text-start"><i class="fa-solid fa-user"></i><br>Jugador</th>
              <th><i class="fa-solid fa-trophy text-warning"></i><br>Victorias</th>
              <th><i class="fa-solid fa-xmark text-danger"></i><br>Derrotas</th>
              <th><i class="fa-solid fa-bullseye text-success"></i><br>Aciertos</th>
              <th><i class="fa-solid fa-medal text-info"></i><br>Efectividad</th>
            </tr>
          </thead>
          <tbody>${filas}</tbody>
        </table>
      </div>
    `);
}