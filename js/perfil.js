$.ajax({
  method: "POST",
  url: "controladores/controladorUsuario.php",
  data: {
    orden: "mostrarEstadisticas",
  },
}).done(function (respuesta) {
  respuesta = JSON.parse(respuesta);
  if (respuesta.error) {
    mostrarAviso(respuesta.error);
  } else {
    $("#victorias").text(respuesta.victorias);
    $("#derrotas").text(respuesta.derrotas);
    $("#aciertos").text(respuesta.aciertos);
  }
});

function cambiarNombre() {
  let nuevoNombre = $("#nuevoNombre").val().trim();

  if (nuevoNombre === "") {
    return;
  }

  $.ajax({
    method: "POST",
    url: "controladores/controladorUsuario.php",
    data: {
      nombreUsuario: nuevoNombre,
      orden: "cambiarNombre",
    },
  }).done(function (respuesta) {
    respuesta = JSON.parse(respuesta);
    if (respuesta.error) {
      mostrarAviso(respuesta.error);
    } else {
      $("#nombre").text(respuesta.nombreUsuario);
      $("#nuevoNombre").val("");
      comprobarSesion();
    }
    
  });
}

function borrarNombre() {
  document.getElementById("nuevoNombre").value = "";
}

function seleccionarFoto() {
  $("#inputFoto").click();
 
}

$("#inputFoto").change(function () {
  let archivo = this.files[0];

  if (!archivo) {
    return;
  }
  
  if (!archivo.type.startsWith("image/")) {
    mostrarAviso("El archivo seleccionado no es una imagen.");
    $("#inputFoto").val("");
    return;
  }

  let datos = new FormData();
  datos.append("avatar", archivo);
  datos.append("orden", "cambiarAvatar");

  $.ajax({
    method: "POST",
    url: "controladores/controladorUsuario.php",
    data: datos,
    processData: false,
    contentType: false,
  }).done(function (respuesta) {
    respuesta = JSON.parse(respuesta);
    if (respuesta.error) {
      mostrarAviso(respuesta.error);
    } else {
      $("#fotoPerfil").attr(
        "src",
        respuesta.avatar + "?t=" + new Date().getTime()
      );
      comprobarSesion();
    }
  });
});

$("#modalCrearPregunta").on("show.bs.modal", function () {
  const selectCategoria = $("#idCategoria");

  selectCategoria.empty();

  selectCategoria.append('<option value="">Selecciona una categoría</option>');

  $.ajax({
    url: "controladores/controladorCategoria.php",
    type: "POST",
    dataType: "json",

    data: {
      orden: "listarCategorias",
    },

    success: function (respuesta) {

      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        return;
      }

      $.each(respuesta, function (index, categoria) {
        selectCategoria.append(
          $("<option>", {
            value: categoria.idCategoria,
            text: categoria.nombreCategoria,
          })
        );
      });
    },

    error: function (xhr, status, error) {
      console.error("Error al cargar las categorías:", error);
      console.error("Respuesta del servidor:", xhr.responseText);
      mostrarAviso("No se han podido cargar las categorías.");
    },
  });
});

$("#formCrearPregunta").on("submit", function (e) {
  e.preventDefault();

  const boton = $("#btnCrearPregunta");

  const pregunta = $("#pregunta").val().trim();
  const respuestaCorrecta = $("#respuestaCorrecta").val().trim();
  const respuestaIncorrecta1 = $("#respuestaIncorrecta1").val().trim();
  const respuestaIncorrecta2 = $("#respuestaIncorrecta2").val().trim();
  const respuestaIncorrecta3 = $("#respuestaIncorrecta3").val().trim();

  if (
    pregunta === "" ||
    respuestaCorrecta === "" ||
    respuestaIncorrecta1 === "" ||
    respuestaIncorrecta2 === "" ||
    respuestaIncorrecta3 === ""
  ) {
    mostrarAviso("Todos los campos son obligatorios.");
    return;
  }

  boton.prop("disabled", true);
  boton.text("Creando pregunta...");

  $.ajax({
    url: "controladores/controladorPregunta.php",
    type: "POST",
    dataType: "json",
    data: {
      orden: "crearPregunta",
      idCategoria: $("#idCategoria").val(),
      nombrePregunta: pregunta,
      respuestaCorrecta: respuestaCorrecta,
      respuestaIncorrecta1: respuestaIncorrecta1,
      respuestaIncorrecta2: respuestaIncorrecta2,
      respuestaIncorrecta3: respuestaIncorrecta3,
    },

    success: function (respuesta) {

      if (respuesta.error) {
        mostrarAviso(respuesta.error);
        boton.prop("disabled", false);
        boton.text("Crear pregunta");
        return;
      }

      if (respuesta.exito) {

        $("#modalCrearPregunta").modal("hide");
        $("#formCrearPregunta")[0].reset();

        boton.prop("disabled", false);
        boton.text("Crear pregunta");

        mostrarAviso("La pregunta ha sido creada correctamente", "exito");
      }
    },

    error: function (xhr, status, error) {
      console.error("Error al crear la pregunta:", error);
      console.error("Respuesta del servidor:", xhr.responseText);
      mostrarAviso("No se ha podido crear la pregunta.");

      boton.prop("disabled", false);
      boton.text("Crear pregunta");
    },
  });
});