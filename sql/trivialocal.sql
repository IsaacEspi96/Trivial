-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 06, 2026 at 11:07 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trivialocal`
--
CREATE DATABASE IF NOT EXISTS `trivialocal` DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish_ci;
USE `trivialocal`;

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` int NOT NULL,
  `nombreCategoria` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`idCategoria`, `nombreCategoria`) VALUES
(4, 'Historia'),
(5, 'Geografía'),
(6, 'Ciencia'),
(7, 'Arte'),
(8, 'Literatura'),
(9, 'Deportes'),
(10, 'Astronomía'),
(11, 'Naturaleza'),
(12, 'Cine'),
(13, 'Música'),
(14, 'Tecnología'),
(15, 'Cultura'),
(16, 'Gastronomía');

-- --------------------------------------------------------

--
-- Table structure for table `equipo`
--

CREATE TABLE `equipo` (
  `idEquipo` int NOT NULL,
  `nombreEquipo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `equipo`
--

INSERT INTO `equipo` (`idEquipo`, `nombreEquipo`) VALUES
(1, 'Los Trivialistas'),
(2, 'Los Cerebritos'),
(3, 'Los Sabios'),
(4, 'Los Exploradores');

-- --------------------------------------------------------

--
-- Table structure for table `equipoxpartida`
--

CREATE TABLE `equipoxpartida` (
  `idEquipoxPartida` int NOT NULL,
  `idPartida` int DEFAULT NULL,
  `idEquipo` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `equipoxpartida`
--

INSERT INTO `equipoxpartida` (`idEquipoxPartida`, `idPartida`, `idEquipo`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 2),
(4, 2, 3),
(5, 3, 3),
(6, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `equipoxusuario`
--

CREATE TABLE `equipoxusuario` (
  `idEquipoxUsuario` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idEquipo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `equipoxusuario`
--

INSERT INTO `equipoxusuario` (`idEquipoxUsuario`, `idUsuario`, `idEquipo`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 2),
(5, 5, 2),
(6, 6, 2),
(7, 7, 3),
(8, 8, 3),
(9, 9, 4),
(10, 10, 4);

-- --------------------------------------------------------

--
-- Table structure for table `partida`
--

CREATE TABLE `partida` (
  `idPartida` int NOT NULL,
  `nombrePartida` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `idUsuario` int NOT NULL,
  `fechaCreacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fechaInicio` datetime DEFAULT NULL,
  `fechaFin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `partida`
--

INSERT INTO `partida` (`idPartida`, `nombrePartida`, `idUsuario`, `fechaCreacion`, `fechaInicio`, `fechaFin`) VALUES
(1, 'Partida de prueba 1', 1, '2026-10-01 09:03:18', NULL, NULL),
(2, 'Partida de prueba 2', 4, '2026-10-01 09:03:18', NULL, NULL),
(3, 'Partida de prueba 3', 9, '2026-10-01 09:03:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `partidaxpregunta`
--

CREATE TABLE `partidaxpregunta` (
  `idPartidaxPregunta` int NOT NULL,
  `idPartida` int NOT NULL,
  `idPregunta` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `partidaxpregunta`
--

INSERT INTO `partidaxpregunta` (`idPartidaxPregunta`, `idPartida`, `idPregunta`) VALUES
(1, 1, 2140),
(2, 1, 2141),
(3, 1, 2142),
(4, 1, 2143),
(5, 1, 2144),
(6, 1, 2145),
(7, 1, 2146),
(8, 1, 2147),
(9, 1, 2148),
(10, 1, 2149),
(11, 2, 2150),
(12, 2, 2152),
(13, 2, 2153),
(14, 2, 2154),
(15, 2, 2155),
(16, 2, 2156),
(17, 2, 2157),
(18, 2, 2158),
(19, 2, 2159),
(20, 2, 2160);

-- --------------------------------------------------------

--
-- Table structure for table `pregunta`
--

CREATE TABLE `pregunta` (
  `idPregunta` int NOT NULL,
  `idCategoria` int NOT NULL,
  `nombrePregunta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `pregunta`
--

INSERT INTO `pregunta` (`idPregunta`, `idCategoria`, `nombrePregunta`) VALUES
(2140, 4, '¿En qué año llegó Cristóbal Colón a América?'),
(2141, 5, '¿Cuál es la capital de España?'),
(2142, 6, '¿Qué planeta es conocido como el planeta rojo?'),
(2143, 7, '¿Quién pintó la Mona Lisa?'),
(2144, 5, '¿Cuál es el océano más grande del planeta?'),
(2145, 6, '¿Cuál es el símbolo químico del oro?'),
(2146, 8, '¿Quién escribió Don Quijote de la Mancha?'),
(2147, 9, '¿Cuántos jugadores tiene un equipo de fútbol en el campo?'),
(2148, 10, '¿Cuál es la estrella más cercana a la Tierra?'),
(2149, 11, '¿Cuál es el animal terrestre más grande?'),
(2150, 4, '¿Quién fue el primer emperador romano?'),
(2152, 6, '¿Qué gas es imprescindible para la respiración humana?'),
(2153, 12, '¿Qué actor interpretó a Indiana Jones?'),
(2154, 13, '¿Qué instrumento musical tiene teclas blancas y negras?'),
(2155, 5, '¿Cuál es la montaña más alta del mundo?'),
(2156, 4, '¿Qué civilización construyó las pirámides de Egipto?'),
(2157, 6, '¿Cuál es la fórmula química del agua?'),
(2158, 8, '¿Quién escribió Cien años de soledad?'),
(2159, 9, '¿Cada cuántos años se celebran los Juegos Olímpicos?'),
(2160, 14, '¿Qué significan las siglas CPU?'),
(2161, 10, '¿Cuántos planetas tiene actualmente el sistema solar?'),
(2162, 11, '¿Cuál es el animal más grande del planeta?'),
(2163, 7, '¿Qué movimiento artístico fue desarrollado por Picasso y Braque?'),
(2164, 15, '¿Cuántos días tiene un año bisiesto?'),
(2165, 5, '¿Cuál es el país más grande del mundo por superficie?'),
(2166, 4, '¿Quién fue conocido como el Libertador de gran parte de Sudamérica?'),
(2167, 6, '¿Cuál es la unidad básica de la vida?'),
(2168, 13, '¿Quién compuso la Novena Sinfonía?'),
(2169, 9, '¿En qué deporte se utiliza una raqueta y una pelota amarilla?'),
(2170, 4, '¿Qué muro cayó en 1989 simbolizando el fin de la Guerra Fría?'),
(2171, 5, '¿Cuál es la capital de Japón?'),
(2172, 6, '¿Qué órgano humano se encarga principalmente de bombear la sangre?'),
(2173, 8, '¿Quién escribió Romeo y Julieta?'),
(2174, 12, '¿Qué película incluye al personaje Darth Vader?'),
(2175, 5, '¿Cuál es la capital de Italia?'),
(2176, 6, '¿Qué fuerza mantiene a los planetas orbitando alrededor del Sol?'),
(2177, 4, '¿Qué imperio construyó Machu Picchu?'),
(2178, 11, '¿Cuál es el felino más grande del mundo?'),
(2179, 14, '¿Qué dispositivo se utiliza para mover el cursor en un ordenador?'),
(2180, 10, '¿Cuál es el planeta más grande del sistema solar?'),
(2181, 13, '¿Qué cantante es conocido como el Rey del Pop?'),
(2182, 9, '¿En qué deporte destacó Michael Jordan?'),
(2183, 8, '¿Quién escribió La Odisea?'),
(2184, 7, '¿Quién pintó La noche estrellada?'),
(2185, 5, '¿En qué continente se encuentra Egipto?'),
(2186, 6, '¿Qué científico formuló la teoría de la relatividad?'),
(2187, 4, '¿Dónde nació la democracia antigua?'),
(2188, 16, '¿Cuál es el ingrediente principal del guacamole?'),
(2189, 15, '¿Cuántos continentes se reconocen habitualmente?'),
(2190, 4, '¿En qué país se encuentra la ciudad antigua de Petra?'),
(2191, 5, '¿Cuál es la capital de Portugal?'),
(2192, 6, '¿Qué parte de la planta realiza principalmente la fotosíntesis?'),
(2193, 12, '¿Quién dirigió la película Titanic?'),
(2194, 13, '¿Qué grupo británico lanzó la canción Bohemian Rhapsody?'),
(2195, 9, '¿En qué deporte se disputa el torneo de Wimbledon?'),
(2196, 14, '¿Qué lenguaje se utiliza principalmente para estructurar páginas web?'),
(2197, 10, '¿Cómo se llama nuestra galaxia?'),
(2198, 11, '¿Cuál es el animal terrestre más rápido?'),
(2199, 16, '¿De qué país es originaria la pizza moderna?'),
(2200, 4, '¿Quién fue el primer presidente de Estados Unidos?'),
(2201, 5, '¿Cuál es el desierto cálido más grande del mundo?'),
(2202, 6, '¿Qué científico propuso las leyes del movimiento y la gravitación universal?'),
(2203, 8, '¿Quién escribió El principito?'),
(2204, 7, '¿Qué artista pintó los frescos de la Capilla Sixtina?'),
(2205, 5, '¿Cuál es la capital de Alemania?'),
(2206, 6, '¿Qué vitamina produce principalmente el cuerpo con la exposición al sol?'),
(2207, 4, '¿Qué civilización desarrolló un calendario muy avanzado en Mesoamérica?'),
(2208, 12, '¿Qué personaje vive en una piña bajo el mar?'),
(2209, 13, '¿Qué instrumento toca normalmente un baterista?'),
(2210, 9, '¿En qué país nació el fútbol moderno?'),
(2211, 14, '¿Qué empresa creó el sistema operativo Windows?'),
(2212, 10, '¿Qué planeta es famoso por sus anillos?'),
(2213, 11, '¿Qué animal es conocido como el rey de la selva?'),
(2214, 16, '¿Cuál es el ingrediente principal del sushi tradicional?'),
(2215, 4, '¿Quién fue Napoleón Bonaparte?'),
(2216, 5, '¿Cuál es la capital de Argentina?'),
(2217, 6, '¿Qué elemento químico tiene el símbolo Fe?'),
(2218, 8, '¿Quién escribió La metamorfosis?'),
(2219, 7, '¿Qué artista francés es famoso por sus ilustraciones de Don Quijote?'),
(2220, 5, '¿Cuál es la capital de Canadá?'),
(2221, 6, '¿Qué órgano del cuerpo humano permite respirar?'),
(2222, 4, '¿Qué famoso faraón fue enterrado en una tumba encontrada casi intacta en 1922?'),
(2223, 12, '¿Cómo se llama el ogro protagonista de una famosa saga de películas de animación?'),
(2224, 13, '¿Qué compositor creó la ópera La flauta mágica?'),
(2225, 9, '¿Cuántos puntos vale un triple en baloncesto?'),
(2226, 14, '¿Qué significa la sigla WWW?'),
(2227, 10, '¿Cuál es el planeta más cercano al Sol?'),
(2228, 11, '¿Qué animal produce lana?'),
(2229, 16, '¿Cuál es el ingrediente principal del hummus?'),
(2232, 6, '¿Qué científico desarrolló la teoría de la evolución por selección natural?'),
(2233, 8, '¿Quién escribió Los viajes de Gulliver?'),
(2234, 7, '¿Qué pintor español creó el cuadro Guernica?'),
(2235, 5, '¿Cuál es la isla más grande del mundo?'),
(2236, 6, '¿Cuántos huesos tiene aproximadamente un adulto?'),
(2240, 5, '¿Cuál es la capital de Brasil?'),
(2241, 6, '¿Qué parte del átomo tiene carga negativa?'),
(2242, 4, '¿En qué país surgió la Revolución Industrial?'),
(2243, 12, '¿Cómo se llama el ratón protagonista de Disney?'),
(2244, 13, '¿Qué cantante española es conocida por la canción Despechá?'),
(2245, 9, '¿Cuántos jugadores forman un equipo de baloncesto en pista?'),
(2246, 14, '¿Qué empresa desarrolló el buscador Google?'),
(2247, 10, '¿Cómo se llama el satélite natural de la Tierra?'),
(2248, 11, '¿Qué animal es conocido por cambiar de color?'),
(2249, 16, '¿Qué bebida se obtiene principalmente de la fermentación de la uva?'),
(2250, 4, '¿Qué reina egipcia tuvo relación con Julio César y Marco Antonio?'),
(2251, 5, '¿Cuál es la capital de Grecia?'),
(2252, 6, '¿Qué científico descubrió la radiactividad junto con Pierre Curie?'),
(2253, 8, '¿Quién escribió La Divina Comedia?'),
(2254, 7, '¿Qué artista español pintó La persistencia de la memoria?'),
(2255, 5, '¿Cuál es el río que atraviesa Egipto?'),
(2258, 14, '¿Qué significa la sigla USB?'),
(2259, 9, '¿En qué deporte se utiliza una portería y un balón con las manos?'),
(2260, 5, '¿Cuál es la capital de Australia?'),
(2261, 6, '¿Qué sangre circula por las arterias desde el corazón hacia el cuerpo?'),
(2262, 4, '¿Qué pueblo construyó el Coliseo de Roma?'),
(2265, 9, '¿En qué deporte se utiliza un bate y una pelota?'),
(2266, 14, '¿Qué empresa creó el iPhone?'),
(2267, 10, '¿Qué fenómeno ocurre cuando la Luna se interpone entre la Tierra y el Sol?'),
(2269, 16, '¿Cuál es el ingrediente principal de las tortillas mexicanas tradicionales?'),
(2272, 6, '¿Qué científico descubrió la penicilina?'),
(2274, 7, '¿Qué material utiliza principalmente un escultor que trabaja con mármol?'),
(2275, 5, '¿Cuál es el río más caudaloso del mundo?'),
(2276, 6, '¿Qué sentido permite percibir los sonidos?'),
(2277, 4, '¿Qué civilización construyó las ciudades de Tikal y Palenque?'),
(2278, 12, '¿Qué director creó la trilogía de El Señor de los Anillos en cine?'),
(2279, 13, '¿Qué instrumento pertenece a la familia de viento?'),
(2280, 9, '¿Qué país ganó el Mundial de fútbol de 2022?'),
(2281, 14, '¿Qué dispositivo permite realizar llamadas y conectarse a internet?'),
(2282, 10, '¿Qué nombre recibe el conjunto formado por una estrella y los cuerpos que orbitan a su alrededor?'),
(2283, 11, '¿Cuál es el árbol que produce bellotas?'),
(2284, 16, '¿Cuál es el ingrediente principal del gazpacho tradicional?'),
(2285, 4, '¿Qué antigua ciudad fue sepultada por el volcán Vesubio?'),
(2287, 6, '¿Qué parte del cerebro coordina principalmente el equilibrio?'),
(2288, 8, '¿Qué personaje literario vive en una casa de Baker Street?'),
(2289, 7, '¿Qué arquitecto diseñó la Sagrada Familia de Barcelona?'),
(2290, 5, '¿Cuál es el país más poblado del mundo actualmente?'),
(2291, 6, '¿Qué gas absorben las plantas durante la fotosíntesis?'),
(2292, 4, '¿Quién fue conocido como el Gran Alejandro?'),
(2293, 12, '¿Qué superhéroe tiene como identidad a Bruce Wayne?'),
(2296, 14, '¿Qué empresa creó el sistema operativo Android?'),
(2298, 11, '¿Qué mamífero es capaz de volar?'),
(2300, 4, '¿Qué tratado puso fin oficialmente a la Primera Guerra Mundial?'),
(2301, 5, '¿Cuál es la capital de Turquía?'),
(2302, 6, '¿Qué parte de la célula contiene el material genético?'),
(2303, 8, '¿Quién escribió Frankenstein?'),
(2304, 12, '¿Qué personaje dice la frase \'Hasta la vista, baby\'?'),
(2305, 13, '¿Qué compositor creó Las cuatro estaciones?'),
(2306, 9, '¿En qué deporte se utiliza un volante o pluma?'),
(2307, 14, '¿Qué significa la sigla IA?'),
(2308, 10, '¿Cómo se llama la explosión final de una estrella masiva?'),
(2309, 11, '¿Qué animal es famoso por construir presas?'),
(2310, 16, '¿Qué país es famoso por el plato llamado paella?'),
(2322, 14, '¿Qué aparato se usa para imprimir documentos?'),
(2323, 10, '¿Qué es un cometa?'),
(2334, 12, '¿Qué película de animación tiene personajes llamados Woody y Buzz Lightyear?'),
(2336, 9, '¿En qué deporte destacó Rafael Nadal?'),
(2339, 11, '¿Qué ave no puede volar y vive en la Antártida?'),
(2341, 4, '¿Quién fue el primer ser humano en pisar la Luna?'),
(2342, 5, '¿Cuál es la capital de Rusia?'),
(2343, 6, '¿Qué científico descubrió en 1610 las cuatro mayores lunas de Júpiter?'),
(2351, 9, '¿Qué país ganó el Mundial de fútbol de 2010?'),
(2352, 14, '¿Qué aparato convierte documentos físicos en archivos digitales?'),
(2353, 10, '¿Cómo se llama la galaxia vecina más cercana a la Vía Láctea?'),
(2354, 11, '¿Qué insecto produce miel?'),
(2355, 16, '¿De qué parte de la flor se obtiene el azafrán?'),
(2356, 4, '¿Qué imperio tuvo su capital en Constantinopla?'),
(2357, 5, '¿Cuál es la capital de Egipto?'),
(2358, 6, '¿Qué unidad se utiliza para medir la fuerza?'),
(2360, 7, '¿Qué color se obtiene al mezclar azul y amarillo?'),
(2361, 5, '¿Cuál es la capital de Noruega?'),
(2364, 12, '¿Qué actor interpretó a Iron Man en el Universo Marvel?'),
(2365, 13, '¿Qué banda lanzó el álbum The Dark Side of the Moon?'),
(2368, 10, '¿Qué planeta tiene la Gran Mancha Roja?'),
(2369, 11, '¿Cuál es el animal terrestre más alto?'),
(2370, 16, '¿Qué bebida se prepara con granos tostados y molidos?'),
(2372, 5, '¿Cuál es la capital de Irlanda?'),
(2374, 8, '¿Quién escribió La isla del tesoro?'),
(2375, 7, '¿Qué artista pintó Las meninas?'),
(2376, 5, '¿Qué país tiene forma alargada en la costa oeste de Sudamérica?'),
(2377, 6, '¿Qué vitamina se asocia con los cítricos como la naranja?'),
(2378, 4, '¿Qué acontecimiento comenzó en 1939?'),
(2381, 9, '¿Qué piloto español ganó varios campeonatos de Fórmula 1?'),
(2382, 14, '¿Qué empresa creó la consola PlayStation?'),
(2388, 6, '¿Qué instrumento permite ver objetos muy pequeños?'),
(2389, 8, '¿Quién escribió 20.000 leguas de viaje submarino?'),
(2394, 13, '¿Cuántas notas musicales básicas hay en la escala occidental?'),
(2400, 4, '¿Qué revolución comenzó en Francia en 1789?'),
(2412, 10, '¿Qué nombre recibe una agrupación de estrellas que forma una figura aparente?'),
(2418, 8, '¿Quién escribió 1984?'),
(2419, 7, '¿En qué museo se encuentra la Mona Lisa?'),
(2422, 9, '¿Cuánto dura un partido de fútbol profesional normalmente?'),
(2425, 11, '¿Qué animal tiene rayas negras y blancas?'),
(2427, 4, '¿Quién fue el líder sudafricano que luchó contra el apartheid?'),
(2437, 9, '¿En qué deporte se disputa el Tour de Francia?'),
(2449, 9, '¿Qué país inventó el judo?'),
(2450, 14, '¿Qué dispositivo almacena archivos digitales?'),
(2451, 10, '¿Qué planeta está más alejado del Sol?'),
(2452, 11, '¿Qué árbol produce piñas?'),
(2453, 16, '¿Qué fruta amarilla es rica en potasio?'),
(2470, 7, '¿Qué famoso museo está situado en Madrid y alberga obras de Velázquez y Goya?'),
(2471, 12, '¿Qué película de ciencia ficción presenta al personaje Neo?'),
(2472, 13, '¿Qué banda británica estaba formada por John Lennon, Paul McCartney, George Harrison y Ringo Starr?'),
(2476, 11, '¿Qué animal doméstico suele llamarse el mejor amigo del hombre?'),
(2477, 16, '¿Qué bebida se obtiene de las hojas del té?'),
(2478, 4, '¿Qué líder impulsó la independencia de la India mediante la resistencia no violenta?'),
(2491, 11, '¿Qué mamífero pone huevos?'),
(2492, 16, '¿Qué pasta italiana tiene forma de tubos?'),
(2496, 8, '¿Qué personaje literario es un vampiro creado por Bram Stoker?'),
(2497, 7, '¿Qué estilo arquitectónico tiene arcos apuntados y grandes vidrieras?'),
(2498, 12, '¿Qué actor interpretó a Jack Sparrow?'),
(2501, 14, '¿Qué significa la palabra \'internet\' en relación con redes?'),
(2502, 10, '¿Qué objeto espacial es un fragmento rocoso que orbita alrededor del Sol?'),
(2505, 4, '¿Quién fue conocido por la frase \'Tengo un sueño\'?'),
(2510, 6, '¿Qué científico formuló la teoría heliocéntrica que situaba al Sol en el centro?'),
(2513, 6, '¿Qué estado del agua tiene forma sólida?'),
(2514, 8, '¿Qué detective fue creado por Agatha Christie?'),
(2515, 7, '¿Qué técnica artística utiliza pequeñas piezas de vidrio o piedra para crear imágenes?'),
(2516, 12, '¿Qué película animada tiene como protagonista a una princesa llamada Elsa?'),
(2519, 14, '¿Qué sistema operativo utilizan muchos teléfonos móviles?'),
(2520, 10, '¿Cómo se llama el primer hombre que viajó al espacio?'),
(2522, 16, '¿Qué ingrediente da picor a muchos platos mexicanos?'),
(2523, 4, '¿Qué documento inglés de 1215 limitó el poder del rey?'),
(2525, 6, '¿Qué científico estudió la electricidad y los rayos con una cometa?'),
(2531, 14, '¿Qué unidad se utiliza normalmente para medir almacenamiento digital?'),
(2534, 16, '¿Qué dulce español se consume tradicionalmente en Navidad?');

-- --------------------------------------------------------

--
-- Table structure for table `respuesta`
--

CREATE TABLE `respuesta` (
  `idRespuesta` int NOT NULL,
  `idPregunta` int NOT NULL,
  `nombreRespuesta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `correcta` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `respuesta`
--

INSERT INTO `respuesta` (`idRespuesta`, `idPregunta`, `nombreRespuesta`, `correcta`) VALUES
(3355, 2140, '1492', 1),
(3356, 2140, '1512', 0),
(3357, 2140, '1453', 0),
(3358, 2140, '1600', 0),
(3363, 2142, 'Marte', 1),
(3364, 2142, 'Venus', 0),
(3365, 2142, 'Júpiter', 0),
(3366, 2142, 'Mercurio', 0),
(3367, 2143, 'Leonardo da Vinci', 1),
(3368, 2143, 'Pablo Picasso', 0),
(3369, 2143, 'Salvador Dalí', 0),
(3370, 2143, 'Vincent van Gogh', 0),
(3371, 2144, 'Pacífico', 1),
(3372, 2144, 'Atlántico', 0),
(3373, 2144, 'Índico', 0),
(3374, 2144, 'Ártico', 0),
(3375, 2145, 'Au', 1),
(3376, 2145, 'Ag', 0),
(3377, 2145, 'Fe', 0),
(3378, 2145, 'O', 0),
(3379, 2146, 'Miguel de Cervantes', 1),
(3380, 2146, 'Gabriel García Márquez', 0),
(3381, 2146, 'Federico García Lorca', 0),
(3382, 2146, 'Lope de Vega', 0),
(3383, 2147, '11', 1),
(3384, 2147, '9', 0),
(3385, 2147, '7', 0),
(3386, 2147, '15', 0),
(3387, 2148, 'El Sol', 1),
(3388, 2148, 'Sirio', 0),
(3389, 2148, 'Betelgeuse', 0),
(3390, 2148, 'Vega', 0),
(3391, 2149, 'Elefante africano', 1),
(3392, 2149, 'Jirafa', 0),
(3393, 2149, 'Rinoceronte', 0),
(3394, 2149, 'Hipopótamo', 0),
(3395, 2150, 'Augusto', 1),
(3396, 2150, 'Julio César', 0),
(3397, 2150, 'Nerón', 0),
(3398, 2150, 'Trajano', 0),
(3399, 2141, 'Madrid', 1),
(3400, 2141, 'Barcelona', 0),
(3401, 2141, 'Sevilla', 0),
(3402, 2141, 'Valencia', 0),
(3403, 2152, 'Oxígeno', 1),
(3404, 2152, 'Helio', 0),
(3405, 2152, 'Hidrógeno', 0),
(3406, 2152, 'Nitrógeno', 0),
(3407, 2153, 'Harrison Ford', 1),
(3408, 2153, 'Tom Cruise', 0),
(3409, 2153, 'Sylvester Stallone', 0),
(3410, 2153, 'Mel Gibson', 0),
(3411, 2154, 'Piano', 1),
(3412, 2154, 'Violín', 0),
(3413, 2154, 'Flauta', 0),
(3414, 2154, 'Guitarra', 0),
(3415, 2155, 'Everest', 1),
(3416, 2155, 'K2', 0),
(3417, 2155, 'Kilimanjaro', 0),
(3418, 2155, 'Mont Blanc', 0),
(3419, 2156, 'Egipcia', 1),
(3420, 2156, 'Romana', 0),
(3421, 2156, 'Griega', 0),
(3422, 2156, 'Persa', 0),
(3423, 2157, 'H2O', 1),
(3424, 2157, 'CO2', 0),
(3425, 2157, 'O2', 0),
(3426, 2157, 'NaCl', 0),
(3427, 2158, 'Gabriel García Márquez', 1),
(3428, 2158, 'Mario Vargas Llosa', 0),
(3429, 2158, 'Pablo Neruda', 0),
(3430, 2158, 'Julio Cortázar', 0),
(3431, 2159, '4 años', 1),
(3432, 2159, '2 años', 0),
(3433, 2159, '5 años', 0),
(3434, 2159, '10 años', 0),
(3435, 2160, 'Unidad Central de Procesamiento', 1),
(3436, 2160, 'Control Principal Universal', 0),
(3437, 2160, 'Unidad de Programa Central', 0),
(3438, 2160, 'Procesador de Comunicación Única', 0),
(3439, 2161, '8', 1),
(3440, 2161, '9', 0),
(3441, 2161, '7', 0),
(3442, 2161, '10', 0),
(3443, 2162, 'Ballena azul', 1),
(3444, 2162, 'Elefante africano', 0),
(3445, 2162, 'Tiburón blanco', 0),
(3446, 2162, 'Jirafa', 0),
(3447, 2163, 'Cubismo', 1),
(3448, 2163, 'Impresionismo', 0),
(3449, 2163, 'Surrealismo', 0),
(3450, 2163, 'Barroco', 0),
(3451, 2164, '366', 1),
(3452, 2164, '365', 0),
(3453, 2164, '364', 0),
(3454, 2164, '360', 0),
(3455, 2165, 'Rusia', 1),
(3456, 2165, 'Canadá', 0),
(3457, 2165, 'China', 0),
(3458, 2165, 'Estados Unidos', 0),
(3459, 2166, 'Simón Bolívar', 1),
(3460, 2166, 'José de San Martín', 0),
(3461, 2166, 'Francisco Pizarro', 0),
(3462, 2166, 'Hernán Cortés', 0),
(3463, 2167, 'Célula', 1),
(3464, 2167, 'Átomo', 0),
(3465, 2167, 'Molécula', 0),
(3466, 2167, 'Tejido', 0),
(3467, 2168, 'Ludwig van Beethoven', 1),
(3468, 2168, 'Mozart', 0),
(3469, 2168, 'Bach', 0),
(3470, 2168, 'Chopin', 0),
(3471, 2169, 'Tenis', 1),
(3472, 2169, 'Fútbol', 0),
(3473, 2169, 'Baloncesto', 0),
(3474, 2169, 'Natación', 0),
(3475, 2170, 'Muro de Berlín', 1),
(3476, 2170, 'Muro de Roma', 0),
(3477, 2170, 'Muro de Londres', 0),
(3478, 2170, 'Muro de París', 0),
(3479, 2171, 'Tokio', 1),
(3480, 2171, 'Kioto', 0),
(3481, 2171, 'Osaka', 0),
(3482, 2171, 'Hiroshima', 0),
(3483, 2172, 'Corazón', 1),
(3484, 2172, 'Pulmón', 0),
(3485, 2172, 'Hígado', 0),
(3486, 2172, 'Riñón', 0),
(3487, 2173, 'William Shakespeare', 1),
(3488, 2173, 'Cervantes', 0),
(3489, 2173, 'Dante', 0),
(3490, 2173, 'Homero', 0),
(3491, 2174, 'Star Wars', 1),
(3492, 2174, 'Matrix', 0),
(3493, 2174, 'Avatar', 0),
(3494, 2174, 'Titanic', 0),
(3495, 2175, 'Roma', 1),
(3496, 2175, 'Milán', 0),
(3497, 2175, 'Venecia', 0),
(3498, 2175, 'Florencia', 0),
(3499, 2176, 'Gravedad', 1),
(3500, 2176, 'Electricidad', 0),
(3501, 2176, 'Magnetismo', 0),
(3502, 2176, 'Fricción', 0),
(3503, 2177, 'Imperio inca', 1),
(3504, 2177, 'Imperio romano', 0),
(3505, 2177, 'Imperio maya', 0),
(3506, 2177, 'Imperio azteca', 0),
(3507, 2178, 'Tigre', 1),
(3508, 2178, 'León', 0),
(3509, 2178, 'Leopardo', 0),
(3510, 2178, 'Guepardo', 0),
(3511, 2179, 'Ratón', 1),
(3512, 2179, 'Teclado', 0),
(3513, 2179, 'Monitor', 0),
(3514, 2179, 'Impresora', 0),
(3515, 2180, 'Júpiter', 1),
(3516, 2180, 'Saturno', 0),
(3517, 2180, 'Neptuno', 0),
(3518, 2180, 'Tierra', 0),
(3519, 2181, 'Michael Jackson', 1),
(3520, 2181, 'Elvis Presley', 0),
(3521, 2181, 'Freddie Mercury', 0),
(3522, 2181, 'Prince', 0),
(3523, 2182, 'Baloncesto', 1),
(3524, 2182, 'Tenis', 0),
(3525, 2182, 'Golf', 0),
(3526, 2182, 'Fútbol', 0),
(3527, 2183, 'Homero', 1),
(3528, 2183, 'Platón', 0),
(3529, 2183, 'Sófocles', 0),
(3530, 2183, 'Aristóteles', 0),
(3531, 2184, 'Vincent van Gogh', 1),
(3532, 2184, 'Claude Monet', 0),
(3533, 2184, 'Pablo Picasso', 0),
(3534, 2184, 'Goya', 0),
(3535, 2185, 'África', 1),
(3536, 2185, 'Asia', 0),
(3537, 2185, 'Europa', 0),
(3538, 2185, 'Oceanía', 0),
(3539, 2186, 'Albert Einstein', 1),
(3540, 2186, 'Isaac Newton', 0),
(3541, 2186, 'Galileo Galilei', 0),
(3542, 2186, 'Nikola Tesla', 0),
(3543, 2187, 'Atenas', 1),
(3544, 2187, 'Roma', 0),
(3545, 2187, 'París', 0),
(3546, 2187, 'Londres', 0),
(3547, 2188, 'Aguacate', 1),
(3548, 2188, 'Tomate', 0),
(3549, 2188, 'Arroz', 0),
(3550, 2188, 'Patata', 0),
(3551, 2189, '7', 1),
(3552, 2189, '5', 0),
(3553, 2189, '6', 0),
(3554, 2189, '8', 0),
(3555, 2190, 'Jordania', 1),
(3556, 2190, 'Egipto', 0),
(3557, 2190, 'Grecia', 0),
(3558, 2190, 'Turquía', 0),
(3559, 2191, 'Lisboa', 1),
(3560, 2191, 'Oporto', 0),
(3561, 2191, 'Braga', 0),
(3562, 2191, 'Coímbra', 0),
(3563, 2192, 'Hojas', 1),
(3564, 2192, 'Raíces', 0),
(3565, 2192, 'Flores', 0),
(3566, 2192, 'Semillas', 0),
(3567, 2193, 'James Cameron', 1),
(3568, 2193, 'Steven Spielberg', 0),
(3569, 2193, 'Christopher Nolan', 0),
(3570, 2193, 'George Lucas', 0),
(3571, 2194, 'Queen', 1),
(3572, 2194, 'The Beatles', 0),
(3573, 2194, 'Pink Floyd', 0),
(3574, 2194, 'The Rolling Stones', 0),
(3575, 2195, 'Tenis', 1),
(3576, 2195, 'Golf', 0),
(3577, 2195, 'Críquet', 0),
(3578, 2195, 'Rugby', 0),
(3579, 2196, 'HTML', 1),
(3580, 2196, 'Python', 0),
(3581, 2196, 'Java', 0),
(3582, 2196, 'SQL', 0),
(3583, 2197, 'Vía Láctea', 1),
(3584, 2197, 'Andrómeda', 0),
(3585, 2197, 'Orión', 0),
(3586, 2197, 'Galaxia Solar', 0),
(3587, 2198, 'Guepardo', 1),
(3588, 2198, 'León', 0),
(3589, 2198, 'Caballo', 0),
(3590, 2198, 'Avestruz', 0),
(3591, 2199, 'Italia', 1),
(3592, 2199, 'España', 0),
(3593, 2199, 'Francia', 0),
(3594, 2199, 'Grecia', 0),
(3595, 2200, 'George Washington', 1),
(3596, 2200, 'Abraham Lincoln', 0),
(3597, 2200, 'Thomas Jefferson', 0),
(3598, 2200, 'John Adams', 0),
(3599, 2201, 'Sahara', 1),
(3600, 2201, 'Gobi', 0),
(3601, 2201, 'Kalahari', 0),
(3602, 2201, 'Atacama', 0),
(3603, 2202, 'Isaac Newton', 1),
(3604, 2202, 'Einstein', 0),
(3605, 2202, 'Darwin', 0),
(3606, 2202, 'Copérnico', 0),
(3607, 2203, 'Antoine de Saint-Exupéry', 1),
(3608, 2203, 'Julio Verne', 0),
(3609, 2203, 'Victor Hugo', 0),
(3610, 2203, 'Alexandre Dumas', 0),
(3611, 2204, 'Miguel Ángel', 1),
(3612, 2204, 'Leonardo da Vinci', 0),
(3613, 2204, 'Rafael', 0),
(3614, 2204, 'Botticelli', 0),
(3615, 2205, 'Berlín', 1),
(3616, 2205, 'Múnich', 0),
(3617, 2205, 'Hamburgo', 0),
(3618, 2205, 'Frankfurt', 0),
(3619, 2206, 'Vitamina D', 1),
(3620, 2206, 'Vitamina C', 0),
(3621, 2206, 'Vitamina A', 0),
(3622, 2206, 'Vitamina B12', 0),
(3623, 2207, 'Maya', 1),
(3624, 2207, 'Romana', 0),
(3625, 2207, 'Egipcia', 0),
(3626, 2207, 'Vikinga', 0),
(3627, 2208, 'Bob Esponja', 1),
(3628, 2208, 'Shrek', 0),
(3629, 2208, 'Mickey Mouse', 0),
(3630, 2208, 'Pikachu', 0),
(3631, 2209, 'Batería', 1),
(3632, 2209, 'Piano', 0),
(3633, 2209, 'Violín', 0),
(3634, 2209, 'Saxofón', 0),
(3635, 2210, 'Inglaterra', 1),
(3636, 2210, 'Brasil', 0),
(3637, 2210, 'España', 0),
(3638, 2210, 'Argentina', 0),
(3639, 2211, 'Microsoft', 1),
(3640, 2211, 'Apple', 0),
(3641, 2211, 'Google', 0),
(3642, 2211, 'IBM', 0),
(3643, 2212, 'Saturno', 1),
(3644, 2212, 'Marte', 0),
(3645, 2212, 'Venus', 0),
(3646, 2212, 'Mercurio', 0),
(3647, 2213, 'León', 1),
(3648, 2213, 'Tigre', 0),
(3649, 2213, 'Oso', 0),
(3650, 2213, 'Lobo', 0),
(3651, 2214, 'Arroz', 1),
(3652, 2214, 'Pan', 0),
(3653, 2214, 'Pasta', 0),
(3654, 2214, 'Patata', 0),
(3655, 2215, 'Emperador francés', 1),
(3656, 2215, 'Rey español', 0),
(3657, 2215, 'Filósofo griego', 0),
(3658, 2215, 'Explorador portugués', 0),
(3659, 2216, 'Buenos Aires', 1),
(3660, 2216, 'Córdoba', 0),
(3661, 2216, 'Rosario', 0),
(3662, 2216, 'Mendoza', 0),
(3663, 2217, 'Hierro', 1),
(3664, 2217, 'Flúor', 0),
(3665, 2217, 'Fósforo', 0),
(3666, 2217, 'Francio', 0),
(3667, 2218, 'Franz Kafka', 1),
(3668, 2218, 'Goethe', 0),
(3669, 2218, 'Tolstói', 0),
(3670, 2218, 'Dostoyevski', 0),
(3671, 2219, 'Gustavo Doré', 1),
(3672, 2219, 'Claude Monet', 0),
(3673, 2219, 'Edgar Degas', 0),
(3674, 2219, 'Henri Matisse', 0),
(3675, 2220, 'Ottawa', 1),
(3676, 2220, 'Toronto', 0),
(3677, 2220, 'Vancouver', 0),
(3678, 2220, 'Montreal', 0),
(3679, 2221, 'Pulmones', 1),
(3680, 2221, 'Corazón', 0),
(3681, 2221, 'Estómago', 0),
(3682, 2221, 'Cerebro', 0),
(3683, 2222, 'Tutankamón', 1),
(3684, 2222, 'Ramsés II', 0),
(3685, 2222, 'Cleopatra', 0),
(3686, 2222, 'Akenatón', 0),
(3687, 2223, 'Shrek', 1),
(3688, 2223, 'Hulk', 0),
(3689, 2223, 'Fiona', 0),
(3690, 2223, 'Gru', 0),
(3691, 2224, 'Wolfgang Amadeus Mozart', 1),
(3692, 2224, 'Beethoven', 0),
(3693, 2224, 'Vivaldi', 0),
(3694, 2224, 'Bach', 0),
(3695, 2225, '3', 1),
(3696, 2225, '2', 0),
(3697, 2225, '1', 0),
(3698, 2225, '4', 0),
(3699, 2226, 'World Wide Web', 1),
(3700, 2226, 'World Web Window', 0),
(3701, 2226, 'Wide World Wire', 0),
(3702, 2226, 'Web World Wide', 0),
(3703, 2227, 'Mercurio', 1),
(3704, 2227, 'Venus', 0),
(3705, 2227, 'Tierra', 0),
(3706, 2227, 'Marte', 0),
(3707, 2228, 'Oveja', 1),
(3708, 2228, 'Vaca', 0),
(3709, 2228, 'Caballo', 0),
(3710, 2228, 'Cerdo', 0),
(3711, 2229, 'Garbanzo', 1),
(3712, 2229, 'Lenteja', 0),
(3713, 2229, 'Arroz', 0),
(3714, 2229, 'Trigo', 0),
(3723, 2232, 'Charles Darwin', 1),
(3724, 2232, 'Gregor Mendel', 0),
(3725, 2232, 'Louis Pasteur', 0),
(3726, 2232, 'Marie Curie', 0),
(3727, 2233, 'Jonathan Swift', 1),
(3728, 2233, 'Mark Twain', 0),
(3729, 2233, 'Herman Melville', 0),
(3730, 2233, 'Daniel Defoe', 0),
(3731, 2234, 'Pablo Picasso', 1),
(3732, 2234, 'Francisco de Goya', 0),
(3733, 2234, 'Joan Miró', 0),
(3734, 2234, 'Salvador Dalí', 0),
(3735, 2235, 'Groenlandia', 1),
(3736, 2235, 'Madagascar', 0),
(3737, 2235, 'Borneo', 0),
(3738, 2235, 'Islandia', 0),
(3739, 2236, '206', 1),
(3740, 2236, '100', 0),
(3741, 2236, '300', 0),
(3742, 2236, '150', 0),
(3755, 2240, 'Brasilia', 1),
(3756, 2240, 'Río de Janeiro', 0),
(3757, 2240, 'São Paulo', 0),
(3758, 2240, 'Salvador', 0),
(3759, 2241, 'Electrón', 1),
(3760, 2241, 'Protón', 0),
(3761, 2241, 'Neutrón', 0),
(3762, 2241, 'Núcleo', 0),
(3763, 2242, 'Reino Unido', 1),
(3764, 2242, 'Francia', 0),
(3765, 2242, 'Alemania', 0),
(3766, 2242, 'Estados Unidos', 0),
(3767, 2243, 'Mickey Mouse', 1),
(3768, 2243, 'Tom', 0),
(3769, 2243, 'Jerry', 0),
(3770, 2243, 'Stuart', 0),
(3771, 2244, 'Rosalía', 1),
(3772, 2244, 'Ana Belén', 0),
(3773, 2244, 'Mónica Naranjo', 0),
(3774, 2244, 'Marta Sánchez', 0),
(3775, 2245, '5', 1),
(3776, 2245, '6', 0),
(3777, 2245, '7', 0),
(3778, 2245, '11', 0),
(3779, 2246, 'Google', 1),
(3780, 2246, 'Microsoft', 0),
(3781, 2246, 'Apple', 0),
(3782, 2246, 'Amazon', 0),
(3783, 2247, 'Luna', 1),
(3784, 2247, 'Marte', 0),
(3785, 2247, 'Sol', 0),
(3786, 2247, 'Europa', 0),
(3787, 2248, 'Camaleón', 1),
(3788, 2248, 'Delfín', 0),
(3789, 2248, 'Águila', 0),
(3790, 2248, 'Oso', 0),
(3791, 2249, 'Vino', 1),
(3792, 2249, 'Café', 0),
(3793, 2249, 'Té', 0),
(3794, 2249, 'Leche', 0),
(3795, 2250, 'Cleopatra', 1),
(3796, 2250, 'Nefertiti', 0),
(3797, 2250, 'Hatshepsut', 0),
(3798, 2250, 'Isis', 0),
(3799, 2251, 'Atenas', 1),
(3800, 2251, 'Esparta', 0),
(3801, 2251, 'Tesalónica', 0),
(3802, 2251, 'Corinto', 0),
(3803, 2252, 'Marie Curie', 1),
(3804, 2252, 'Darwin', 0),
(3805, 2252, 'Tesla', 0),
(3806, 2252, 'Fleming', 0),
(3807, 2253, 'Dante Alighieri', 1),
(3808, 2253, 'Homero', 0),
(3809, 2253, 'Cervantes', 0),
(3810, 2253, 'Virgilio', 0),
(3811, 2254, 'Salvador Dalí', 1),
(3812, 2254, 'Picasso', 0),
(3813, 2254, 'Goya', 0),
(3814, 2254, 'Miró', 0),
(3815, 2255, 'Nilo', 1),
(3816, 2255, 'Amazonas', 0),
(3817, 2255, 'Danubio', 0),
(3818, 2255, 'Yangtsé', 0),
(3827, 2258, 'Universal Serial Bus', 1),
(3828, 2258, 'United System Base', 0),
(3829, 2258, 'Universal Storage Box', 0),
(3830, 2258, 'User Service Board', 0),
(3831, 2259, 'Balonmano', 1),
(3832, 2259, 'Tenis', 0),
(3833, 2259, 'Golf', 0),
(3834, 2259, 'Ciclismo', 0),
(3835, 2260, 'Canberra', 1),
(3836, 2260, 'Sídney', 0),
(3837, 2260, 'Melbourne', 0),
(3838, 2260, 'Perth', 0),
(3839, 2261, 'Sangre oxigenada', 1),
(3840, 2261, 'Sangre sin oxígeno', 0),
(3841, 2261, 'Linfa', 0),
(3842, 2261, 'Plasma únicamente', 0),
(3843, 2262, 'Romanos', 1),
(3844, 2262, 'Griegos', 0),
(3845, 2262, 'Egipcios', 0),
(3846, 2262, 'Persas', 0),
(3855, 2265, 'Béisbol', 1),
(3856, 2265, 'Natación', 0),
(3857, 2265, 'Boxeo', 0),
(3858, 2265, 'Ciclismo', 0),
(3859, 2266, 'Apple', 1),
(3860, 2266, 'Samsung', 0),
(3861, 2266, 'Microsoft', 0),
(3862, 2266, 'Nokia', 0),
(3863, 2267, 'Eclipse solar', 1),
(3864, 2267, 'Eclipse lunar', 0),
(3865, 2267, 'Solsticio', 0),
(3866, 2267, 'Equinoccio', 0),
(3871, 2269, 'Maíz', 1),
(3872, 2269, 'Trigo', 0),
(3873, 2269, 'Arroz', 0),
(3874, 2269, 'Patata', 0),
(3883, 2272, 'Alexander Fleming', 1),
(3884, 2272, 'Louis Pasteur', 0),
(3885, 2272, 'Darwin', 0),
(3886, 2272, 'Einstein', 0),
(3891, 2274, 'Piedra', 1),
(3892, 2274, 'Papel', 0),
(3893, 2274, 'Tela', 0),
(3894, 2274, 'Vidrio', 0),
(3895, 2275, 'Amazonas', 1),
(3896, 2275, 'Nilo', 0),
(3897, 2275, 'Yangtsé', 0),
(3898, 2275, 'Misisipi', 0),
(3899, 2276, 'Oído', 1),
(3900, 2276, 'Vista', 0),
(3901, 2276, 'Tacto', 0),
(3902, 2276, 'Gusto', 0),
(3903, 2277, 'Maya', 1),
(3904, 2277, 'Romana', 0),
(3905, 2277, 'Egipcia', 0),
(3906, 2277, 'China', 0),
(3907, 2278, 'Peter Jackson', 1),
(3908, 2278, 'George Lucas', 0),
(3909, 2278, 'Ridley Scott', 0),
(3910, 2278, 'James Cameron', 0),
(3911, 2279, 'Flauta', 1),
(3912, 2279, 'Violín', 0),
(3913, 2279, 'Piano', 0),
(3914, 2279, 'Tambor', 0),
(3915, 2280, 'Argentina', 1),
(3916, 2280, 'Francia', 0),
(3917, 2280, 'Brasil', 0),
(3918, 2280, 'España', 0),
(3919, 2281, 'Teléfono inteligente', 1),
(3920, 2281, 'Calculadora', 0),
(3921, 2281, 'Televisor', 0),
(3922, 2281, 'Escáner', 0),
(3923, 2282, 'Sistema planetario', 1),
(3924, 2282, 'Galaxia', 0),
(3925, 2282, 'Nebulosa', 0),
(3926, 2282, 'Constelación', 0),
(3927, 2283, 'Roble', 1),
(3928, 2283, 'Pino', 0),
(3929, 2283, 'Palmera', 0),
(3930, 2283, 'Olivo', 0),
(3931, 2284, 'Tomate', 1),
(3932, 2284, 'Patata', 0),
(3933, 2284, 'Arroz', 0),
(3934, 2284, 'Queso', 0),
(3935, 2285, 'Pompeya', 1),
(3936, 2285, 'Atenas', 0),
(3937, 2285, 'Cartago', 0),
(3938, 2285, 'Troya', 0),
(3943, 2287, 'Cerebelo', 1),
(3944, 2287, 'Cerebro frontal', 0),
(3945, 2287, 'Bulbo raquídeo', 0),
(3946, 2287, 'Hipocampo', 0),
(3947, 2288, 'Sherlock Holmes', 1),
(3948, 2288, 'Drácula', 0),
(3949, 2288, 'Don Quijote', 0),
(3950, 2288, 'Hércules Poirot', 0),
(3951, 2289, 'Antoni Gaudí', 1),
(3952, 2289, 'Le Corbusier', 0),
(3953, 2289, 'Frank Lloyd Wright', 0),
(3954, 2289, 'Mies van der Rohe', 0),
(3955, 2290, 'India', 1),
(3956, 2290, 'China', 0),
(3957, 2290, 'Estados Unidos', 0),
(3958, 2290, 'Indonesia', 0),
(3959, 2291, 'Dióxido de carbono', 1),
(3960, 2291, 'Oxígeno', 0),
(3961, 2291, 'Helio', 0),
(3962, 2291, 'Hidrógeno', 0),
(3963, 2292, 'Alejandro Magno', 1),
(3964, 2292, 'Alejandro I de Rusia', 0),
(3965, 2292, 'Alejandro Dumas', 0),
(3966, 2292, 'Alejandro VI', 0),
(3967, 2293, 'Batman', 1),
(3968, 2293, 'Superman', 0),
(3969, 2293, 'Spiderman', 0),
(3970, 2293, 'Iron Man', 0),
(3979, 2296, 'Google', 1),
(3980, 2296, 'Apple', 0),
(3981, 2296, 'Microsoft', 0),
(3982, 2296, 'IBM', 0),
(3987, 2298, 'Murciélago', 1),
(3988, 2298, 'Águila', 0),
(3989, 2298, 'Pingüino', 0),
(3990, 2298, 'Avestruz', 0),
(3995, 2300, 'Tratado de Versalles', 1),
(3996, 2300, 'Tratado de Roma', 0),
(3997, 2300, 'Tratado de Utrecht', 0),
(3998, 2300, 'Tratado de París', 0),
(3999, 2301, 'Ankara', 1),
(4000, 2301, 'Estambul', 0),
(4001, 2301, 'Esmirna', 0),
(4002, 2301, 'Bursa', 0),
(4003, 2302, 'Núcleo', 1),
(4004, 2302, 'Membrana', 0),
(4005, 2302, 'Citoplasma', 0),
(4006, 2302, 'Pared celular', 0),
(4007, 2303, 'Mary Shelley', 1),
(4008, 2303, 'Jane Austen', 0),
(4009, 2303, 'Emily Brontë', 0),
(4010, 2303, 'Virginia Woolf', 0),
(4011, 2304, 'Terminator', 1),
(4012, 2304, 'Rambo', 0),
(4013, 2304, 'Rocky', 0),
(4014, 2304, 'Robocop', 0),
(4015, 2305, 'Antonio Vivaldi', 1),
(4016, 2305, 'Mozart', 0),
(4017, 2305, 'Beethoven', 0),
(4018, 2305, 'Haydn', 0),
(4019, 2306, 'Bádminton', 1),
(4020, 2306, 'Tenis', 0),
(4021, 2306, 'Voleibol', 0),
(4022, 2306, 'Hockey', 0),
(4023, 2307, 'Inteligencia Artificial', 1),
(4024, 2307, 'Internet Avanzado', 0),
(4025, 2307, 'Información Automática', 0),
(4026, 2307, 'Interfaz Analógica', 0),
(4027, 2308, 'Supernova', 1),
(4028, 2308, 'Eclipse', 0),
(4029, 2308, 'Aurora', 0),
(4030, 2308, 'Cometa', 0),
(4031, 2309, 'Castor', 1),
(4032, 2309, 'Lobo', 0),
(4033, 2309, 'Zorro', 0),
(4034, 2309, 'Ciervo', 0),
(4035, 2310, 'España', 1),
(4036, 2310, 'Italia', 0),
(4037, 2310, 'Portugal', 0),
(4038, 2310, 'México', 0),
(4083, 2322, 'Impresora', 1),
(4084, 2322, 'Monitor', 0),
(4085, 2322, 'Router', 0),
(4086, 2322, 'Altavoz', 0),
(4087, 2323, 'Cuerpo celeste formado por hielo y polvo', 1),
(4088, 2323, 'Una estrella pequeña', 0),
(4089, 2323, 'Un planeta enano', 0),
(4090, 2323, 'Un satélite artificial', 0),
(4131, 2334, 'Toy Story', 1),
(4132, 2334, 'Cars', 0),
(4133, 2334, 'Frozen', 0),
(4134, 2334, 'Shrek', 0),
(4139, 2336, 'Tenis', 1),
(4140, 2336, 'Fútbol', 0),
(4141, 2336, 'Golf', 0),
(4142, 2336, 'Natación', 0),
(4151, 2339, 'Pingüino', 1),
(4152, 2339, 'Águila', 0),
(4153, 2339, 'Golondrina', 0),
(4154, 2339, 'Cóndor', 0),
(4159, 2341, 'Neil Armstrong', 1),
(4160, 2341, 'Yuri Gagarin', 0),
(4161, 2341, 'Buzz Aldrin', 0),
(4162, 2341, 'John Glenn', 0),
(4163, 2342, 'Moscú', 1),
(4164, 2342, 'San Petersburgo', 0),
(4165, 2342, 'Kiev', 0),
(4166, 2342, 'Varsovia', 0),
(4167, 2343, 'Galileo Galilei', 1),
(4168, 2343, 'Newton', 0),
(4169, 2343, 'Einstein', 0),
(4170, 2343, 'Faraday', 0),
(4199, 2351, 'España', 1),
(4200, 2351, 'Alemania', 0),
(4201, 2351, 'Brasil', 0),
(4202, 2351, 'Italia', 0),
(4203, 2352, 'Escáner', 1),
(4204, 2352, 'Impresora', 0),
(4205, 2352, 'Ratón', 0),
(4206, 2352, 'Teclado', 0),
(4207, 2353, 'Andrómeda', 1),
(4208, 2353, 'Orión', 0),
(4209, 2353, 'Pegaso', 0),
(4210, 2353, 'Casiopea', 0),
(4211, 2354, 'Abeja', 1),
(4212, 2354, 'Mariposa', 0),
(4213, 2354, 'Hormiga', 0),
(4214, 2354, 'Mosquito', 0),
(4215, 2355, 'De los estigmas', 1),
(4216, 2355, 'De los pétalos', 0),
(4217, 2355, 'De las hojas', 0),
(4218, 2355, 'Del tallo', 0),
(4219, 2356, 'Imperio bizantino', 1),
(4220, 2356, 'Imperio inca', 0),
(4221, 2356, 'Imperio mongol', 0),
(4222, 2356, 'Imperio persa', 0),
(4223, 2357, 'El Cairo', 1),
(4224, 2357, 'Alejandría', 0),
(4225, 2357, 'Luxor', 0),
(4226, 2357, 'Asuán', 0),
(4227, 2358, 'Newton', 1),
(4228, 2358, 'Joule', 0),
(4229, 2358, 'Watio', 0),
(4230, 2358, 'Voltio', 0),
(4235, 2360, 'Verde', 1),
(4236, 2360, 'Morado', 0),
(4237, 2360, 'Naranja', 0),
(4238, 2360, 'Rojo', 0),
(4239, 2361, 'Oslo', 1),
(4240, 2361, 'Estocolmo', 0),
(4241, 2361, 'Helsinki', 0),
(4242, 2361, 'Copenhague', 0),
(4251, 2364, 'Robert Downey Jr.', 1),
(4252, 2364, 'Chris Evans', 0),
(4253, 2364, 'Hugh Jackman', 0),
(4254, 2364, 'Chris Hemsworth', 0),
(4255, 2365, 'Pink Floyd', 1),
(4256, 2365, 'Queen', 0),
(4257, 2365, 'U2', 0),
(4258, 2365, 'Metallica', 0),
(4267, 2368, 'Júpiter', 1),
(4268, 2368, 'Saturno', 0),
(4269, 2368, 'Marte', 0),
(4270, 2368, 'Neptuno', 0),
(4271, 2369, 'Jirafa', 1),
(4272, 2369, 'Elefante', 0),
(4273, 2369, 'Avestruz', 0),
(4274, 2369, 'Alce', 0),
(4275, 2370, 'Café', 1),
(4276, 2370, 'Té', 0),
(4277, 2370, 'Cacao', 0),
(4278, 2370, 'Zumo', 0),
(4283, 2372, 'Dublín', 1),
(4284, 2372, 'Belfast', 0),
(4285, 2372, 'Cork', 0),
(4286, 2372, 'Galway', 0),
(4291, 2374, 'Robert Louis Stevenson', 1),
(4292, 2374, 'Julio Verne', 0),
(4293, 2374, 'Mark Twain', 0),
(4294, 2374, 'H. G. Wells', 0),
(4295, 2375, 'Diego Velázquez', 1),
(4296, 2375, 'Goya', 0),
(4297, 2375, 'Murillo', 0),
(4298, 2375, 'El Greco', 0),
(4299, 2376, 'Chile', 1),
(4300, 2376, 'Perú', 0),
(4301, 2376, 'Brasil', 0),
(4302, 2376, 'Colombia', 0),
(4303, 2377, 'Vitamina C', 1),
(4304, 2377, 'Vitamina D', 0),
(4305, 2377, 'Vitamina K', 0),
(4306, 2377, 'Vitamina B12', 0),
(4307, 2378, 'Segunda Guerra Mundial', 1),
(4308, 2378, 'Primera Guerra Mundial', 0),
(4309, 2378, 'Revolución Francesa', 0),
(4310, 2378, 'Guerra Civil Española', 0),
(4319, 2381, 'Fernando Alonso', 1),
(4320, 2381, 'Carlos Sainz', 0),
(4321, 2381, 'Marc Márquez', 0),
(4322, 2381, 'Jorge Lorenzo', 0),
(4323, 2382, 'Sony', 1),
(4324, 2382, 'Nintendo', 0),
(4325, 2382, 'Sega', 0),
(4326, 2382, 'Microsoft', 0),
(4347, 2388, 'Microscopio', 1),
(4348, 2388, 'Telescopio', 0),
(4349, 2388, 'Termómetro', 0),
(4350, 2388, 'Brújula', 0),
(4351, 2389, 'Julio Verne', 1),
(4352, 2389, 'Cervantes', 0),
(4353, 2389, 'Orwell', 0),
(4354, 2389, 'Dickens', 0),
(4371, 2394, '7', 1),
(4372, 2394, '5', 0),
(4373, 2394, '8', 0),
(4374, 2394, '12', 0),
(4395, 2400, 'Revolución Francesa', 1),
(4396, 2400, 'Revolución Industrial', 0),
(4397, 2400, 'Revolución Rusa', 0),
(4398, 2400, 'Revolución Americana', 0),
(4443, 2412, 'Constelación', 1),
(4444, 2412, 'Galaxia', 0),
(4445, 2412, 'Nebulosa', 0),
(4446, 2412, 'Asteroide', 0),
(4467, 2418, 'George Orwell', 1),
(4468, 2418, 'Aldous Huxley', 0),
(4469, 2418, 'Kafka', 0),
(4470, 2418, 'Tolkien', 0),
(4471, 2419, 'Museo del Louvre', 1),
(4472, 2419, 'Museo del Prado', 0),
(4473, 2419, 'Museo Británico', 0),
(4474, 2419, 'Galería Uffizi', 0),
(4483, 2422, '90 minutos', 1),
(4484, 2422, '60 minutos', 0),
(4485, 2422, '120 minutos', 0),
(4486, 2422, '45 minutos', 0),
(4495, 2425, 'Cebra', 1),
(4496, 2425, 'Tigre', 0),
(4497, 2425, 'Panda', 0),
(4498, 2425, 'Lémur', 0),
(4503, 2427, 'Nelson Mandela', 1),
(4504, 2427, 'Mahatma Gandhi', 0),
(4505, 2427, 'Martin Luther King', 0),
(4506, 2427, 'Churchill', 0),
(4543, 2437, 'Ciclismo', 1),
(4544, 2437, 'Automovilismo', 0),
(4545, 2437, 'Atletismo', 0),
(4546, 2437, 'Natación', 0),
(4591, 2449, 'Japón', 1),
(4592, 2449, 'China', 0),
(4593, 2449, 'Corea', 0),
(4594, 2449, 'India', 0),
(4595, 2450, 'Memoria USB', 1),
(4596, 2450, 'Monitor', 0),
(4597, 2450, 'Teclado', 0),
(4598, 2450, 'Webcam', 0),
(4599, 2451, 'Neptuno', 1),
(4600, 2451, 'Urano', 0),
(4601, 2451, 'Saturno', 0),
(4602, 2451, 'Júpiter', 0),
(4603, 2452, 'Pino', 1),
(4604, 2452, 'Roble', 0),
(4605, 2452, 'Olivo', 0),
(4606, 2452, 'Abedul', 0),
(4607, 2453, 'Plátano', 1),
(4608, 2453, 'Fresa', 0),
(4609, 2453, 'Uva', 0),
(4610, 2453, 'Cereza', 0),
(4675, 2470, 'Museo del Prado', 1),
(4676, 2470, 'Museo Reina Sofía', 0),
(4677, 2470, 'Museo Thyssen', 0),
(4678, 2470, 'Louvre', 0),
(4679, 2471, 'Matrix', 1),
(4680, 2471, 'Avatar', 0),
(4681, 2471, 'Alien', 0),
(4682, 2471, 'Blade Runner', 0),
(4683, 2472, 'The Beatles', 1),
(4684, 2472, 'Queen', 0),
(4685, 2472, 'ABBA', 0),
(4686, 2472, 'Oasis', 0),
(4699, 2476, 'Perro', 1),
(4700, 2476, 'Gato', 0),
(4701, 2476, 'Caballo', 0),
(4702, 2476, 'Conejo', 0),
(4703, 2477, 'Té', 1),
(4704, 2477, 'Café', 0),
(4705, 2477, 'Chocolate', 0),
(4706, 2477, 'Sidra', 0),
(4707, 2478, 'Mahatma Gandhi', 1),
(4708, 2478, 'Nelson Mandela', 0),
(4709, 2478, 'Churchill', 0),
(4710, 2478, 'Napoleón', 0),
(4759, 2491, 'Ornitorrinco', 1),
(4760, 2491, 'Delfín', 0),
(4761, 2491, 'Murciélago', 0),
(4762, 2491, 'Koala', 0),
(4763, 2492, 'Macarrones', 1),
(4764, 2492, 'Espaguetis', 0),
(4765, 2492, 'Lasaña', 0),
(4766, 2492, 'Ravioli', 0),
(4779, 2496, 'Drácula', 1),
(4780, 2496, 'Frankenstein', 0),
(4781, 2496, 'Fausto', 0),
(4782, 2496, 'Dorian Gray', 0),
(4783, 2497, 'Gótico', 1),
(4784, 2497, 'Románico', 0),
(4785, 2497, 'Barroco', 0),
(4786, 2497, 'Neoclásico', 0),
(4787, 2498, 'Johnny Depp', 1),
(4788, 2498, 'Tom Cruise', 0),
(4789, 2498, 'Brad Pitt', 0),
(4790, 2498, 'Leonardo DiCaprio', 0),
(4799, 2501, 'Red de redes', 1),
(4800, 2501, 'Programa informático', 0),
(4801, 2501, 'Sistema operativo', 0),
(4802, 2501, 'Lenguaje de programación', 0),
(4803, 2502, 'Asteroide', 1),
(4804, 2502, 'Cometa', 0),
(4805, 2502, 'Estrella', 0),
(4806, 2502, 'Planeta', 0),
(4815, 2505, 'Martin Luther King Jr.', 1),
(4816, 2505, 'Gandhi', 0),
(4817, 2505, 'Mandela', 0),
(4818, 2505, 'Lincoln', 0),
(4835, 2510, 'Nicolás Copérnico', 1),
(4836, 2510, 'Galileo Galilei', 0),
(4837, 2510, 'Isaac Newton', 0),
(4838, 2510, 'Kepler', 0),
(4847, 2513, 'Hielo', 1),
(4848, 2513, 'Vapor', 0),
(4849, 2513, 'Líquido', 0),
(4850, 2513, 'Gas', 0),
(4851, 2514, 'Hércules Poirot', 1),
(4852, 2514, 'Sherlock Holmes', 0),
(4853, 2514, 'Columbo', 0),
(4854, 2514, 'Philip Marlowe', 0),
(4855, 2515, 'Mosaico', 1),
(4856, 2515, 'Grabado', 0),
(4857, 2515, 'Acuarela', 0),
(4858, 2515, 'Escultura', 0),
(4859, 2516, 'Frozen', 1),
(4860, 2516, 'Brave', 0),
(4861, 2516, 'Enredados', 0),
(4862, 2516, 'Moana', 0),
(4871, 2519, 'Android', 1),
(4872, 2519, 'Windows XP', 0),
(4873, 2519, 'MS-DOS', 0),
(4874, 2519, 'Linux Mint', 0),
(4875, 2520, 'Yuri Gagarin', 1),
(4876, 2520, 'Neil Armstrong', 0),
(4877, 2520, 'Buzz Aldrin', 0),
(4878, 2520, 'John Glenn', 0),
(4883, 2522, 'Chile', 1),
(4884, 2522, 'Azúcar', 0),
(4885, 2522, 'Canela', 0),
(4886, 2522, 'Harina', 0),
(4887, 2523, 'Carta Magna', 1),
(4888, 2523, 'Declaración Universal', 0),
(4889, 2523, 'Tratado de Roma', 0),
(4890, 2523, 'Código Napoleónico', 0),
(4895, 2525, 'Benjamin Franklin', 1),
(4896, 2525, 'Tesla', 0),
(4897, 2525, 'Faraday', 0),
(4898, 2525, 'Edison', 0),
(4919, 2531, 'Byte', 1),
(4920, 2531, 'Metro', 0),
(4921, 2531, 'Litro', 0),
(4922, 2531, 'Newton', 0),
(4931, 2534, 'Turrón', 1),
(4932, 2534, 'Croissant', 0),
(4933, 2534, 'Brownie', 0),
(4934, 2534, 'Tiramisú', 0);

-- --------------------------------------------------------

--
-- Table structure for table `respuestaalmacenada`
--

CREATE TABLE `respuestaalmacenada` (
  `idRespuestaAlmacenada` int NOT NULL,
  `idPartidaxPregunta` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idRespuesta` int NOT NULL,
  `tiempoRespuesta` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `idUsuario` int NOT NULL,
  `nombreUsuario` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `contrasena` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `avatar` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `cookie` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `aciertos` int NOT NULL,
  `victorias` int NOT NULL,
  `derrotas` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `nombreUsuario`, `contrasena`, `email`, `avatar`, `cookie`, `aciertos`, `victorias`, `derrotas`) VALUES
(1, 'Carlos', '1234', 'carlos@test.com', NULL, NULL, 125, 18, 7),
(2, 'Lucia', '1234', 'lucia@test.com', NULL, NULL, 98, 14, 9),
(3, 'Miguel', 'abcd', 'miguel@test.com', NULL, NULL, 210, 32, 5),
(4, 'Sofia', 'abcd', 'sofia@test.com', NULL, NULL, 76, 10, 12),
(5, 'David', 'pass', 'david@test.com', NULL, NULL, 156, 22, 11),
(6, 'Laura', 'pass', 'laura@test.com', NULL, NULL, 45, 6, 15),
(7, 'Javier', '1234', 'javier@test.com', NULL, NULL, 185, 27, 8),
(8, 'Marta', 'qwer', 'marta@test.com', NULL, NULL, 67, 9, 13),
(9, 'Alejandro', 'qwer', 'alejandro@test.com', NULL, NULL, 240, 41, 4),
(10, 'Elena', 'hola', 'elena@test.com', NULL, NULL, 112, 16, 10),
(14, 'Isaac', '$2y$10$Hgic/BEaxjUO6/A6tQxNLugplR19sibuvuFSagUreCiVEADK8N7qS', 'isaac@gmail.com', 'img/avatars/defaultProfile.jpeg', NULL, 0, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idCategoria`);

--
-- Indexes for table `equipo`
--
ALTER TABLE `equipo`
  ADD PRIMARY KEY (`idEquipo`);

--
-- Indexes for table `equipoxpartida`
--
ALTER TABLE `equipoxpartida`
  ADD PRIMARY KEY (`idEquipoxPartida`),
  ADD KEY `FK idEquipo tabla equipo` (`idEquipo`),
  ADD KEY `FK idPartida tabla partida` (`idPartida`);

--
-- Indexes for table `equipoxusuario`
--
ALTER TABLE `equipoxusuario`
  ADD PRIMARY KEY (`idEquipoxUsuario`),
  ADD UNIQUE KEY `uq_usuario_equipo` (`idUsuario`,`idEquipo`),
  ADD KEY `idUsuario` (`idUsuario`),
  ADD KEY `idEquipo` (`idEquipo`);

--
-- Indexes for table `partida`
--
ALTER TABLE `partida`
  ADD PRIMARY KEY (`idPartida`),
  ADD KEY `FK idUsuario tabla usuario` (`idUsuario`);

--
-- Indexes for table `partidaxpregunta`
--
ALTER TABLE `partidaxpregunta`
  ADD PRIMARY KEY (`idPartidaxPregunta`),
  ADD UNIQUE KEY `uq_partida_pregunta` (`idPartida`,`idPregunta`),
  ADD KEY `idPartida` (`idPartida`),
  ADD KEY `idPregunta` (`idPregunta`);

--
-- Indexes for table `pregunta`
--
ALTER TABLE `pregunta`
  ADD PRIMARY KEY (`idPregunta`),
  ADD UNIQUE KEY `nombrePregunta` (`nombrePregunta`),
  ADD KEY `idCategoria` (`idCategoria`);

--
-- Indexes for table `respuesta`
--
ALTER TABLE `respuesta`
  ADD PRIMARY KEY (`idRespuesta`),
  ADD KEY `idPregunta` (`idPregunta`);

--
-- Indexes for table `respuestaalmacenada`
--
ALTER TABLE `respuestaalmacenada`
  ADD PRIMARY KEY (`idRespuestaAlmacenada`),
  ADD UNIQUE KEY `uq_respuesta` (`idPartidaxPregunta`,`idUsuario`),
  ADD KEY `idPartidaxPregunta` (`idPartidaxPregunta`),
  ADD KEY `idUsuario` (`idUsuario`),
  ADD KEY `idRespuesta` (`idRespuesta`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categoria`
--
ALTER TABLE `categoria`
  MODIFY `idCategoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `equipo`
--
ALTER TABLE `equipo`
  MODIFY `idEquipo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `equipoxpartida`
--
ALTER TABLE `equipoxpartida`
  MODIFY `idEquipoxPartida` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `equipoxusuario`
--
ALTER TABLE `equipoxusuario`
  MODIFY `idEquipoxUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `partida`
--
ALTER TABLE `partida`
  MODIFY `idPartida` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `partidaxpregunta`
--
ALTER TABLE `partidaxpregunta`
  MODIFY `idPartidaxPregunta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `pregunta`
--
ALTER TABLE `pregunta`
  MODIFY `idPregunta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2535;

--
-- AUTO_INCREMENT for table `respuesta`
--
ALTER TABLE `respuesta`
  MODIFY `idRespuesta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4935;

--
-- AUTO_INCREMENT for table `respuestaalmacenada`
--
ALTER TABLE `respuestaalmacenada`
  MODIFY `idRespuestaAlmacenada` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `equipoxpartida`
--
ALTER TABLE `equipoxpartida`
  ADD CONSTRAINT `FK idEquipo tabla equipo` FOREIGN KEY (`idEquipo`) REFERENCES `equipo` (`idEquipo`),
  ADD CONSTRAINT `FK idPartida tabla partida` FOREIGN KEY (`idPartida`) REFERENCES `partida` (`idPartida`);

--
-- Constraints for table `equipoxusuario`
--
ALTER TABLE `equipoxusuario`
  ADD CONSTRAINT `equipoxusuario_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`),
  ADD CONSTRAINT `equipoxusuario_ibfk_2` FOREIGN KEY (`idEquipo`) REFERENCES `equipo` (`idEquipo`);

--
-- Constraints for table `partida`
--
ALTER TABLE `partida`
  ADD CONSTRAINT `FK idUsuario tabla usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`);

--
-- Constraints for table `partidaxpregunta`
--
ALTER TABLE `partidaxpregunta`
  ADD CONSTRAINT `partidaxpregunta_ibfk_1` FOREIGN KEY (`idPartida`) REFERENCES `partida` (`idPartida`),
  ADD CONSTRAINT `partidaxpregunta_ibfk_2` FOREIGN KEY (`idPregunta`) REFERENCES `pregunta` (`idPregunta`);

--
-- Constraints for table `pregunta`
--
ALTER TABLE `pregunta`
  ADD CONSTRAINT `pregunta_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`);

--
-- Constraints for table `respuesta`
--
ALTER TABLE `respuesta`
  ADD CONSTRAINT `respuesta_ibfk_1` FOREIGN KEY (`idPregunta`) REFERENCES `pregunta` (`idPregunta`);

--
-- Constraints for table `respuestaalmacenada`
--
ALTER TABLE `respuestaalmacenada`
  ADD CONSTRAINT `respuestaalmacenada_ibfk_1` FOREIGN KEY (`idPartidaxPregunta`) REFERENCES `partidaxpregunta` (`idPartidaxPregunta`) ON DELETE CASCADE,
  ADD CONSTRAINT `respuestaalmacenada_ibfk_2` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `respuestaalmacenada_ibfk_3` FOREIGN KEY (`idRespuesta`) REFERENCES `respuesta` (`idRespuesta`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
