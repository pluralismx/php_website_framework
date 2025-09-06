-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 13-05-2025 a las 04:18:18
-- Versión del servidor: 10.11.11-MariaDB-cll-lve-log
-- Versión de PHP: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dentalhouse`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articles`
--

CREATE TABLE `articles` (
                            `id` int(255) NOT NULL,
                            `title` varchar(200) NOT NULL,
                            `category` int(255) DEFAULT NULL,
                            `url` varchar(500) NOT NULL,
                            `created_at` datetime NOT NULL DEFAULT current_timestamp(),
                            `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `articles`
--

INSERT INTO `articles` (`id`, `title`, `category`, `url`, `created_at`, `updated_at`) VALUES
                                                                                          (1, '¿Son costosas las protesis dentales?', 1, 'https://dentalhousetijuana.com/blog/son-costosas-las-protesis-dentales', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (2, '¿Qué me conviene mas una protesis o un implante?', 1, 'https://dentalhousetijuana.com/blog/que-conviene-mas-una-protesis-o-un-implante', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (3, 'Dentistas en tijuana cerca de la linea', 1, 'https://dentalhousetijuana.com/blog/dentistas-en-tijuana-cerca-de-la-linea', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (4, '¿Son incomodas las protesis dentales?', 1, 'https://dentalhousetijuana.com/blog/son-incomodos-los-puentes-removibles', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (5, 'Ventajas y desventajas de las protesis', 1, 'https://dentalhousetijuana.com/blog/ventajas-y-desventajas-de-los-puentes-removibles', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (6, '¿Qué es un puente removible?', 1, 'https://dentalhousetijuana.com/blog/que-es-un-puente-removible', '2024-08-14 17:45:26', '2024-08-14 17:45:26'),
                                                                                          (7, '¿Cuánto cuesta un puente removible?', 1, 'https://dentalhousetijuana.com/blog/cuanto-cuesta-un-puente-removible', '2024-08-14 17:45:27', '2024-08-14 17:45:27'),
                                                                                          (8, '¿Qué tipo de puente removible es más barato?', 1, 'https://dentalhousetijuana.com/blog/que-tipo-de-puente-removible-es-mas-barato', '2024-08-14 17:45:27', '2024-08-14 17:45:27'),
                                                                                          (9, 'Edad recomendada para inciar un tratamiento ortodóntico', 1, 'https://dentalhousetijuana.com/blog/edad-recomendada-para-iniciar-tratamiento-ortodontico', '2024-08-14 17:45:27', '2024-08-14 17:45:27'),
                                                                                          (10, 'Recomendaciones si usas frenos', 1, 'https://dentalhousetijuana.com/blog/cuidado-de-frenos-de-ortodoncia', '2024-08-14 17:45:27', '2024-08-14 17:45:27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articles`
--
ALTER TABLE `articles`
    ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articles`
--
ALTER TABLE `articles`
    MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
