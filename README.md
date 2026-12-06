# Trivialocal

Trivialocal es una aplicación web para jugar al trivial por equipos, con un estilo inspirado en Kahoot. Los jugadores se registran, crean o buscan una sala, se reparten en dos equipos y responden a 10 preguntas aleatorias. Cada acierto suma puntos y el jugador que menos tarda en acertar una pregunta se lleva un punto extra. Gana el equipo con más puntos.

## Capturas de pantalla

![Página principal con el ranking](img/screenshots/inicio.png)
![Buscador de salas](img/screenshots/buscadorSala.png)
![Sala de espera](img/screenshots/sala.png)
![Pregunta durante la partida](img/screenshots/juego.png)
![Resultados de la partida](img/screenshots/resultados.png)
![Perfil de usuario](img/screenshots/perfil.png)

## Cómo se juega

1. Registrarse e iniciar sesión.
2. Pulsar **¡JUGAR!** para entrar al buscador de salas.
3. Crear una sala, indicando su nombre y el nombre de los dos equipos, o unirse a uno de los equipos de una sala abierta.
4. El anfitrión (quien creó la sala) inicia la partida cuando cada equipo tiene al menos un jugador. Por tanto, hacen falta como mínimo dos jugadores.
5. Cada jugador responde las 10 preguntas a su ritmo.
6. Cuando todos terminan, aparece la clasificación por equipos y la individual.

## Puntuación

- Cada acierto vale 1 punto.
- El jugador que menos tarda en acertar una pregunta se lleva 2 puntos en lugar de 1. El tiempo se mide desde que la pregunta aparece en pantalla hasta que se responde.
- Los puntos de un equipo son la suma de los puntos de sus jugadores.
- Gana el equipo con más puntos. Sus jugadores suman una victoria y los del otro equipo una derrota.
- En caso de empate nadie suma victoria ni derrota, aunque los aciertos sí se acumulan en las estadísticas.
- Si algún jugador no termina, la partida se cierra automáticamente a los 5 minutos de empezar, con las respuestas que haya.

## Funcionalidades

1. Registro de usuario e inicio de sesión, con la opción de recordar la sesión durante 10 días.
2. Cerrar sesión.
3. Ranking global en la página principal con victorias, derrotas, aciertos y porcentaje de efectividad de los mejores jugadores, con medallas para los tres primeros.
4. Perfil con las estadísticas personales: victorias, derrotas y aciertos.
5. Cambiar el nombre de usuario.
6. Avatar de usuario y posibilidad de editarlo con una imagen local (JPG, PNG, GIF o WebP, de hasta 2 MB).
7. Crear preguntas propias, indicando categoría, respuesta correcta y tres respuestas incorrectas. Pasan a formar parte del banco de preguntas, sin permitir preguntas repetidas.
8. Crear salas con nombre y dos equipos.
9. Buscador de salas abiertas que se actualiza automáticamente.
10. Unirse a un equipo de una sala. Solo se puede estar en una sala a la vez.
11. Sala de espera que se actualiza en directo, mostrando los jugadores de cada equipo y marcando al anfitrión.
12. Abandonar la sala. Si lo hace el anfitrión, la sala se cierra y el resto de jugadores recibe un aviso. Una vez empezada la partida ya no se puede abandonar.
13. Solo el anfitrión puede iniciar la partida y solo si ambos equipos tienen jugadores.
14. 10 preguntas aleatorias por partida, las mismas y en el mismo orden para todos los jugadores, con las respuestas mezcladas.
15. Pantalla de juego con colores y formas al estilo Kahoot, barra de progreso y marcado de la respuesta correcta tras responder.
16. Si se recarga la página o falla la conexión, la partida se retoma por la primera pregunta sin responder, sin reiniciar el cronómetro.
17. Pantalla de espera hasta que todos los jugadores terminen.
18. Resultados con clasificación por equipos e individual, compartiendo posición en caso de empate.
19. Las estadísticas de los jugadores se actualizan una sola vez, al cerrarse la partida.
20. Avisos en pantalla mediante notificaciones (toasts) en lugar de ventanas emergentes del navegador.
21. Diseño adaptable a pantallas pequeñas.

Todas las preguntas y respuestas se guardan en la base de datos local y se asignan a la partida al iniciarla, por lo que no se utilizan APIs de terceros. Al jugador nunca se le envía cuál es la respuesta correcta antes de que conteste.

Si importas la base de datos `sql/trivialocal.sql`, la cual contiene datos de ejemplo, el usuario es "isaac@gmail.com" y la contraseña es "123456".

## Seguridad

