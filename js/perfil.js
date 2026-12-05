peticion("controladorUsuario", { orden: "mostrarEstadisticas" }).done(function (respuesta) {
  if (respuesta.error) {
    mostrarAviso(respuesta.error);
    return;
  }
  $("#victorias").text(respuesta.victorias);
  $("#derrotas").text(respuesta.derrotas);
  $("#aciertos").text(respuesta.aciertos);
});

function cambiarNombre() {
  const nombre = $("#nuevoNombre").val().trim();

  if (!nombre) return;

  peticion("controladorUsuario", { orden: "cambiarNombre", nombreUsuario: nombre })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }
      $("#nuevoNombre").val("");
      comprobarSesion();
    })
    .fail(() => mostrarAviso("No se pudo cambiar el nombre."));
}

function borrarNombre() {
  $("#nuevoNombre").val("");
}

function seleccionarFoto() {
  $("#inputFoto").trigger("click");
}

$("#inputFoto").on("change", function () {
  const archivo = this.files[0];
  this.value = "";

  if (!archivo) return;

  if (!archivo.type.startsWith("image/")) {
    mostrarAviso("El archivo seleccionado no es una imagen.");
    return;
  }

  const datos = new FormData();
  datos.append("orden", "cambiarAvatar");
  datos.append("avatar", archivo);

  peticion("controladorUsuario", datos)
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }
      comprobarSesion();
    })
    .fail(() => mostrarAviso("No se pudo cambiar la foto."));
});

$("#modalCrearPregunta").on("show.bs.modal", function () {
  const $categorias = $("#idCategoria").html('<option value="">Selecciona una categoría</option>');

  peticion("controladorCategoria", { orden: "listarCategorias" })
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }
      respuesta.forEach(function (categoria) {
        $categorias.append($("<option>", { value: categoria.idCategoria, text: categoria.nombreCategoria }));
      });
    })
    .fail(() => mostrarAviso("No se han podido cargar las categorías."));
});

$("#formCrearPregunta").on("submit", function (evento) {
  evento.preventDefault();

  const formulario = this;
  const datos = { orden: "crearPregunta", idCategoria: $("#idCategoria").val() };
  const campos = {
    nombrePregunta: "#pregunta",
    respuestaCorrecta: "#respuestaCorrecta",
    respuestaIncorrecta1: "#respuestaIncorrecta1",
    respuestaIncorrecta2: "#respuestaIncorrecta2",
    respuestaIncorrecta3: "#respuestaIncorrecta3",
  };

  for (const [nombre, selector] of Object.entries(campos)) {
    datos[nombre] = $(selector).val().trim();

    if (!datos[nombre]) {
      mostrarAviso("Todos los campos son obligatorios.");
      return;
    }
  }

  const $boton = $("#btnCrearPregunta");
  const textoOriginal = $boton.html();
  $boton.prop("disabled", true).text("Creando pregunta...");

  peticion("controladorPregunta", datos)
    .done(function (respuesta) {
      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalCrearPregunta")).hide();
      formulario.reset();
      mostrarAviso("La pregunta ha sido creada correctamente", "exito");
    })
    .fail(() => mostrarAviso("No se ha podido crear la pregunta."))
    .always(() => $boton.prop("disabled", false).html(textoOriginal));
});