- Contraseñas guardadas con hash (bcrypt).
- Consultas preparadas con PDO.
- Escape del texto mostrado en pantalla.
- Validación de los datos en el servidor.
- Sesiones con regeneración de identificador al iniciar sesión y cookie de "recordar sesión" solo accesible desde el servidor.
- Solo los jugadores de una partida pueden acceder a su juego y a sus resultados.
- Los errores técnicos de la base de datos no se muestran al usuario.

## Configuración

1. Instalar un entorno de desarrollo local compatible con PHP 8 que incluya Apache y MySQL 8 o superior, como Laragon o XAMPP.
2. Importar `sql/schema.sql` desde cualquier gestor de base de datos, como phpMyAdmin. También puedes importar `sql/trivialocal.sql`, el cual viene con datos de ejemplo incluidos.
3. Asegurarse de tener Composer instalado. Desde la carpeta del entorno local, ejecutar `composer require vlucas/phpdotenv` para instalar la dependencia necesaria.
4. Crear un archivo `trivialocal.env` fuera de la carpeta pública, una carpeta por encima de la raíz del servidor web y al mismo nivel que la carpeta `vendor`, y rellenarlo con los datos de la base de datos (abajo hay una plantilla).
5. Copiar el proyecto en la carpeta pública del entorno local, como `www` en Laragon.
6. Acceder a Trivialocal desde el entorno local.

## Probar con varios jugadores

Para probar una partida completa estando solo, usar a la vez un navegador normal, una ventana de incógnito y otro navegador, con un usuario distinto en cada uno, ya que las ventanas normales del mismo navegador comparten sesión.

## Estructura del proyecto

```
trivialocal/
├── index.php
├── buscadorSala.php
├── juego.php
├── perfil.php
├── resultados.php
├── clases/
├── controladores/
├── includes/
├── vistas/
│   └── parciales/
├── css/
├── js/
├── img/
│   ├── avatars/
|   ├── screenshots/
│   └── favicon/
└── sql/
```

La aplicación separa las responsabilidades en tres capas:

| Capa | Dónde | Qué hace |
|---|---|---|
| Vistas | `vistas/` | Solo HTML. Las páginas de la raíz preparan los datos y cargan su vista. Los parciales (`head`, `cabecera`, `pie` y los modales de acceso) se comparten entre páginas |
| Controladores | `controladores/` | Reciben las peticiones AJAX, validan los datos y responden en JSON. No contienen consultas SQL |
| Clases | `clases/` | Contienen todas las consultas a la base de datos |

| Clase | Responsabilidad |
|---|---|
| `claseUsuario.php` | Registro, inicio de sesión, perfil, avatar y ranking |
| `claseSala.php` | Crear, unirse y abandonar salas, equipos y jugadores |
| `clasePartida.php` | Iniciar la partida, puntuación, cierre y estadísticas |
| `claseJuego.php` | Preguntas de la partida y registro de respuestas |
| `clasePregunta.php` | Crear preguntas con sus respuestas |
| `claseCategoria.php` | Listado de categorías |

La carpeta `includes/` contiene la conexión a la base de datos (una única conexión compartida, necesaria para las transacciones), la gestión de la sesión y las comprobaciones de acceso a las páginas, a la API y a las partidas.

## Tecnologías utilizadas

- PHP 8.3
- MySQL 8
- PDO
- HTML5
- CSS3
- JavaScript
- jQuery
- AJAX
- Bootstrap
- Bootstrap Icons
- Google Fonts (Fredoka)
- Composer
- PHP dotenv

## Plantilla para trivialocal.env

```env
bDatosServer="localhost"
bDatos="trivialocal"
bDatosUser="root"
bDatosPass=""
```

| Variable | Valor | Qué es |
|---|---|---|
| `bDatosServer` | `localhost` | Dónde está MySQL. Es el valor por defecto en Laragon y XAMPP |
| `bDatos` | `trivialocal` | Nombre de la base de datos creada al importar `sql/trivialocal.sql` o `schema.sql` |
| `bDatosUser` | `root` | Usuario por defecto en Laragon y XAMPP |
| `bDatosPass` | vacío | Contraseña por defecto en Laragon y XAMPP. Si has puesto una, escríbela aquí |

> Estos valores son los de un entorno local con Laragon o XAMPP. En un servidor real, usa un usuario propio con contraseña y permisos únicamente sobre la base de datos del proyecto.

## Datos

Autor: Isaac Espinosa Acevedo.  
Correo electrónico: isaacespi96@gmail.com  

Este proyecto es de uso personal y educativo. Todos los derechos reservados.  
