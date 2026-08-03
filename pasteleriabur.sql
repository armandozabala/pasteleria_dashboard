-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 20-07-2026 a las 04:26:45
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pasteleriabur`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_pedidos` int(11) NOT NULL DEFAULT 0,
  `total_compras` decimal(12,2) NOT NULL DEFAULT 0.00,
  `primera_compra` date DEFAULT NULL,
  `ultima_compra` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `user_id`, `nombre`, `telefono`, `email`, `direccion`, `notas`, `total_pedidos`, `total_compras`, `primera_compra`, `ultima_compra`, `activo`, `created_at`, `updated_at`) VALUES
(1, 3, 'Ecca', '30000000', 'ecca@gmail.com', 'Calle 95', NULL, 1, '90000.00', '2026-01-14', '2026-01-14', 1, '2026-01-15 00:37:11', '2026-01-15 01:43:34'),
(2, 3, 'Driabna', '453535234', 'armandozabala@gmail.com', 'calle 95', NULL, 2, '10090000.00', '2026-01-19', '2026-01-19', 1, '2026-01-15 01:43:21', '2026-01-19 06:43:01'),
(4, 3, 'Carlota Maria', '3000202', 'carlos@gmail.com', 'Calle 45 #45-66', NULL, 0, '0.00', '2026-01-14', '2026-01-14', 1, '2026-01-15 01:52:11', '2026-01-15 03:23:34'),
(5, 1, 'María García López', '55-1234-5678', 'maria.garcia@gmail.com', 'Av. Reforma 123, Col. Juárez, CDMX', 'Clienta frecuente. Prefiere pasteles de chocolate. Cumpleaños: 15 de marzo.', 1, '520.00', '2025-03-14', '2026-01-15', 1, '2026-01-15 03:49:04', '2026-01-15 05:33:45'),
(6, 1, 'Ana Sofía Hernández', '55-2345-6789', 'ana.hernandez@hotmail.com', 'Calle Durango 456, Col. Roma Norte, CDMX', 'Organiza eventos corporativos frecuentemente. Solicita facturas.', 12, '8900.00', '2025-01-14', '2026-01-12', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(7, 1, 'Roberto Martínez Ruiz', '55-3456-7890', 'roberto.mtz@yahoo.com', 'Av. Insurgentes Sur 789, Col. Del Valle, CDMX', 'Pide pasteles para cumpleaños de sus hijos. Tiene 3 hijos.', 5, '2150.00', '2025-05-14', '2025-12-24', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(8, 1, 'Carmen Rodríguez Vega', '55-4567-8901', 'carmen.rv@gmail.com', 'Calle Ámsterdam 321, Col. Hipódromo, CDMX', 'Dueña de cafetería. Hace pedidos al mayoreo para reventa.', 15, '12500.00', '2024-11-14', '2026-01-13', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(9, 1, 'José Luis Sánchez Pérez', '55-5678-9012', 'joseluis.sp@outlook.com', 'Av. Universidad 654, Col. Narvarte, CDMX', 'Le gusta el pastel de zanahoria. Siempre paga en efectivo.', 6, '2880.00', '2025-07-14', '2025-12-31', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(10, 1, 'Fernanda Torres Mendoza', '55-6789-0123', 'fer.torres@gmail.com', 'Calle Oaxaca 147, Col. Roma Sur, CDMX', 'Prefiere entregas por la tarde.', 3, '1350.00', '2025-09-14', '2025-12-17', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(11, 1, 'Eduardo Ramírez Luna', '55-7890-1234', 'edu.ramirez@empresa.com', 'Av. Revolución 852, Col. San Ángel, CDMX', 'Gerente de empresa. Pide para eventos de oficina.', 4, '3200.00', '2025-08-14', '2025-12-14', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(12, 1, 'Patricia Jiménez Castro', '55-8901-2345', 'paty.jimenez@hotmail.com', 'Calle Zacatecas 963, Col. Condesa, CDMX', 'Alérgica a las nueces. Siempre verificar ingredientes.', 4, '1980.00', '2025-06-14', '2025-12-03', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(13, 1, 'Miguel Ángel Flores Díaz', '55-9012-3456', 'miguel.flores@icloud.com', 'Av. Patriotismo 741, Col. Escandón, CDMX', 'Chef de profesión. Muy detallista con la presentación.', 3, '1650.00', '2025-10-14', '2025-12-10', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(14, 1, 'Laura Morales Gutiérrez', '55-0123-4567', 'laura.mg@gmail.com', 'Calle Chiapas 258, Col. Roma Norte, CDMX', 'Organiza fiestas infantiles. Le gustan los pasteles coloridos.', 5, '2400.00', '2025-04-14', '2025-12-24', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(15, 1, 'Diana Velázquez Ortiz', '55-1122-3344', 'diana.vo@gmail.com', 'Av. Coyoacán 456, Col. Del Valle Centro, CDMX', 'Primera vez que ordena. Llegó por recomendación de Ana Hernández.', 1, '580.00', '2025-12-31', '2026-01-14', 1, '2026-01-15 03:49:04', '2026-01-15 04:06:55'),
(16, 1, 'Alejandro Reyes Núñez', '55-2233-4455', 'alex.reyes@proton.me', 'Calle Sonora 789, Col. Hipódromo Condesa, CDMX', 'Nuevo cliente. Interesado en pasteles veganos.', 1, '450.00', '2026-01-07', '2026-01-07', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(17, 1, 'Gabriela Ortega Vargas', '55-3344-5566', 'gaby.ortega@outlook.com', 'Av. Cuauhtémoc 1234, Col. Narvarte Poniente, CDMX', NULL, 0, '0.00', NULL, NULL, 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(18, 1, 'Ricardo Aguilar Méndez', '55-4455-6677', 'ricardo.am@gmail.com', 'Calle Aguascalientes 567, Col. Hipódromo, CDMX', 'Pidió cotización para boda.', 0, '0.00', NULL, NULL, 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(19, 1, 'Sofía Castillo Ramos', '55-5566-7788', 'sofia.cr@yahoo.com', 'Av. Álvaro Obregón 890, Col. Roma, CDMX', 'Nuevo contacto de Instagram.', 0, '0.00', NULL, NULL, 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(20, 1, 'Verónica López', '55-6677-8899', NULL, 'Col. Polanco, CDMX', 'Solo dejó teléfono. Prefiere WhatsApp.', 0, '0.00', '2025-11-14', '2025-12-14', 1, '2026-01-15 03:49:04', '2026-01-15 04:08:41'),
(21, 1, 'Juan Carlos Moreno', '55-7788-9900', 'juanc.moreno@gmail.com', NULL, 'Recoge en tienda.', 3, '1380.00', '2025-08-14', '2025-12-17', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(22, 1, 'Mariana Delgado', NULL, 'mariana.delgado@empresa.mx', 'Corporativo Reforma, Piso 12, CDMX', 'Asistente de dirección. Hace pedidos por email.', 4, '2200.00', '2025-07-14', '2025-12-31', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(23, 1, 'Eventos Elegantes S.A.', '55-8899-0011', 'contacto@eventoselegantes.mx', 'Av. Santa Fe 100, Col. Santa Fe, CDMX', 'Empresa de eventos. Pedidos grandes con anticipación. Requiere factura.', 8, '15800.00', '2025-01-14', '2026-01-04', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(24, 1, 'Café La Parroquia', '55-9900-1122', 'compras@cafeparroquia.com', 'Calle Puebla 234, Col. Roma, CDMX', 'Cafetería. Pedidos semanales para reventa. Descuento especial 15%.', 20, '28500.00', '2024-07-14', '2026-01-11', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(25, 1, 'Hotel Boutique Condesa', '55-0011-2233', 'alimentos@hotelboutique.mx', 'Av. Mazatlán 56, Col. Condesa, CDMX', 'Hotel boutique. Pasteles para eventos especiales y servicio a cuartos.', 6, '9200.00', '2025-05-14', '2025-12-31', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(26, 1, 'Claudia Herrera Solís', '55-1234-0000', 'claudia.hs@gmail.com', 'Calle Tabasco 123, Col. Roma Sur, CDMX', 'Cumpleaños de esposo: 22 de agosto. Le gusta red velvet.', 3, '1650.00', '2025-09-14', '2025-12-14', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(27, 1, 'Fernando Navarro', '55-5678-0000', 'fer.navarro@outlook.com', 'Av. División del Norte 1500, Col. Letrán Valle, CDMX', 'Pide para aniversario de bodas cada año (septiembre).', 2, '1100.00', '2025-01-14', '2025-10-14', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(28, 1, 'Isabela Ríos Fuentes', '55-9012-0000', 'isa.rios@icloud.com', 'Calle Campeche 456, Col. Hipódromo, CDMX', 'Mamá de gemelos. Pedidos dobles frecuentes.', 4, '3600.00', '2025-07-14', '2025-12-24', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(29, 1, 'Arturo Mendoza García', '55-3456-0000', 'arturo.mg@empresa.com', 'Corporativo Insurgentes, CDMX', 'Pide para reuniones de trabajo.', 2, '1200.00', '2025-11-14', '2025-12-31', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(30, 1, 'Mónica Estrada Vázquez', '55-7890-0000', 'moni.estrada@hotmail.com', 'Calle Colima 789, Col. Roma Norte, CDMX', 'Vegetariana. Preguntar por opciones sin huevo.', 2, '980.00', '2025-10-14', '2025-12-14', 1, '2026-01-15 03:49:04', '2026-01-15 03:49:04'),
(31, 3, 'María García López', '55-1234-5678', 'maria.garcia@gmail.com', 'Av. Reforma 123, Col. Juárez, CDMX', 'Clienta frecuente. Prefiere pasteles de chocolate. Cumpleaños: 15 de marzo.', 8, '4250.00', '2025-03-14', '2026-01-09', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(32, 3, 'Ana Sofía Hernández', '55-2345-6789', 'ana.hernandez@hotmail.com', 'Calle Durango 456, Col. Roma Norte, CDMX', 'Organiza eventos corporativos frecuentemente. Solicita facturas.', 1, '490.00', '2025-01-14', '2026-01-16', 1, '2026-01-15 03:50:28', '2026-01-16 05:18:34'),
(33, 3, 'Roberto Martínez Ruiz', '55-3456-7890', 'roberto.mtz@yahoo.com', 'Av. Insurgentes Sur 789, Col. Del Valle, CDMX', 'Pide pasteles para cumpleaños de sus hijos. Tiene 3 hijos.', 5, '2150.00', '2025-05-14', '2025-12-24', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(34, 3, 'Carmen Rodríguez Vega', '55-4567-8901', 'carmen.rv@gmail.com', 'Calle Ámsterdam 321, Col. Hipódromo, CDMX', 'Dueña de cafetería. Hace pedidos al mayoreo para reventa.', 0, '0.00', '2024-11-14', '2026-01-13', 1, '2026-01-15 03:50:28', '2026-01-16 05:20:22'),
(35, 3, 'José Luis Sánchez Pérez', '55-5678-9012', 'joseluis.sp@outlook.com', 'Av. Universidad 654, Col. Narvarte, CDMX', 'Le gusta el pastel de zanahoria. Siempre paga en efectivo.', 6, '2880.00', '2025-07-14', '2025-12-31', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(36, 3, 'Fernanda Torres Mendoza', '55-6789-0123', 'fer.torres@gmail.com', 'Calle Oaxaca 147, Col. Roma Sur, CDMX', 'Prefiere entregas por la tarde.', 3, '1350.00', '2025-09-14', '2025-12-17', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(37, 3, 'Eduardo Ramírez Luna', '55-7890-1234', 'edu.ramirez@empresa.com', 'Av. Revolución 852, Col. San Ángel, CDMX', 'Gerente de empresa. Pide para eventos de oficina.', 4, '3200.00', '2025-08-14', '2025-12-14', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(38, 3, 'Patricia Jiménez Castro', '55-8901-2345', 'paty.jimenez@hotmail.com', 'Calle Zacatecas 963, Col. Condesa, CDMX', 'Alérgica a las nueces. Siempre verificar ingredientes.', 4, '1980.00', '2025-06-14', '2025-12-03', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(39, 3, 'Miguel Ángel Flores Díaz', '55-9012-3456', 'miguel.flores@icloud.com', 'Av. Patriotismo 741, Col. Escandón, CDMX', 'Chef de profesión. Muy detallista con la presentación.', 3, '1650.00', '2025-10-14', '2025-12-10', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(40, 3, 'Laura Morales Gutiérrez', '55-0123-4567', 'laura.mg@gmail.com', 'Calle Chiapas 258, Col. Roma Norte, CDMX', 'Organiza fiestas infantiles. Le gustan los pasteles coloridos.', 5, '2400.00', '2025-04-14', '2025-12-24', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(41, 3, 'Diana Velázquez Ortiz', '55-1122-3344', 'diana.vo@gmail.com', 'Av. Coyoacán 456, Col. Del Valle Centro, CDMX', 'Primera vez que ordena. Llegó por recomendación de Ana Hernández.', 1, '520.00', '2025-12-31', '2025-12-31', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(42, 3, 'Alejandro Reyes Núñez', '55-2233-4455', 'alex.reyes@proton.me', 'Calle Sonora 789, Col. Hipódromo Condesa, CDMX', 'Nuevo cliente. Interesado en pasteles veganos.', 1, '450.00', '2026-01-07', '2026-01-07', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(43, 3, 'Gabriela Ortega Vargas', '55-3344-5566', 'gaby.ortega@outlook.com', 'Av. Cuauhtémoc 1234, Col. Narvarte Poniente, CDMX', NULL, 0, '0.00', NULL, NULL, 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(44, 3, 'Ricardo Aguilar Méndez', '55-4455-6677', 'ricardo.am@gmail.com', 'Calle Aguascalientes 567, Col. Hipódromo, CDMX', 'Pidió cotización para boda.', 0, '0.00', NULL, NULL, 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(45, 3, 'Sofía Castillo Ramos', '55-5566-7788', 'sofia.cr@yahoo.com', 'Av. Álvaro Obregón 890, Col. Roma, CDMX', 'Nuevo contacto de Instagram.', 0, '0.00', NULL, NULL, 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(46, 3, 'Verónica López', '55-6677-8899', NULL, 'Col. Polanco, CDMX', 'Solo dejó teléfono. Prefiere WhatsApp.', 2, '900.00', '2025-11-14', '2025-12-14', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(47, 3, 'Juan Carlos Moreno', '55-7788-9900', 'juanc.moreno@gmail.com', NULL, 'Recoge en tienda.', 0, '0.00', '2025-08-14', '2025-12-17', 1, '2026-01-15 03:50:28', '2026-01-16 04:58:50'),
(48, 3, 'Mariana Delgado', NULL, 'mariana.delgado@empresa.mx', 'Corporativo Reforma, Piso 12, CDMX', 'Asistente de dirección. Hace pedidos por email.', 4, '2200.00', '2025-07-14', '2025-12-31', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(49, 3, 'Eventos Elegantes S.A.', '55-8899-0011', 'contacto@eventoselegantes.mx', 'Av. Santa Fe 100, Col. Santa Fe, CDMX', 'Empresa de eventos. Pedidos grandes con anticipación. Requiere factura.', 8, '15800.00', '2025-01-14', '2026-01-04', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(50, 3, 'Café La Parroquia', '55-9900-1122', 'compras@cafeparroquia.com', 'Calle Puebla 234, Col. Roma, CDMX', 'Cafetería. Pedidos semanales para reventa. Descuento especial 15%.', 1, '480.00', '2024-07-14', '2026-01-16', 1, '2026-01-15 03:50:28', '2026-01-16 05:19:35'),
(51, 3, 'Hotel Boutique Condesa', '55-0011-2233', 'alimentos@hotelboutique.mx', 'Av. Mazatlán 56, Col. Condesa, CDMX', 'Hotel boutique. Pasteles para eventos especiales y servicio a cuartos.', 6, '9200.00', '2025-05-14', '2025-12-31', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(52, 3, 'Claudia Herrera Solís', '55-1234-0000', 'claudia.hs@gmail.com', 'Calle Tabasco 123, Col. Roma Sur, CDMX', 'Cumpleaños de esposo: 22 de agosto. Le gusta red velvet.', 3, '1650.00', '2025-09-14', '2025-12-14', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(53, 3, 'Fernando Navarro', '55-5678-0000', 'fer.navarro@outlook.com', 'Av. División del Norte 1500, Col. Letrán Valle, CDMX', 'Pide para aniversario de bodas cada año (septiembre).', 2, '1100.00', '2025-01-14', '2025-10-14', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(54, 3, 'Isabela Ríos Fuentes', '55-9012-0000', 'isa.rios@icloud.com', 'Calle Campeche 456, Col. Hipódromo, CDMX', 'Mamá de gemelos. Pedidos dobles frecuentes.', 4, '3600.00', '2025-07-14', '2025-12-24', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(55, 3, 'Arturo Mendoza García', '55-3456-0000', 'arturo.mg@empresa.com', 'Corporativo Insurgentes, CDMX', 'Pide para reuniones de trabajo.', 2, '1200.00', '2025-11-14', '2025-12-31', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28'),
(56, 3, 'Mónica Estrada Vázquez', '55-7890-0000', 'moni.estrada@hotmail.com', 'Calle Colima 789, Col. Roma Norte, CDMX', 'Vegetariana. Preguntar por opciones sin huevo.', 2, '980.00', '2025-10-14', '2025-12-14', 1, '2026-01-15 03:50:28', '2026-01-15 03:50:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cloudinary_images`
--

CREATE TABLE `cloudinary_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `public_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factor_conversiones`
--

CREATE TABLE `factor_conversiones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ingrediente_id` bigint(20) UNSIGNED NOT NULL,
  `unidad_destino` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `factor` decimal(10,6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `factor_conversiones`
--

INSERT INTO `factor_conversiones` (`id`, `ingrediente_id`, `unidad_destino`, `factor`, `created_at`, `updated_at`) VALUES
(2, 1, 'kg', '100.000000', '2026-01-13 21:20:33', '2026-01-13 21:20:33'),
(5, 3, 'kg', '1.000000', '2026-01-14 04:07:44', '2026-01-14 04:07:44'),
(7, 5, 'l', '1.000000', '2026-01-15 03:20:11', '2026-01-15 03:20:11'),
(8, 6, 'ml', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(9, 6, 'taza', '4.230000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(10, 7, 'ml', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(11, 7, 'taza', '4.230000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(12, 8, 'g', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(13, 8, 'barra', '4.400000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(14, 8, 'cucharada', '0.014000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(15, 9, 'g', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(16, 9, 'barra', '4.400000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(17, 10, 'g', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(18, 10, 'paquete', '5.000000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(19, 11, 'ml', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(20, 11, 'lata', '2.630000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(21, 12, 'ml', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(22, 12, 'lata', '2.500000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(23, 13, 'g', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(24, 13, 'taza', '4.230000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(25, 14, 'g', '0.001000', '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(26, 14, 'taza', '8.000000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(27, 14, 'cucharada', '0.008000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(30, 16, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(31, 16, 'cucharada', '0.008000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(32, 17, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(33, 17, 'cucharadita', '0.004000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(34, 18, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(35, 18, 'cucharadita', '0.005000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(36, 19, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(37, 19, 'taza', '5.000000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(38, 19, 'cucharada', '0.012500', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(39, 20, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(40, 20, 'taza', '8.000000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(41, 21, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(42, 21, 'taza', '4.500000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(43, 22, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(44, 22, 'cucharada', '0.021000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(45, 23, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(46, 23, 'taza', '4.230000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(47, 24, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(48, 25, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(49, 25, 'onza', '0.028000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(50, 26, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(51, 26, 'onza', '0.028000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(52, 27, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(53, 27, 'onza', '0.028000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(54, 28, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(55, 28, 'cucharada', '0.007000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(56, 28, 'taza', '11.800000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(57, 29, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(58, 29, 'taza', '5.900000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(59, 30, 'docena', '12.000000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(60, 31, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(61, 31, 'cucharadita', '0.005000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(62, 32, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(63, 32, 'cucharadita', '0.005000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(64, 33, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(65, 33, 'cucharada', '0.015000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(66, 34, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(67, 34, 'cucharadita', '0.002000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(68, 35, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(69, 35, 'taza', '4.230000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(70, 36, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(71, 36, 'taza', '6.500000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(72, 37, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(73, 37, 'taza', '6.900000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(74, 38, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(75, 38, 'taza', '8.100000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(76, 39, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(77, 39, 'taza', '8.500000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(78, 40, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(79, 40, 'taza', '11.400000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(80, 41, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(81, 41, 'taza', '11.800000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(82, 42, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(83, 42, 'cucharadita', '0.003000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(84, 43, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(85, 43, 'cucharadita', '0.006000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(86, 44, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(87, 44, 'cucharadita', '0.002000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(88, 45, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(89, 45, 'cucharadita', '0.002000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(90, 46, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(91, 48, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(92, 48, 'cucharada', '0.012000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(93, 49, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(94, 50, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(95, 50, 'sobre', '0.007000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(96, 51, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(97, 51, 'cucharadita', '0.002000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(98, 52, 'ml', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(99, 52, 'taza', '4.230000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(100, 53, 'g', '0.001000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(101, 53, 'cucharadita', '0.003000', '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(126, 65, 'cucharadita', '0.004000', '2026-01-15 03:50:08', '2026-01-15 03:50:08'),
(127, 65, 'g', '0.001000', '2026-01-15 03:50:08', '2026-01-15 03:50:08'),
(196, 15, 'g', '0.001000', '2026-01-15 04:55:56', '2026-01-15 04:55:56'),
(199, 102, 'kg', '1.000000', '2026-01-16 04:56:34', '2026-01-16 04:56:34'),
(201, 103, 'g', '1.000000', '2026-01-19 07:23:53', '2026-01-19 07:23:53'),
(204, 62, 'cucharada', '0.008000', '2026-01-19 07:26:34', '2026-01-19 07:26:34'),
(205, 62, 'g', '0.001000', '2026-01-19 07:26:34', '2026-01-19 07:26:34'),
(300, 54, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(301, 54, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(302, 55, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(303, 55, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(304, 56, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(305, 56, 'barra', '4.400000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(306, 56, 'cucharada', '0.014000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(307, 57, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(308, 57, 'barra', '4.400000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(309, 58, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(310, 58, 'paquete', '5.000000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(311, 59, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(312, 59, 'lata', '2.630000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(313, 60, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(314, 60, 'lata', '2.500000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(315, 61, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(316, 61, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(317, 2, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(318, 2, 'taza', '8.000000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(319, 2, 'cucharada', '0.008000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(320, 63, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(321, 63, 'taza', '10.500000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(322, 64, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(323, 64, 'cucharada', '0.008000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(324, 4, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(325, 4, 'cucharadita', '0.004000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(326, 66, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(327, 66, 'cucharadita', '0.005000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(328, 67, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(329, 67, 'taza', '5.000000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(330, 67, 'cucharada', '0.012500', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(331, 68, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(332, 68, 'taza', '8.000000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(333, 69, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(334, 69, 'taza', '4.500000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(335, 70, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(336, 70, 'cucharada', '0.021000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(337, 71, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(338, 71, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(339, 72, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(340, 73, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(341, 73, 'onza', '0.028000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(342, 74, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(343, 74, 'onza', '0.028000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(344, 75, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(345, 75, 'onza', '0.028000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(346, 76, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(347, 76, 'cucharada', '0.007000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(348, 76, 'taza', '11.800000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(349, 77, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(350, 77, 'taza', '5.900000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(351, 78, 'docena', '12.000000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(352, 79, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(353, 79, 'cucharadita', '0.005000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(354, 80, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(355, 80, 'cucharadita', '0.005000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(356, 81, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(357, 81, 'cucharada', '0.015000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(358, 82, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(359, 82, 'cucharadita', '0.002000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(360, 83, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(361, 83, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(362, 84, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(363, 84, 'taza', '6.500000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(364, 85, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(365, 85, 'taza', '6.900000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(366, 86, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(367, 86, 'taza', '8.100000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(368, 87, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(369, 87, 'taza', '8.500000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(370, 88, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(371, 88, 'taza', '11.400000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(372, 89, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(373, 89, 'taza', '11.800000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(374, 90, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(375, 90, 'cucharadita', '0.003000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(376, 91, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(377, 91, 'cucharadita', '0.006000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(378, 92, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(379, 92, 'cucharadita', '0.002000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(380, 93, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(381, 93, 'cucharadita', '0.002000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(382, 94, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(383, 96, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(384, 96, 'cucharada', '0.012000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(385, 97, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(386, 98, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(387, 98, 'sobre', '0.007000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(388, 99, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(389, 99, 'cucharadita', '0.002000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(390, 100, 'ml', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(391, 100, 'taza', '4.230000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(392, 101, 'g', '0.001000', '2026-01-19 07:48:53', '2026-01-19 07:48:53'),
(393, 101, 'cucharadita', '0.003000', '2026-01-19 07:48:53', '2026-01-19 07:48:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos_fijos`
--

CREATE TABLE `gastos_fijos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'servicio',
  `monto` decimal(10,2) NOT NULL,
  `mes` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gastos_fijos`
--

INSERT INTO `gastos_fijos` (`id`, `user_id`, `nombre`, `tipo`, `monto`, `mes`, `anio`, `notas`, `activo`, `created_at`, `updated_at`) VALUES
(2, 3, 'Agua', 'servicio', '150000.00', 1, 2026, 'Agua', 1, '2026-01-19 07:01:19', '2026-01-19 07:01:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingredientes`
--

CREATE TABLE `ingredientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `costo_base` decimal(10,2) NOT NULL,
  `unidad_base` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` decimal(10,2) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_eliminacion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ingredientes`
--

INSERT INTO `ingredientes` (`id`, `user_id`, `nombre`, `costo_base`, `unidad_base`, `categoria`, `descripcion`, `stock`, `activo`, `fecha_eliminacion`, `created_at`, `updated_at`) VALUES
(1, 3, 'Chocolate', '2000000.00', 'kg', 'Harinas', 'aaa', '12.00', 1, NULL, '2026-01-13 21:19:44', '2026-01-13 21:20:33'),
(2, 3, 'Harina de trigo', '3500.00', 'kg', 'Harinas', 'Harina de trigo todo uso', '20.00', 1, NULL, '2026-01-14 03:41:00', '2026-01-19 07:48:53'),
(3, 3, 'Lluvia de Chocolate', '100000.00', 'kg', 'Azúcares', NULL, '10.00', 1, NULL, '2026-01-14 04:07:44', '2026-01-14 04:07:44'),
(4, 3, 'Polvo para hornear', '15000.00', 'kg', 'Harinas', 'Polvo para hornear Royal o similar', '1.00', 1, NULL, '2026-01-15 01:53:53', '2026-01-19 07:48:53'),
(5, 3, 'Crema batida', '1000000.00', 'l', 'Lácteos', 'Marca Rich', '100.00', 1, NULL, '2026-01-15 03:20:11', '2026-01-15 03:20:11'),
(6, 1, 'Leche entera', '28.00', 'l', 'Lácteos', 'Leche entera pasteurizada', '10.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(7, 1, 'Crema para batir', '65.00', 'l', 'Lácteos', 'Crema con 35% de grasa para batir', '5.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(8, 1, 'Mantequilla sin sal', '180.00', 'kg', 'Lácteos', 'Mantequilla sin sal para repostería', '3.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(9, 1, 'Mantequilla con sal', '175.00', 'kg', 'Lácteos', 'Mantequilla con sal', '2.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(10, 1, 'Queso crema', '95.00', 'kg', 'Lácteos', 'Queso crema Philadelphia o similar', '2.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(11, 1, 'Leche condensada', '45.00', 'l', 'Lácteos', 'Leche condensada azucarada', '6.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(12, 1, 'Leche evaporada', '38.00', 'l', 'Lácteos', 'Leche evaporada Carnation o similar', '4.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(13, 1, 'Yogurt natural', '35.00', 'kg', 'Lácteos', 'Yogurt natural sin azúcar', '2.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(14, 1, 'Harina de trigo', '22.00', 'kg', 'Harinas', 'Harina de trigo todo uso', '20.00', 1, NULL, '2026-01-15 03:34:22', '2026-01-15 03:34:22'),
(15, 1, 'Harina de almendra', '280.00', 'kg', 'Harinas', 'Harina de almendra fina para macarons', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(16, 1, 'Maicena (fécula de maíz)', '45.00', 'kg', 'Harinas', 'Fécula de maíz para espesar', '3.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(17, 1, 'Polvo para hornear', '85.00', 'kg', 'Harinas', 'Polvo para hornear Royal o similar', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(18, 1, 'Bicarbonato de sodio', '65.00', 'kg', 'Harinas', 'Bicarbonato de sodio para repostería', '0.50', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(19, 1, 'Azúcar blanca', '28.00', 'kg', 'Azúcares', 'Azúcar refinada blanca', '15.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(20, 1, 'Azúcar glass (pulverizada)', '45.00', 'kg', 'Azúcares', 'Azúcar pulverizada para glasés y decoración', '5.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(21, 1, 'Azúcar morena', '35.00', 'kg', 'Azúcares', 'Azúcar morena o mascabado', '3.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(22, 1, 'Miel de abeja', '180.00', 'kg', 'Azúcares', 'Miel de abeja pura', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(23, 1, 'Jarabe de maíz (Karo)', '75.00', 'l', 'Azúcares', 'Jarabe de maíz para caramelos y decoraciones', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(24, 1, 'Glucosa líquida', '95.00', 'kg', 'Azúcares', 'Glucosa líquida para fondant y caramelo', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(25, 1, 'Chocolate semi-amargo', '220.00', 'kg', 'Chocolates', 'Chocolate cobertura 60% cacao', '3.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(26, 1, 'Chocolate blanco', '195.00', 'kg', 'Chocolates', 'Chocolate blanco cobertura', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(27, 1, 'Chocolate con leche', '185.00', 'kg', 'Chocolates', 'Chocolate con leche cobertura', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(28, 1, 'Cocoa en polvo', '145.00', 'kg', 'Chocolates', 'Cocoa en polvo sin azúcar', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(29, 1, 'Chispas de chocolate', '165.00', 'kg', 'Chocolates', 'Chispas de chocolate semi-amargo', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(30, 1, 'Huevo entero', '4.50', 'unidad', 'Otros', 'Huevo grande (60g aprox)', '60.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(31, 1, 'Extracto de vainilla', '350.00', 'l', 'Especias', 'Extracto puro de vainilla', '0.50', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(32, 1, 'Esencia de vainilla', '85.00', 'l', 'Especias', 'Esencia artificial de vainilla', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(33, 1, 'Limón (jugo)', '45.00', 'l', 'Frutas', 'Jugo de limón fresco', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(34, 1, 'Ralladura de limón', '120.00', 'kg', 'Frutas', 'Ralladura de cáscara de limón', '0.20', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(35, 1, 'Naranja (jugo)', '35.00', 'l', 'Frutas', 'Jugo de naranja fresco', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(36, 1, 'Fresas frescas', '85.00', 'kg', 'Frutas', 'Fresas frescas para decoración', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(37, 1, 'Arándanos frescos', '180.00', 'kg', 'Frutas', 'Arándanos frescos', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(38, 1, 'Frambuesas frescas', '220.00', 'kg', 'Frutas', 'Frambuesas frescas', '0.50', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(39, 1, 'Nuez picada', '320.00', 'kg', 'Otros', 'Nuez de castilla picada', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(40, 1, 'Almendras fileteadas', '280.00', 'kg', 'Otros', 'Almendras fileteadas para decoración', '0.50', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(41, 1, 'Coco rallado', '95.00', 'kg', 'Otros', 'Coco rallado deshidratado', '1.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(42, 1, 'Canela en polvo', '180.00', 'kg', 'Especias', 'Canela molida', '0.30', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(43, 1, 'Sal fina', '15.00', 'kg', 'Especias', 'Sal de mesa refinada', '2.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(44, 1, 'Nuez moscada', '450.00', 'kg', 'Especias', 'Nuez moscada molida', '0.10', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(45, 1, 'Jengibre en polvo', '220.00', 'kg', 'Especias', 'Jengibre molido seco', '0.20', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(46, 1, 'Fondant blanco', '120.00', 'kg', 'Otros', 'Fondant blanco para cubrir pasteles', '3.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(47, 1, 'Colorante vegetal (gel)', '85.00', 'unidad', 'Otros', 'Colorante en gel para repostería (28g)', '10.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(48, 1, 'Sprinkles / Chispitas', '95.00', 'kg', 'Otros', 'Chispitas de colores para decorar', '0.50', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(49, 1, 'Perlas de azúcar', '150.00', 'kg', 'Otros', 'Perlas comestibles para decoración', '0.30', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(50, 1, 'Gelatina sin sabor', '280.00', 'kg', 'Otros', 'Gelatina sin sabor en polvo', '0.20', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(51, 1, 'Café instantáneo', '180.00', 'kg', 'Otros', 'Café soluble para sabor', '0.30', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(52, 1, 'Aceite vegetal', '45.00', 'l', 'Otros', 'Aceite vegetal neutro para repostería', '3.00', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(53, 1, 'Crémor tártaro', '320.00', 'kg', 'Otros', 'Crémor tártaro para merengues', '0.10', 1, NULL, '2026-01-15 03:34:23', '2026-01-15 03:34:23'),
(54, 3, 'Leche entera', '3800.00', 'l', 'Lácteos', 'Leche entera pasteurizada', '10.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(55, 3, 'Crema para batir', '14000.00', 'l', 'Lácteos', 'Crema con 35% de grasa para batir', '5.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(56, 3, 'Mantequilla sin sal', '28000.00', 'kg', 'Lácteos', 'Mantequilla sin sal para repostería', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(57, 3, 'Mantequilla con sal', '26000.00', 'kg', 'Lácteos', 'Mantequilla con sal', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(58, 3, 'Queso crema', '22000.00', 'kg', 'Lácteos', 'Queso crema Philadelphia o similar', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(59, 3, 'Leche condensada', '9500.00', 'l', 'Lácteos', 'Leche condensada azucarada', '6.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(60, 3, 'Leche evaporada', '8000.00', 'l', 'Lácteos', 'Leche evaporada Carnation o similar', '4.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(61, 3, 'Yogurt natural', '9000.00', 'kg', 'Lácteos', 'Yogurt natural sin azúcar', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(62, 3, 'Harina de trigo', '200.00', 'kg', 'Harinas', 'Harina de trigo todo uso', '20.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:26:34'),
(63, 3, 'Harina de almendra', '48000.00', 'kg', 'Harinas', 'Harina de almendra fina para macarons', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(64, 3, 'Maicena (fécula de maíz)', '6000.00', 'kg', 'Harinas', 'Fécula de maíz para espesar', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(65, 3, 'Polvo para hornear', '85.00', 'kg', 'Harinas', 'Polvo para hornear Royal o similar', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-15 03:50:08'),
(66, 3, 'Bicarbonato de sodio', '12000.00', 'kg', 'Harinas', 'Bicarbonato de sodio para repostería', '0.50', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(67, 3, 'Azúcar blanca', '3200.00', 'kg', 'Azúcares', 'Azúcar refinada blanca', '15.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(68, 3, 'Azúcar glass (pulverizada)', '8000.00', 'kg', 'Azúcares', 'Azúcar pulverizada para glasés y decoración', '5.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(69, 3, 'Azúcar morena', '4500.00', 'kg', 'Azúcares', 'Azúcar morena o mascabado', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(70, 3, 'Miel de abeja', '28000.00', 'kg', 'Azúcares', 'Miel de abeja pura', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(71, 3, 'Jarabe de maíz (Karo)', '14000.00', 'l', 'Azúcares', 'Jarabe de maíz para caramelos y decoraciones', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(72, 3, 'Glucosa líquida', '16000.00', 'kg', 'Azúcares', 'Glucosa líquida para fondant y caramelo', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(73, 3, 'Chocolate semi-amargo', '35000.00', 'kg', 'Chocolates', 'Chocolate cobertura 60% cacao', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(74, 3, 'Chocolate blanco', '32000.00', 'kg', 'Chocolates', 'Chocolate blanco cobertura', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(75, 3, 'Chocolate con leche', '30000.00', 'kg', 'Chocolates', 'Chocolate con leche cobertura', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(76, 3, 'Cocoa en polvo', '24000.00', 'kg', 'Chocolates', 'Cocoa en polvo sin azúcar', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(77, 3, 'Chispas de chocolate', '28000.00', 'kg', 'Chocolates', 'Chispas de chocolate semi-amargo', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(78, 3, 'Huevo entero', '550.00', 'unidad', 'Otros', 'Huevo grande (60g aprox)', '60.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(79, 3, 'Extracto de vainilla', '60000.00', 'l', 'Especias', 'Extracto puro de vainilla', '0.50', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(80, 3, 'Esencia de vainilla', '15000.00', 'l', 'Especias', 'Esencia artificial de vainilla', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(81, 3, 'Limón (jugo)', '6000.00', 'l', 'Frutas', 'Jugo de limón fresco', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(82, 3, 'Ralladura de limón', '18000.00', 'kg', 'Frutas', 'Ralladura de cáscara de limón', '0.20', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(83, 3, 'Naranja (jugo)', '5000.00', 'l', 'Frutas', 'Jugo de naranja fresco', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(84, 3, 'Fresas frescas', '8000.00', 'kg', 'Frutas', 'Fresas frescas para decoración', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(85, 3, 'Arándanos frescos', '28000.00', 'kg', 'Frutas', 'Arándanos frescos', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(86, 3, 'Frambuesas frescas', '35000.00', 'kg', 'Frutas', 'Frambuesas frescas', '0.50', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(87, 3, 'Nuez picada', '55000.00', 'kg', 'Otros', 'Nuez de castilla picada', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(88, 3, 'Almendras fileteadas', '48000.00', 'kg', 'Otros', 'Almendras fileteadas para decoración', '0.50', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(89, 3, 'Coco rallado', '14000.00', 'kg', 'Otros', 'Coco rallado deshidratado', '1.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(90, 3, 'Canela en polvo', '32000.00', 'kg', 'Especias', 'Canela molida', '0.30', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(91, 3, 'Sal fina', '2000.00', 'kg', 'Especias', 'Sal de mesa refinada', '2.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(92, 3, 'Nuez moscada', '70000.00', 'kg', 'Especias', 'Nuez moscada molida', '0.10', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(93, 3, 'Jengibre en polvo', '35000.00', 'kg', 'Especias', 'Jengibre molido seco', '0.20', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(94, 3, 'Fondant blanco', '18000.00', 'kg', 'Otros', 'Fondant blanco para cubrir pasteles', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(95, 3, 'Colorante vegetal (gel)', '12000.00', 'unidad', 'Otros', 'Colorante en gel para repostería (28g)', '10.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(96, 3, 'Sprinkles / Chispitas', '16000.00', 'kg', 'Otros', 'Chispitas de colores para decorar', '0.50', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(97, 3, 'Perlas de azúcar', '22000.00', 'kg', 'Otros', 'Perlas comestibles para decoración', '0.30', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(98, 3, 'Gelatina sin sabor', '42000.00', 'kg', 'Otros', 'Gelatina sin sabor en polvo', '0.20', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(99, 3, 'Café instantáneo', '30000.00', 'kg', 'Otros', 'Café soluble para sabor', '0.30', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(100, 3, 'Aceite vegetal', '7000.00', 'l', 'Otros', 'Aceite vegetal neutro para repostería', '3.00', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(101, 3, 'Crémor tártaro', '50000.00', 'kg', 'Otros', 'Crémor tártaro para merengues', '0.10', 1, NULL, '2026-01-15 03:50:08', '2026-01-19 07:48:53'),
(102, 3, 'Chocolate Amargo', '10000.00', 'kg', 'Chocolates', 'Amargo al 40%', '100.00', 1, NULL, '2026-01-16 04:56:34', '2026-01-16 04:56:34'),
(103, 3, 'Chocolate Blanco', '2000.00', 'g', 'Chocolates', 'Chocolate blanco Galak al 100%', '100.00', 1, NULL, '2026-01-16 04:57:04', '2026-01-19 07:23:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales`
--

CREATE TABLE `materiales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `costo` decimal(15,2) NOT NULL,
  `unidad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unidad',
  `categoria` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `materiales`
--

INSERT INTO `materiales` (`id`, `user_id`, `nombre`, `descripcion`, `costo`, `unidad`, `categoria`, `stock`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 'Caja para torta 20cm', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(2, 1, 'Caja para torta 25cm', NULL, '4500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(3, 1, 'Caja para torta 30cm', NULL, '5500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(4, 1, 'Caja para cupcakes x6', NULL, '2500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(5, 1, 'Caja para cupcakes x12', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(6, 1, 'Bolsa celofán pequeña', NULL, '300.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(7, 1, 'Bolsa celofán mediana', NULL, '500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(8, 1, 'Contenedor plástico 500ml', NULL, '800.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(9, 1, 'Contenedor plástico 1000ml', NULL, '1200.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(10, 1, 'Vela número (0-9)', NULL, '2000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(11, 1, 'Velas de cumpleaños x12', NULL, '1500.00', 'paquete', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(12, 1, 'Vela mágica', NULL, '3000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(13, 1, 'Topper Happy Birthday', NULL, '3500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(14, 1, 'Topper personalizado', NULL, '8000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(15, 1, 'Cinta satinada 1cm x metro', NULL, '500.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(16, 1, 'Cinta organza 2cm x metro', NULL, '800.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(17, 1, 'Flores de azúcar', NULL, '2500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(18, 1, 'Sprinkles decorativos 50g', NULL, '4000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(19, 1, 'Tarjeta de presentación', NULL, '500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(20, 1, 'Tarjeta de dedicatoria', NULL, '1000.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(21, 1, 'Etiqueta adhesiva', NULL, '300.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(22, 1, 'Sticker de marca', NULL, '200.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(23, 1, 'Recetario mini', NULL, '1500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(24, 1, 'Base para torta 20cm', NULL, '2000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(25, 1, 'Base para torta 25cm', NULL, '2500.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(26, 1, 'Base para torta 30cm', NULL, '3000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(27, 1, 'Plato desechable', NULL, '150.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(28, 1, 'Tenedor desechable', NULL, '100.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(29, 1, 'Servilleta de papel x20', NULL, '1000.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(30, 1, 'Palillos para brochetas x50', NULL, '1500.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(31, 1, 'Hielo seco 1kg', NULL, '15000.00', 'unidad', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(32, 1, 'Papel mantequilla rollo', NULL, '8000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(33, 1, 'Film plástico rollo', NULL, '6000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(34, 2, 'Caja para torta 20cm', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(35, 2, 'Caja para torta 25cm', NULL, '4500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(36, 2, 'Caja para torta 30cm', NULL, '5500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(37, 2, 'Caja para cupcakes x6', NULL, '2500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(38, 2, 'Caja para cupcakes x12', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(39, 2, 'Bolsa celofán pequeña', NULL, '300.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(40, 2, 'Bolsa celofán mediana', NULL, '500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(41, 2, 'Contenedor plástico 500ml', NULL, '800.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(42, 2, 'Contenedor plástico 1000ml', NULL, '1200.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(43, 2, 'Vela número (0-9)', NULL, '2000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(44, 2, 'Velas de cumpleaños x12', NULL, '1500.00', 'paquete', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(45, 2, 'Vela mágica', NULL, '3000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(46, 2, 'Topper Happy Birthday', NULL, '3500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(47, 2, 'Topper personalizado', NULL, '8000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(48, 2, 'Cinta satinada 1cm x metro', NULL, '500.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(49, 2, 'Cinta organza 2cm x metro', NULL, '800.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(50, 2, 'Flores de azúcar', NULL, '2500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(51, 2, 'Sprinkles decorativos 50g', NULL, '4000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(52, 2, 'Tarjeta de presentación', NULL, '500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(53, 2, 'Tarjeta de dedicatoria', NULL, '1000.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(54, 2, 'Etiqueta adhesiva', NULL, '300.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(55, 2, 'Sticker de marca', NULL, '200.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(56, 2, 'Recetario mini', NULL, '1500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(57, 2, 'Base para torta 20cm', NULL, '2000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(58, 2, 'Base para torta 25cm', NULL, '2500.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(59, 2, 'Base para torta 30cm', NULL, '3000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(60, 2, 'Plato desechable', NULL, '150.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(61, 2, 'Tenedor desechable', NULL, '100.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(62, 2, 'Servilleta de papel x20', NULL, '1000.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(63, 2, 'Palillos para brochetas x50', NULL, '1500.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(64, 2, 'Hielo seco 1kg', NULL, '15000.00', 'unidad', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(65, 2, 'Papel mantequilla rollo', NULL, '8000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(66, 2, 'Film plástico rollo', NULL, '6000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(67, 3, 'Caja para torta 20cm', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(68, 3, 'Caja para torta 25cm', NULL, '4500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(69, 3, 'Caja para torta 30cm', NULL, '5500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(70, 3, 'Caja para cupcakes x6', NULL, '2500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(71, 3, 'Caja para cupcakes x12', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(72, 3, 'Bolsa celofán pequeña', NULL, '300.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(73, 3, 'Bolsa celofán mediana', NULL, '500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(74, 3, 'Contenedor plástico 500ml', NULL, '800.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(75, 3, 'Contenedor plástico 1000ml', NULL, '1200.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(76, 3, 'Vela número (0-9)', NULL, '2000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(77, 3, 'Velas de cumpleaños x12', NULL, '1500.00', 'paquete', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(78, 3, 'Vela mágica', NULL, '3000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(79, 3, 'Topper Happy Birthday', NULL, '3500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(80, 3, 'Topper personalizado', NULL, '8000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(81, 3, 'Cinta satinada 1cm x metro', NULL, '500.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(82, 3, 'Cinta organza 2cm x metro', NULL, '800.00', 'metro', 'Decoración', 0, 0, '2026-01-19 08:01:07', '2026-01-19 08:14:58'),
(83, 3, 'Flores de azúcar', NULL, '2500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(84, 3, 'Sprinkles decorativos 50g', NULL, '4000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(85, 3, 'Tarjeta de presentación', NULL, '500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(86, 3, 'Tarjeta de dedicatoria', NULL, '1000.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(87, 3, 'Etiqueta adhesiva', NULL, '300.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(88, 3, 'Sticker de marca', NULL, '200.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(89, 3, 'Recetario mini', NULL, '1500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(90, 3, 'Base para torta 20cm', NULL, '2000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(91, 3, 'Base para torta 25cm', NULL, '2500.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(92, 3, 'Base para torta 30cm', NULL, '3000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(93, 3, 'Plato desechable', NULL, '150.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(94, 3, 'Tenedor desechable', NULL, '100.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(95, 3, 'Servilleta de papel x20', NULL, '1000.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(96, 3, 'Palillos para brochetas x50', NULL, '1500.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(97, 3, 'Hielo seco 1kg', NULL, '15000.00', 'unidad', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(98, 3, 'Papel mantequilla rollo', NULL, '8000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(99, 3, 'Film plástico rollo', NULL, '6000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(100, 4, 'Caja para torta 20cm', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(101, 4, 'Caja para torta 25cm', NULL, '4500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(102, 4, 'Caja para torta 30cm', NULL, '5500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(103, 4, 'Caja para cupcakes x6', NULL, '2500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(104, 4, 'Caja para cupcakes x12', NULL, '3500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(105, 4, 'Bolsa celofán pequeña', NULL, '300.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(106, 4, 'Bolsa celofán mediana', NULL, '500.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(107, 4, 'Contenedor plástico 500ml', NULL, '800.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(108, 4, 'Contenedor plástico 1000ml', NULL, '1200.00', 'unidad', 'Empaques', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(109, 4, 'Vela número (0-9)', NULL, '2000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(110, 4, 'Velas de cumpleaños x12', NULL, '1500.00', 'paquete', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(111, 4, 'Vela mágica', NULL, '3000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(112, 4, 'Topper Happy Birthday', NULL, '3500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(113, 4, 'Topper personalizado', NULL, '8000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(114, 4, 'Cinta satinada 1cm x metro', NULL, '500.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(115, 4, 'Cinta organza 2cm x metro', NULL, '800.00', 'metro', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(116, 4, 'Flores de azúcar', NULL, '2500.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(117, 4, 'Sprinkles decorativos 50g', NULL, '4000.00', 'unidad', 'Decoración', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(118, 4, 'Tarjeta de presentación', NULL, '500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(119, 4, 'Tarjeta de dedicatoria', NULL, '1000.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(120, 4, 'Etiqueta adhesiva', NULL, '300.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(121, 4, 'Sticker de marca', NULL, '200.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(122, 4, 'Recetario mini', NULL, '1500.00', 'unidad', 'Papelería', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(123, 4, 'Base para torta 20cm', NULL, '2000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(124, 4, 'Base para torta 25cm', NULL, '2500.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(125, 4, 'Base para torta 30cm', NULL, '3000.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(126, 4, 'Plato desechable', NULL, '150.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(127, 4, 'Tenedor desechable', NULL, '100.00', 'unidad', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(128, 4, 'Servilleta de papel x20', NULL, '1000.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(129, 4, 'Palillos para brochetas x50', NULL, '1500.00', 'paquete', 'Utensilios', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(130, 4, 'Hielo seco 1kg', NULL, '15000.00', 'unidad', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(131, 4, 'Papel mantequilla rollo', NULL, '8000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07'),
(132, 4, 'Film plástico rollo', NULL, '6000.00', 'rollo', 'Otros', 0, 1, '2026-01-19 08:01:07', '2026-01-19 08:01:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `material_receta`
--

CREATE TABLE `material_receta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receta_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT 1.00,
  `costo_unitario` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `material_receta`
--

INSERT INTO `material_receta` (`id`, `receta_id`, `material_id`, `cantidad`, `costo_unitario`, `created_at`, `updated_at`) VALUES
(1, 24, 81, '1.00', '500.00', '2026-01-19 08:15:27', '2026-01-19 08:15:27'),
(2, 24, 69, '1.00', '5500.00', '2026-01-19 08:15:27', '2026-01-19 08:15:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2024_01_01_000001_create_users_table', 1),
(3, '2024_01_01_000002_create_ingredientes_table', 1),
(4, '2024_01_01_000003_create_factor_conversiones_table', 1),
(5, '2024_01_01_000004_create_recetas_table', 1),
(6, '2024_01_01_000005_create_receta_ingrediente_table', 1),
(7, '2024_01_01_000006_create_receta_pasos_table', 1),
(8, '2024_01_01_000007_create_presupuestos_table', 1),
(9, '2024_01_01_000008_create_presupuesto_items_table', 1),
(10, '2024_01_01_000009_create_ventas_table', 1),
(11, '2024_01_01_000010_create_venta_items_table', 1),
(12, '2024_01_01_000011_create_cloudinary_images_table', 1),
(13, '2026_01_13_162100_modify_margen_ganancia_column', 2),
(14, '2026_01_13_222859_add_avatar_to_users_table', 3),
(15, '2024_01_15_000001_create_clientes_table', 4),
(16, '2024_01_15_000002_add_cliente_id_to_presupuestos_table', 4),
(17, '2026_01_14_162614_add_tour_completado_to_users_table', 4),
(18, '2024_01_15_000003_add_cliente_id_to_ventas_table', 5),
(19, '2026_01_16_001947_add_numero_to_presupuestos_table', 6),
(20, '2026_01_18_001000_create_gastos_fijos_table', 7),
(21, '2026_01_18_200000_add_margen_objetivo_to_recetas_table', 8),
(22, '2026_01_19_023600_increase_decimal_precision_in_recetas', 9),
(23, '2026_01_19_030000_create_materiales_table', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuestos`
--

CREATE TABLE `presupuestos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero` int(10) UNSIGNED DEFAULT NULL,
  `numero_pedido_cliente` int(10) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cliente_nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cliente_telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_direccion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_evento` date DEFAULT NULL,
  `fecha_entrega` date NOT NULL,
  `estado` enum('pendiente','aprobado','rechazado','completado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `impuesto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notas` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_eliminacion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presupuestos`
--

INSERT INTO `presupuestos` (`id`, `numero`, `numero_pedido_cliente`, `user_id`, `cliente_id`, `cliente_nombre`, `cliente_telefono`, `cliente_email`, `cliente_direccion`, `fecha_evento`, `fecha_entrega`, `estado`, `subtotal`, `impuesto`, `descuento`, `total`, `notas`, `activo`, `fecha_eliminacion`, `created_at`, `updated_at`) VALUES
(2, NULL, NULL, 3, NULL, 'Pepe', '3016070088', 'armandozabala@gmail.com', 'Calle 95 #71-45 Parque Central de Pontevedra Torre 4 Apto 502', '2026-01-17', '2026-01-14', 'aprobado', '50000.00', '0.00', '0.00', '50000.00', 'Torta', 1, NULL, '2026-01-14 00:13:21', '2026-01-14 21:50:54'),
(4, NULL, NULL, 3, 1, 'Ecca', '30000000', 'ecca@gmail.com', 'Calle 95', '2026-01-18', '2026-01-16', 'aprobado', '1030.00', '0.00', '0.00', '1030.00', 'Entregar', 1, NULL, '2026-01-15 00:37:11', '2026-01-16 20:18:34'),
(6, NULL, NULL, 3, 4, 'Carlota Perez', '3000202', 'carlos@gmail.com', 'Calle 45 #45-66', '2026-01-16', '2026-01-14', 'pendiente', '40000.00', '0.00', '0.00', '40000.00', 'Con todo el corazon', 1, NULL, '2026-01-15 01:52:11', '2026-01-15 01:52:11'),
(7, NULL, NULL, 3, 4, 'Carlota Maria', '3000202', 'carlos@gmail.com', 'Calle 45 #45-66', '2026-01-17', '2026-01-14', 'pendiente', '10000000.00', '0.00', '0.00', '10000000.00', '1 Torta 2 pisos', 1, NULL, '2026-01-15 03:24:49', '2026-01-15 03:24:49'),
(8, NULL, NULL, 1, 15, 'Diana Velázquez Ortiz', '55-1122-3344', 'diana.vo@gmail.com', 'Av. Coyoacán 456, Col. Del Valle Centro, CDMX', '2026-01-17', '2026-01-15', 'aprobado', '580.00', '0.00', '0.00', '580.00', 'Tiramiso', 1, NULL, '2026-01-15 04:06:36', '2026-01-15 04:06:48'),
(9, NULL, NULL, 1, 17, 'Gabriela Ortega Vargas', '55-3344-5566', 'gaby.ortega@outlook.com', 'Av. Cuauhtémoc 1234, Col. Narvarte Poniente, CDMX', '2026-01-18', '2026-01-14', 'aprobado', '380.00', '0.00', '0.00', '380.00', NULL, 1, NULL, '2026-01-15 04:07:17', '2026-01-15 04:07:23'),
(10, NULL, NULL, 1, 20, 'Verónica López', '55-6677-8899', NULL, 'Col. Polanco, CDMX', '2026-01-18', '2026-01-15', 'pendiente', '450.00', '0.00', '0.00', '450.00', 'Pastel', 1, NULL, '2026-01-15 04:08:41', '2026-01-15 04:08:41'),
(11, NULL, NULL, 1, 19, 'Sofía Castillo Ramos', '55-5566-7788', 'sofia.cr@yahoo.com', 'Av. Álvaro Obregón 890, Col. Roma, CDMX', '2026-01-17', '2026-01-14', 'aprobado', '100780.00', '0.00', '0.00', '100780.00', 'Pedido para fiesta', 1, NULL, '2026-01-15 04:58:52', '2026-01-15 04:58:56'),
(12, NULL, NULL, 1, 5, 'María García López', '55-1234-5678', 'maria.garcia@gmail.com', 'Av. Reforma 123, Col. Juárez, CDMX', '2026-01-18', '2026-01-14', 'aprobado', '480.00', '0.00', '0.00', '480.00', NULL, 1, NULL, '2026-01-15 05:20:09', '2026-01-15 05:20:11'),
(13, NULL, NULL, 3, 47, 'Juan Carlos Moreno', '55-7788-9900', 'juanc.moreno@gmail.com', NULL, '2026-01-17', '2026-01-17', 'aprobado', '10000000.00', '0.00', '0.00', '10000000.00', 'Entrega inmediata', 1, NULL, '2026-01-16 04:58:50', '2026-01-16 04:58:52'),
(14, NULL, NULL, 3, 32, 'Ana Sofía Hernández', '55-2345-6789', 'ana.hernandez@hotmail.com', 'Calle Durango 456, Col. Roma Norte, CDMX', '2026-01-17', '2026-01-16', 'aprobado', '490.00', '0.00', '0.00', '490.00', NULL, 1, NULL, '2026-01-16 05:18:30', '2026-01-16 05:18:31'),
(15, NULL, NULL, 3, 50, 'Café La Parroquia', '55-9900-1122', 'compras@cafeparroquia.com', 'Calle Puebla 234, Col. Roma, CDMX', '2026-01-17', '2026-01-16', 'aprobado', '480.00', '0.00', '0.00', '480.00', NULL, 1, NULL, '2026-01-16 05:19:32', '2026-01-16 05:19:33'),
(16, NULL, NULL, 3, 34, 'Carmen Rodríguez Vega', '55-4567-8901', 'carmen.rv@gmail.com', 'Calle Ámsterdam 321, Col. Hipódromo, CDMX', '2026-01-17', '2026-01-16', 'aprobado', '490.00', '0.00', '0.00', '490.00', NULL, 1, NULL, '2026-01-16 05:20:22', '2026-01-16 05:20:23'),
(17, 1, 1, 3, 2, 'Driabna', '453535234', 'armandozabala@gmail.com', 'calle 95', '2026-01-21', '2026-01-19', 'aprobado', '380.00', '0.00', '0.00', '380.00', 'para el martes', 1, NULL, '2026-01-19 06:42:02', '2026-01-19 06:42:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto_items`
--

CREATE TABLE `presupuesto_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `presupuesto_id` bigint(20) UNSIGNED NOT NULL,
  `receta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presupuesto_items`
--

INSERT INTO `presupuesto_items` (`id`, `presupuesto_id`, `receta_id`, `nombre`, `descripcion`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Torta de Zanahoria', 'aaaa', 1, '50000.00', '50000.00', '2026-01-14 00:13:21', '2026-01-14 00:13:21'),
(5, 6, 2, 'Torta 3 Leches Full', 'Torta', 1, '40000.00', '40000.00', '2026-01-15 01:52:11', '2026-01-15 01:52:11'),
(6, 6, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-15 01:52:11', '2026-01-15 01:52:11'),
(7, 7, 3, 'Torta Choco Crema', 'Torta full de chocolate', 1, '10000000.00', '10000000.00', '2026-01-15 03:24:49', '2026-01-15 03:24:49'),
(8, 7, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-15 03:24:49', '2026-01-15 03:24:49'),
(9, 8, 10, 'Pastel Tiramisú', 'Elegante pastel inspirado en el clásico tiramisú italiano con capas de bizcocho, café y mascarpone.', 1, '580.00', '580.00', '2026-01-15 04:06:36', '2026-01-15 04:06:36'),
(10, 8, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-15 04:06:36', '2026-01-15 04:06:36'),
(11, 9, 12, 'Pastel de Plátano con Nuez', 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.', 1, '380.00', '380.00', '2026-01-15 04:07:17', '2026-01-15 04:07:17'),
(12, 10, 4, 'Pastel de Chocolate Clásico', 'Delicioso pastel de chocolate húmedo con cobertura de ganache. Perfecto para cualquier celebración.', 1, '450.00', '450.00', '2026-01-15 04:08:41', '2026-01-15 04:08:41'),
(13, 11, 13, 'Pastel de Naranja Glaseado', 'Aromático pastel de naranja con un glaseado brillante de naranja. Sabor cítrico irresistible.', 1, '400.00', '400.00', '2026-01-15 04:58:52', '2026-01-15 04:58:52'),
(14, 11, 12, 'Pastel de Plátano con Nuez', 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.', 1, '380.00', '380.00', '2026-01-15 04:58:52', '2026-01-15 04:58:52'),
(15, 11, NULL, 'Alguna mas', 'Otro mas', 1, '100000.00', '100000.00', '2026-01-15 04:58:52', '2026-01-15 04:58:52'),
(16, 12, 6, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', 1, '480.00', '480.00', '2026-01-15 05:20:09', '2026-01-15 05:20:09'),
(17, 13, 3, 'Torta Choco Crema', 'Torta full de chocolate', 1, '10000000.00', '10000000.00', '2026-01-16 04:58:50', '2026-01-16 04:58:50'),
(18, 14, 17, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', 1, '490.00', '490.00', '2026-01-16 05:18:30', '2026-01-16 05:18:30'),
(19, 15, 16, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', 1, '480.00', '480.00', '2026-01-16 05:19:32', '2026-01-16 05:19:32'),
(20, 16, 17, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', 1, '490.00', '490.00', '2026-01-16 05:20:22', '2026-01-16 05:20:22'),
(21, 4, 16, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', 1, '480.00', '480.00', '2026-01-16 20:18:34', '2026-01-16 20:18:34'),
(22, 4, 18, 'Pastel Red Velvet', 'Icónico pastel rojo aterciopelado con betún de queso crema. Un clásico americano.', 1, '550.00', '550.00', '2026-01-16 20:18:34', '2026-01-16 20:18:34'),
(23, 17, 22, 'Pastel de Plátano con Nuez', 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.', 1, '380.00', '380.00', '2026-01-19 06:42:02', '2026-01-19 06:42:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiempo_preparacion` int(11) DEFAULT NULL,
  `tiempo_total` int(11) DEFAULT NULL,
  `rendimiento_cantidad` decimal(10,2) NOT NULL DEFAULT 1.00,
  `rendimiento_unidad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unidad',
  `costo_mano_obra` decimal(10,2) DEFAULT 0.00,
  `costo_servicios` decimal(10,2) DEFAULT 0.00,
  `costo_otros` decimal(10,2) DEFAULT 0.00,
  `costo_total` decimal(10,2) DEFAULT 0.00,
  `precio_venta` decimal(10,2) DEFAULT 0.00,
  `margen_ganancia` decimal(8,4) DEFAULT 0.0000,
  `margen_objetivo` int(11) NOT NULL DEFAULT 30,
  `etiquetas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`etiquetas`)),
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_eliminacion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id`, `user_id`, `nombre`, `descripcion`, `imagen`, `tiempo_preparacion`, `tiempo_total`, `rendimiento_cantidad`, `rendimiento_unidad`, `costo_mano_obra`, `costo_servicios`, `costo_otros`, `costo_total`, `precio_venta`, `margen_ganancia`, `margen_objetivo`, `etiquetas`, `activo`, `fecha_eliminacion`, `created_at`, `updated_at`) VALUES
(1, 3, 'Torta de Zanahoria', 'aaaa', 'recetas/PgM3UXiIfMEnYZ2XM6C0TSJl7nv89Wgkv360fZl3.jpg', 12, 20, '1.00', 'unidad', '100.00', '10.00', '5.00', '2000115.00', '50000.00', '-3900.2300', 30, NULL, 1, NULL, '2026-01-13 21:14:37', '2026-01-15 07:46:28'),
(2, 3, 'Torta 3 Leches Full', 'Torta', '/storage/recetas/torta-3-leches-full.jpg', 30, 60, '1.00', 'unidad', '100.00', '10.00', '29.00', '2000139.00', '40000.00', '-4900.3500', 30, NULL, 0, '2026-01-15 07:38:19', '2026-01-14 03:02:54', '2026-01-15 07:38:19'),
(3, 3, 'Torta Choco Crema', 'Torta full de chocolate', '/storage/recetas/torta-choco-crema.jpg', 30, 120, '12.00', 'porcion', '12000.00', '1000.00', '200.00', '2123200.00', '10000000.00', '78.7700', 30, NULL, 1, NULL, '2026-01-15 03:22:31', '2026-01-15 03:57:37'),
(4, 1, 'Pastel de Chocolate Clásico', 'Delicioso pastel de chocolate húmedo con cobertura de ganache. Perfecto para cualquier celebración.', 'recetas/pastel-de-chocolate-clasico-1768430832.jpg', 45, 120, '12.00', 'porcion', '80.00', '25.00', '15.00', '258.95', '450.00', '42.4600', 30, '[\"chocolate\",\"cl\\u00e1sico\",\"cumplea\\u00f1os\",\"popular\"]', 1, NULL, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(5, 1, 'Pastel de Fresas con Crema', 'Esponjoso bizcocho de vainilla con capas de crema batida y fresas frescas. Ideal para primavera.', 'recetas/pastel-de-fresas-con-crema-1768430832.jpg', 50, 130, '14.00', 'porcion', '90.00', '30.00', '20.00', '298.82', '520.00', '42.5300', 30, '[\"fresas\",\"fresco\",\"primavera\",\"rom\\u00e1ntico\"]', 1, NULL, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(6, 1, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', 'recetas/pastel-de-zanahoria-con-betun-de-queso-crema-1768430833.jpg', 40, 110, '12.00', 'porcion', '75.00', '25.00', '15.00', '266.35', '480.00', '44.5100', 30, '[\"zanahoria\",\"nueces\",\"especias\",\"tradicional\"]', 1, NULL, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(7, 1, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', '/storage/recetas/2TXMy8c7B0h9xa6XH4uphFsIPi5MxFMNepBjD5KU.jpg', 60, 150, '10.00', 'porcion', '85.00', '30.00', '20.00', '227.45', '490.00', '53.5800', 30, '[\"lim\\u00f3n\",\"merengue\",\"c\\u00edtrico\",\"elegante\"]', 1, NULL, '2026-01-15 03:47:14', '2026-01-15 04:05:25'),
(8, 1, 'Pastel Red Velvet', 'Icónico pastel rojo aterciopelado con betún de queso crema. Un clásico americano.', 'recetas/pastel-red-velvet-1768430834.jpg', 50, 130, '14.00', 'porcion', '85.00', '28.00', '22.00', '357.06', '550.00', '35.0800', 30, '[\"red velvet\",\"americano\",\"queso crema\",\"especial\"]', 1, NULL, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(9, 1, 'Pastel de Coco Tropical', 'Esponjoso pastel de coco con crema de coco y cubierto de coco rallado tostado.', 'recetas/pastel-de-coco-tropical-1768430835.jpg', 45, 120, '12.00', 'porcion', '70.00', '25.00', '15.00', '230.00', '420.00', '45.2400', 30, '[\"coco\",\"tropical\",\"blanco\",\"suave\"]', 1, NULL, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(10, 1, 'Pastel Tiramisú', 'Elegante pastel inspirado en el clásico tiramisú italiano con capas de bizcocho, café y mascarpone.', 'recetas/pastel-tiramisu-1768430836.jpg', 55, 180, '12.00', 'porcion', '95.00', '30.00', '25.00', '274.83', '580.00', '52.6200', 30, '[\"caf\\u00e9\",\"tiramis\\u00fa\",\"italiano\",\"elegante\"]', 1, NULL, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(11, 1, 'Pastel de Arándanos con Glaseado de Limón', 'Delicado pastel con arándanos frescos y un glaseado cítrico de limón. Perfecto para el té.', 'recetas/pastel-de-arandanos-con-glaseado-de-limon-1768430836.jpg', 40, 100, '10.00', 'porcion', '75.00', '22.00', '18.00', '215.80', '460.00', '53.0900', 30, '[\"ar\\u00e1ndanos\",\"lim\\u00f3n\",\"t\\u00e9\",\"delicado\"]', 1, NULL, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(12, 1, 'Pastel de Plátano con Nuez', 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.', 'recetas/pastel-de-platano-con-nuez-1768430837.jpg', 35, 95, '12.00', 'porcion', '65.00', '20.00', '12.00', '198.16', '380.00', '47.8500', 30, '[\"pl\\u00e1tano\",\"nuez\",\"h\\u00famedo\",\"casero\"]', 1, NULL, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(13, 1, 'Pastel de Naranja Glaseado', 'Aromático pastel de naranja con un glaseado brillante de naranja. Sabor cítrico irresistible.', 'recetas/pastel-de-naranja-glaseado-1768430837.jpg', 40, 100, '10.00', 'porcion', '70.00', '22.00', '15.00', '180.19', '400.00', '54.9500', 30, '[\"naranja\",\"c\\u00edtrico\",\"glaseado\",\"arom\\u00e1tico\"]', 1, NULL, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(14, 3, 'Pastel de Chocolate Clásico', 'Delicioso pastel de chocolate húmedo con cobertura de ganache. Perfecto para cualquier celebración.', '/storage/recetas/pastel-de-chocolate-clasico.jpg', 45, 120, '12.00', 'porcion', '80.00', '25.00', '15.00', '258.95', '450.00', '42.4600', 30, '[\"chocolate\",\"cl\\u00e1sico\",\"cumplea\\u00f1os\",\"popular\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:28'),
(15, 3, 'Pastel de Fresas con Crema', 'Esponjoso bizcocho de vainilla con capas de crema batida y fresas frescas. Ideal para primavera.', '/storage/recetas/pastel-de-fresas-con-crema.jpg', 50, 130, '14.00', 'porcion', '90.00', '30.00', '20.00', '1013.29', '520.00', '-94.8625', 30, '[\"fresas\",\"fresco\",\"primavera\",\"rom\\u00e1ntico\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-19 07:45:34'),
(16, 3, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', '/storage/recetas/pastel-de-zanahoria-con-betun-de-queso-crema.jpg', 40, 110, '12.00', 'porcion', '75.00', '25.00', '15.00', '266.35', '480.00', '44.5100', 30, '[\"zanahoria\",\"nueces\",\"especias\",\"tradicional\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:50'),
(17, 3, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', '/storage/recetas/pastel-de-limon-con-merengue.jpg', 60, 150, '10.00', 'porcion', '85.00', '30.00', '20.00', '227.45', '490.00', '53.5800', 30, '[\"lim\\u00f3n\",\"merengue\",\"c\\u00edtrico\",\"elegante\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:50'),
(18, 3, 'Pastel Red Velvet', 'Icónico pastel rojo aterciopelado con betún de queso crema. Un clásico americano.', '/storage/recetas/pastel-red-velvet.jpg', 50, 130, '14.00', 'porcion', '85.00', '28.00', '22.00', '357.06', '550.00', '35.0800', 30, '[\"red velvet\",\"americano\",\"queso crema\",\"especial\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:50'),
(19, 3, 'Pastel de Coco Tropical', 'Esponjoso pastel de coco con crema de coco y cubierto de coco rallado tostado.', '/storage/recetas/pastel-de-coco-tropical.jpg', 45, 120, '12.00', 'porcion', '70.00', '25.00', '15.00', '230.00', '420.00', '45.2400', 30, '[\"coco\",\"tropical\",\"blanco\",\"suave\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:50'),
(20, 3, 'Pastel Tiramisú', 'Elegante pastel inspirado en el clásico tiramisú italiano con capas de bizcocho, café y mascarpone.', '/storage/recetas/pastel-tiramisu.jpg', 55, 180, '12.00', 'porcion', '95.00', '30.00', '25.00', '274.83', '580.00', '52.6200', 30, '[\"caf\\u00e9\",\"tiramis\\u00fa\",\"italiano\",\"elegante\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:33'),
(21, 3, 'Pastel de Arándanos con Glaseado de Limón', 'Delicado pastel con arándanos frescos y un glaseado cítrico de limón. Perfecto para el té.', '/storage/recetas/pastel-de-arandanos-con-glaseado-de-limon.jpg', 40, 100, '10.00', 'porcion', '75.00', '22.00', '18.00', '215.80', '460.00', '53.0900', 30, '[\"ar\\u00e1ndanos\",\"lim\\u00f3n\",\"t\\u00e9\",\"delicado\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:33'),
(22, 3, 'Pastel de Plátano con Nuez', 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.', '/storage/recetas/pastel-de-platano-con-nuez.jpg', 35, 95, '12.00', 'porcion', '65.00', '20.00', '12.00', '198.16', '380.00', '47.8500', 30, '[\"pl\\u00e1tano\",\"nuez\",\"h\\u00famedo\",\"casero\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:34'),
(23, 3, 'Pastel de Naranja Glaseado', 'Aromático pastel de naranja con un glaseado brillante de naranja. Sabor cítrico irresistible.', '/storage/recetas/pastel-de-naranja-glaseado.jpg', 40, 100, '10.00', 'porcion', '70.00', '22.00', '15.00', '180.19', '400.00', '54.9500', 30, '[\"naranja\",\"c\\u00edtrico\",\"glaseado\",\"arom\\u00e1tico\"]', 1, NULL, '2026-01-15 03:50:19', '2026-01-15 03:57:51'),
(24, 3, 'Tiramisu', 'Tiramusu', 'recetas/UhtvVFDAb8lbn68pYrhGUvnu3QJdgsIk4m6QSLjv.jpg', 20, 60, '1.00', 'unidad', '100000.00', '50000.00', '25000.00', '2226500.00', '3650483.00', '39.0081', 30, NULL, 1, NULL, '2026-01-19 06:40:21', '2026-01-19 08:15:27'),
(25, 3, 'Torta Negra', 'Torta para navidad', 'recetas/dlZTTy39ecFGxk6yeiNmPT1yz4SBEaVpBT6b4PK4.jpg', 30, 120, '1.00', 'unidad', '10000.00', '20000.00', '0.00', '34500.00', '61429.00', '43.8376', 30, NULL, 1, NULL, '2026-01-19 07:23:21', '2026-01-19 07:44:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta_ingrediente`
--

CREATE TABLE `receta_ingrediente` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receta_id` bigint(20) UNSIGNED NOT NULL,
  `ingrediente_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` decimal(10,4) NOT NULL,
  `unidad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `receta_ingrediente`
--

INSERT INTO `receta_ingrediente` (`id`, `receta_id`, `ingrediente_id`, `cantidad`, `unidad`, `costo`, `created_at`, `updated_at`) VALUES
(2, 2, 1, '1.0000', 'kg', '2000000.00', '2026-01-14 03:02:54', '2026-01-14 03:02:54'),
(4, 3, 2, '1.0000', 'kg', '10000.00', '2026-01-15 03:22:31', '2026-01-15 03:22:31'),
(5, 3, 1, '1.0000', 'kg', '2000000.00', '2026-01-15 03:22:31', '2026-01-15 03:22:31'),
(6, 3, 3, '1.0000', 'kg', '100000.00', '2026-01-15 03:22:31', '2026-01-15 03:22:31'),
(7, 4, 14, '300.0000', 'g', '6.60', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(8, 4, 19, '400.0000', 'g', '11.20', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(9, 4, 28, '75.0000', 'g', '10.88', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(10, 4, 30, '4.0000', 'unidad', '18.00', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(11, 4, 8, '150.0000', 'g', '27.00', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(12, 4, 6, '250.0000', 'ml', '7.00', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(13, 4, 17, '10.0000', 'g', '0.85', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(14, 4, 32, '5.0000', 'ml', '0.43', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(15, 4, 25, '200.0000', 'g', '44.00', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(16, 4, 7, '200.0000', 'ml', '13.00', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(17, 5, 14, '350.0000', 'g', '7.70', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(18, 5, 19, '300.0000', 'g', '8.40', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(19, 5, 30, '5.0000', 'unidad', '22.50', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(20, 5, 8, '170.0000', 'g', '30.60', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(21, 5, 6, '200.0000', 'ml', '5.60', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(22, 5, 31, '10.0000', 'ml', '3.50', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(23, 5, 17, '12.0000', 'g', '1.02', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(24, 5, 7, '500.0000', 'ml', '32.50', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(25, 5, 36, '500.0000', 'g', '42.50', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(26, 5, 20, '100.0000', 'g', '4.50', '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(27, 6, 14, '280.0000', 'g', '6.16', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(28, 6, 21, '300.0000', 'g', '10.50', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(29, 6, 30, '4.0000', 'unidad', '18.00', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(30, 6, 52, '250.0000', 'ml', '11.25', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(31, 6, 42, '8.0000', 'g', '1.44', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(32, 6, 44, '2.0000', 'g', '0.90', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(33, 6, 17, '10.0000', 'g', '0.85', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(34, 6, 18, '5.0000', 'g', '0.33', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(35, 6, 39, '100.0000', 'g', '32.00', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(36, 6, 10, '400.0000', 'g', '38.00', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(37, 6, 8, '100.0000', 'g', '18.00', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(38, 6, 20, '300.0000', 'g', '13.50', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(39, 6, 32, '5.0000', 'ml', '0.43', '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(49, 8, 14, '320.0000', 'g', '7.04', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(50, 8, 19, '350.0000', 'g', '9.80', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(51, 8, 30, '3.0000', 'unidad', '13.50', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(52, 8, 8, '120.0000', 'g', '21.60', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(53, 8, 52, '180.0000', 'ml', '8.10', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(54, 8, 28, '25.0000', 'g', '3.63', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(55, 8, 6, '240.0000', 'ml', '6.72', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(56, 8, 32, '10.0000', 'ml', '0.85', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(57, 8, 18, '5.0000', 'g', '0.33', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(58, 8, 47, '1.0000', 'unidad', '85.00', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(59, 8, 10, '500.0000', 'g', '47.50', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(60, 8, 20, '400.0000', 'g', '18.00', '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(61, 9, 14, '280.0000', 'g', '6.16', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(62, 9, 19, '300.0000', 'g', '8.40', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(63, 9, 30, '4.0000', 'unidad', '18.00', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(64, 9, 8, '150.0000', 'g', '27.00', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(65, 9, 6, '180.0000', 'ml', '5.04', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(66, 9, 41, '200.0000', 'g', '19.00', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(67, 9, 31, '8.0000', 'ml', '2.80', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(68, 9, 17, '10.0000', 'g', '0.85', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(69, 9, 7, '400.0000', 'ml', '26.00', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(70, 9, 20, '150.0000', 'g', '6.75', '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(71, 10, 14, '200.0000', 'g', '4.40', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(72, 10, 19, '250.0000', 'g', '7.00', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(73, 10, 30, '6.0000', 'unidad', '27.00', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(74, 10, 51, '30.0000', 'g', '5.40', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(75, 10, 10, '500.0000', 'g', '47.50', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(76, 10, 7, '300.0000', 'ml', '19.50', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(77, 10, 28, '30.0000', 'g', '4.35', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(78, 10, 32, '8.0000', 'ml', '0.68', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(79, 10, 20, '200.0000', 'g', '9.00', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(80, 11, 14, '260.0000', 'g', '5.72', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(81, 11, 19, '200.0000', 'g', '5.60', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(82, 11, 30, '3.0000', 'unidad', '13.50', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(83, 11, 8, '130.0000', 'g', '23.40', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(84, 11, 13, '150.0000', 'g', '5.25', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(85, 11, 37, '200.0000', 'g', '36.00', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(86, 11, 33, '60.0000', 'ml', '2.70', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(87, 11, 34, '10.0000', 'g', '1.20', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(88, 11, 17, '8.0000', 'g', '0.68', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(89, 11, 20, '150.0000', 'g', '6.75', '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(90, 12, 14, '280.0000', 'g', '6.16', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(91, 12, 21, '200.0000', 'g', '7.00', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(92, 12, 30, '3.0000', 'unidad', '13.50', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(93, 12, 8, '100.0000', 'g', '18.00', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(94, 12, 13, '100.0000', 'g', '3.50', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(95, 12, 39, '80.0000', 'g', '25.60', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(96, 12, 42, '5.0000', 'g', '0.90', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(97, 12, 18, '5.0000', 'g', '0.33', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(98, 12, 32, '5.0000', 'ml', '0.43', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(99, 12, 10, '200.0000', 'g', '19.00', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(100, 12, 20, '150.0000', 'g', '6.75', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(101, 13, 14, '260.0000', 'g', '5.72', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(102, 13, 19, '220.0000', 'g', '6.16', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(103, 13, 30, '4.0000', 'unidad', '18.00', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(104, 13, 8, '150.0000', 'g', '27.00', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(105, 13, 35, '150.0000', 'ml', '5.25', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(106, 13, 6, '60.0000', 'ml', '1.68', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(107, 13, 17, '10.0000', 'g', '0.85', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(108, 13, 20, '180.0000', 'g', '8.10', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(109, 13, 32, '5.0000', 'ml', '0.43', '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(110, 14, 62, '300.0000', 'g', '6.60', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(111, 14, 67, '400.0000', 'g', '11.20', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(112, 14, 76, '75.0000', 'g', '10.88', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(113, 14, 78, '4.0000', 'unidad', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(114, 14, 56, '150.0000', 'g', '27.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(115, 14, 54, '250.0000', 'ml', '7.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(116, 14, 65, '10.0000', 'g', '0.85', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(117, 14, 80, '5.0000', 'ml', '0.43', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(118, 14, 73, '200.0000', 'g', '44.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(119, 14, 55, '200.0000', 'ml', '13.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(130, 16, 62, '280.0000', 'g', '6.16', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(131, 16, 69, '300.0000', 'g', '10.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(132, 16, 78, '4.0000', 'unidad', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(133, 16, 100, '250.0000', 'ml', '11.25', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(134, 16, 90, '8.0000', 'g', '1.44', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(135, 16, 92, '2.0000', 'g', '0.90', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(136, 16, 65, '10.0000', 'g', '0.85', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(137, 16, 66, '5.0000', 'g', '0.33', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(138, 16, 87, '100.0000', 'g', '32.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(139, 16, 58, '400.0000', 'g', '38.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(140, 16, 56, '100.0000', 'g', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(141, 16, 68, '300.0000', 'g', '13.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(142, 16, 80, '5.0000', 'ml', '0.43', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(143, 17, 62, '250.0000', 'g', '5.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(144, 17, 67, '350.0000', 'g', '9.80', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(145, 17, 78, '6.0000', 'unidad', '27.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(146, 17, 56, '200.0000', 'g', '36.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(147, 17, 81, '150.0000', 'ml', '6.75', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(148, 17, 82, '20.0000', 'g', '2.40', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(149, 17, 54, '120.0000', 'ml', '3.36', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(150, 17, 65, '8.0000', 'g', '0.68', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(151, 17, 101, '3.0000', 'g', '0.96', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(152, 18, 62, '320.0000', 'g', '7.04', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(153, 18, 67, '350.0000', 'g', '9.80', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(154, 18, 78, '3.0000', 'unidad', '13.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(155, 18, 56, '120.0000', 'g', '21.60', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(156, 18, 100, '180.0000', 'ml', '8.10', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(157, 18, 76, '25.0000', 'g', '3.63', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(158, 18, 54, '240.0000', 'ml', '6.72', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(159, 18, 80, '10.0000', 'ml', '0.85', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(160, 18, 66, '5.0000', 'g', '0.33', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(161, 18, 95, '1.0000', 'unidad', '85.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(162, 18, 58, '500.0000', 'g', '47.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(163, 18, 68, '400.0000', 'g', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(164, 19, 62, '280.0000', 'g', '6.16', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(165, 19, 67, '300.0000', 'g', '8.40', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(166, 19, 78, '4.0000', 'unidad', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(167, 19, 56, '150.0000', 'g', '27.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(168, 19, 54, '180.0000', 'ml', '5.04', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(169, 19, 89, '200.0000', 'g', '19.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(170, 19, 79, '8.0000', 'ml', '2.80', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(171, 19, 65, '10.0000', 'g', '0.85', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(172, 19, 55, '400.0000', 'ml', '26.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(173, 19, 68, '150.0000', 'g', '6.75', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(174, 20, 62, '200.0000', 'g', '4.40', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(175, 20, 67, '250.0000', 'g', '7.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(176, 20, 78, '6.0000', 'unidad', '27.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(177, 20, 99, '30.0000', 'g', '5.40', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(178, 20, 58, '500.0000', 'g', '47.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(179, 20, 55, '300.0000', 'ml', '19.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(180, 20, 76, '30.0000', 'g', '4.35', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(181, 20, 80, '8.0000', 'ml', '0.68', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(182, 20, 68, '200.0000', 'g', '9.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(183, 21, 62, '260.0000', 'g', '5.72', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(184, 21, 67, '200.0000', 'g', '5.60', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(185, 21, 78, '3.0000', 'unidad', '13.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(186, 21, 56, '130.0000', 'g', '23.40', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(187, 21, 61, '150.0000', 'g', '5.25', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(188, 21, 85, '200.0000', 'g', '36.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(189, 21, 81, '60.0000', 'ml', '2.70', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(190, 21, 82, '10.0000', 'g', '1.20', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(191, 21, 65, '8.0000', 'g', '0.68', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(192, 21, 68, '150.0000', 'g', '6.75', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(193, 22, 62, '280.0000', 'g', '6.16', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(194, 22, 69, '200.0000', 'g', '7.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(195, 22, 78, '3.0000', 'unidad', '13.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(196, 22, 56, '100.0000', 'g', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(197, 22, 61, '100.0000', 'g', '3.50', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(198, 22, 87, '80.0000', 'g', '25.60', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(199, 22, 90, '5.0000', 'g', '0.90', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(200, 22, 66, '5.0000', 'g', '0.33', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(201, 22, 80, '5.0000', 'ml', '0.43', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(202, 22, 58, '200.0000', 'g', '19.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(203, 22, 68, '150.0000', 'g', '6.75', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(204, 23, 62, '260.0000', 'g', '5.72', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(205, 23, 67, '220.0000', 'g', '6.16', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(206, 23, 78, '4.0000', 'unidad', '18.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(207, 23, 56, '150.0000', 'g', '27.00', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(208, 23, 83, '150.0000', 'ml', '5.25', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(209, 23, 54, '60.0000', 'ml', '1.68', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(210, 23, 65, '10.0000', 'g', '0.85', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(211, 23, 68, '180.0000', 'g', '8.10', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(212, 23, 80, '5.0000', 'ml', '0.43', '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(213, 7, 6, '120.0000', 'ml', '3.36', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(214, 7, 8, '200.0000', 'g', '36.00', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(215, 7, 14, '250.0000', 'g', '5.50', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(216, 7, 17, '8.0000', 'g', '0.68', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(217, 7, 19, '350.0000', 'g', '9.80', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(218, 7, 30, '6.0000', 'unidad', '27.00', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(219, 7, 33, '150.0000', 'ml', '6.75', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(220, 7, 34, '20.0000', 'g', '2.40', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(221, 7, 53, '3.0000', 'g', '0.96', '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(222, 1, 1, '1.0000', 'kg', '2000000.00', '2026-01-15 07:46:28', '2026-01-15 07:46:28'),
(240, 25, 2, '1.0000', 'kg', '4500.00', '2026-01-19 07:44:25', '2026-01-19 07:44:25'),
(241, 15, 54, '2.0000', 'ml', '9.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(242, 15, 55, '1.0000', 'ml', '18.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(243, 15, 56, '1.0000', 'g', '36.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(244, 15, 62, '1.0000', 'g', '0.20', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(245, 15, 65, '1.0000', 'g', '0.09', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(246, 15, 67, '2.0000', 'g', '8.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(247, 15, 68, '1.0000', 'g', '10.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(248, 15, 78, '1.0000', 'unidad', '700.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(249, 15, 79, '1.0000', 'ml', '80.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(250, 15, 84, '1.0000', 'g', '12.00', '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(251, 24, 1, '1.0000', 'kg', '2000000.00', '2026-01-19 08:15:27', '2026-01-19 08:15:27'),
(252, 24, 2, '1.0000', 'kg', '3500.00', '2026-01-19 08:15:27', '2026-01-19 08:15:27'),
(253, 24, 76, '2.0000', 'kg', '48000.00', '2026-01-19 08:15:27', '2026-01-19 08:15:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta_pasos`
--

CREATE TABLE `receta_pasos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receta_id` bigint(20) UNSIGNED NOT NULL,
  `numero` int(11) NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tiempo_estimado` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `receta_pasos`
--

INSERT INTO `receta_pasos` (`id`, `receta_id`, `numero`, `descripcion`, `tiempo_estimado`, `created_at`, `updated_at`) VALUES
(9, 2, 1, 'Paso 1 ordenar', 12, '2026-01-14 03:02:54', '2026-01-14 03:02:54'),
(12, 3, 1, 'Ordenaer y limpiar', 10, '2026-01-15 03:22:31', '2026-01-15 03:22:31'),
(13, 3, 2, 'Sacar y pesar ingredientes', 15, '2026-01-15 03:22:31', '2026-01-15 03:22:31'),
(14, 4, 1, 'Precalentar el horno a 180°C y engrasar dos moldes redondos de 23cm.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(15, 4, 2, 'Tamizar juntos la harina, cocoa, polvo para hornear y sal. Reservar.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(16, 4, 3, 'Batir la mantequilla con el azúcar hasta obtener una mezcla cremosa y esponjosa.', 8, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(17, 4, 4, 'Agregar los huevos uno a uno, batiendo bien después de cada adición. Añadir la vainilla.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(18, 4, 5, 'Incorporar los ingredientes secos alternando con la leche, comenzando y terminando con los secos.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(19, 4, 6, 'Dividir la mezcla entre los moldes y hornear 30-35 minutos o hasta que al insertar un palillo salga limpio.', 35, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(20, 4, 7, 'Dejar enfriar 10 minutos en el molde, luego desmoldar sobre una rejilla.', 15, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(21, 4, 8, 'Para el ganache: calentar la crema y verter sobre el chocolate picado. Mezclar hasta obtener una consistencia suave.', 10, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(22, 4, 9, 'Cubrir el pastel con el ganache y decorar al gusto.', 15, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(23, 5, 1, 'Precalentar el horno a 175°C. Engrasar y enharinar dos moldes redondos.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(24, 5, 2, 'Batir mantequilla y azúcar hasta obtener una mezcla clara y esponjosa.', 8, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(25, 5, 3, 'Agregar los huevos uno a uno, luego la vainilla.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(26, 5, 4, 'Combinar harina y polvo para hornear. Añadir a la mezcla alternando con la leche.', 5, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(27, 5, 5, 'Hornear 25-30 minutos. Dejar enfriar completamente.', 40, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(28, 5, 6, 'Batir la crema con azúcar glass hasta formar picos firmes.', 8, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(29, 5, 7, 'Lavar y cortar las fresas en rebanadas, reservando algunas enteras para decorar.', 10, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(30, 5, 8, 'Armar el pastel: colocar una capa de bizcocho, crema y fresas. Repetir con la segunda capa.', 10, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(31, 5, 9, 'Cubrir con crema y decorar con fresas frescas.', 15, '2026-01-15 03:47:12', '2026-01-15 03:47:12'),
(32, 6, 1, 'Precalentar el horno a 175°C. Rallar 400g de zanahorias frescas.', 10, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(33, 6, 2, 'Mezclar harina, especias, polvo para hornear y bicarbonato.', 5, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(34, 6, 3, 'Batir huevos con azúcar morena. Agregar aceite gradualmente.', 8, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(35, 6, 4, 'Incorporar los ingredientes secos y mezclar. Añadir zanahorias y nueces.', 5, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(36, 6, 5, 'Verter en moldes y hornear 35-40 minutos.', 40, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(37, 6, 6, 'Para el betún: batir queso crema y mantequilla suavizada hasta obtener una mezcla suave.', 5, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(38, 6, 7, 'Agregar azúcar glass gradualmente y vainilla. Batir hasta obtener consistencia cremosa.', 8, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(39, 6, 8, 'Cubrir el pastel frío con el betún y decorar con nueces.', 15, '2026-01-15 03:47:13', '2026-01-15 03:47:13'),
(48, 8, 1, 'Precalentar horno a 175°C. Preparar tres moldes de 20cm.', 5, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(49, 8, 2, 'Mezclar la cocoa con colorante rojo hasta formar una pasta. Reservar.', 3, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(50, 8, 3, 'Batir azúcar con aceite y mantequilla. Agregar huevos uno a uno.', 8, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(51, 8, 4, 'Incorporar la pasta de cocoa y vainilla. Mezclar bien.', 3, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(52, 8, 5, 'Alternar harina con leche (mezclar vinagre blanco 1 cda con la leche antes).', 5, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(53, 8, 6, 'Añadir bicarbonato y mezclar rápidamente. Dividir en moldes.', 3, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(54, 8, 7, 'Hornear 25-30 minutos. Enfriar completamente.', 40, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(55, 8, 8, 'Betún: batir queso crema, mantequilla suave y azúcar glass hasta cremoso.', 10, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(56, 8, 9, 'Armar pastel de 3 capas con betún entre cada una y cubrir exterior.', 20, '2026-01-15 03:47:14', '2026-01-15 03:47:14'),
(57, 9, 1, 'Precalentar horno a 175°C. Tostar ligeramente 100g de coco rallado.', 8, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(58, 9, 2, 'Batir mantequilla con azúcar. Agregar huevos y vainilla.', 8, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(59, 9, 3, 'Mezclar harina con polvo para hornear y 100g de coco sin tostar.', 3, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(60, 9, 4, 'Incorporar los ingredientes secos alternando con la leche.', 5, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(61, 9, 5, 'Hornear en dos moldes por 30-35 minutos. Enfriar.', 40, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(62, 9, 6, 'Batir crema con azúcar glass hasta obtener picos firmes.', 8, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(63, 9, 7, 'Armar el pastel con crema entre las capas y cubrir todo.', 12, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(64, 9, 8, 'Decorar con el coco tostado presionando suavemente sobre la crema.', 10, '2026-01-15 03:47:15', '2026-01-15 03:47:15'),
(65, 10, 1, 'Preparar café fuerte: disolver el café instantáneo en 300ml de agua caliente. Enfriar.', 10, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(66, 10, 2, 'Batir huevos con azúcar hasta triplicar volumen (punto listón).', 12, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(67, 10, 3, 'Incorporar harina tamizada con movimientos envolventes.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(68, 10, 4, 'Hornear a 180°C por 25 minutos en molde rectangular.', 30, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(69, 10, 5, 'Batir queso crema con azúcar glass hasta suavizar.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(70, 10, 6, 'Batir crema aparte hasta formar picos e incorporar al queso crema.', 8, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(71, 10, 7, 'Cortar el bizcocho en tres capas. Bañar cada capa con café.', 10, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(72, 10, 8, 'Armar: bizcocho, crema, bizcocho, crema, bizcocho. Refrigerar 4 horas.', 15, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(73, 10, 9, 'Espolvorear cocoa generosamente antes de servir.', 3, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(74, 11, 1, 'Precalentar horno a 175°C. Enharinar ligeramente los arándanos.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(75, 11, 2, 'Batir mantequilla con azúcar. Agregar huevos y ralladura de limón.', 8, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(76, 11, 3, 'Incorporar yogurt y mezclar bien.', 3, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(77, 11, 4, 'Añadir harina y polvo para hornear. Incorporar arándanos.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(78, 11, 5, 'Hornear 40-45 minutos hasta que esté dorado.', 45, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(79, 11, 6, 'Preparar glaseado: mezclar azúcar glass con jugo de limón hasta consistencia fluida.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(80, 11, 7, 'Dejar enfriar el pastel y verter el glaseado encima.', 10, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(81, 11, 8, 'Decorar con arándanos frescos y ralladura de limón.', 5, '2026-01-15 03:47:16', '2026-01-15 03:47:16'),
(82, 12, 1, 'Precalentar horno a 175°C. Machacar 4 plátanos maduros.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(83, 12, 2, 'Batir mantequilla derretida con azúcar morena. Agregar huevos y vainilla.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(84, 12, 3, 'Incorporar el puré de plátano y yogurt.', 3, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(85, 12, 4, 'Mezclar harina, bicarbonato y canela. Añadir a la mezcla húmeda.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(86, 12, 5, 'Incorporar nueces. Verter en molde y hornear 45-50 minutos.', 50, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(87, 12, 6, 'Batir queso crema con azúcar glass para el glaseado.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(88, 12, 7, 'Enfriar el pastel y cubrir con glaseado. Decorar con nueces y rodajas de plátano.', 10, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(89, 13, 1, 'Precalentar horno a 175°C. Rallar la cáscara de 2 naranjas y exprimir su jugo.', 8, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(90, 13, 2, 'Batir mantequilla con azúcar hasta esponjar. Agregar huevos y vainilla.', 8, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(91, 13, 3, 'Añadir ralladura de naranja y mezclar.', 2, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(92, 13, 4, 'Incorporar harina y polvo para hornear alternando con jugo de naranja y leche.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(93, 13, 5, 'Hornear 35-40 minutos hasta dorar.', 40, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(94, 13, 6, 'Preparar glaseado: mezclar azúcar glass con 3 cdas de jugo de naranja.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(95, 13, 7, 'Verter glaseado sobre el pastel tibio y dejar que escurra por los lados.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(96, 13, 8, 'Decorar con rodajas de naranja confitada si se desea.', 5, '2026-01-15 03:47:17', '2026-01-15 03:47:17'),
(97, 14, 1, 'Precalentar el horno a 180°C y engrasar dos moldes redondos de 23cm.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(98, 14, 2, 'Tamizar juntos la harina, cocoa, polvo para hornear y sal. Reservar.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(99, 14, 3, 'Batir la mantequilla con el azúcar hasta obtener una mezcla cremosa y esponjosa.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(100, 14, 4, 'Agregar los huevos uno a uno, batiendo bien después de cada adición. Añadir la vainilla.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(101, 14, 5, 'Incorporar los ingredientes secos alternando con la leche, comenzando y terminando con los secos.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(102, 14, 6, 'Dividir la mezcla entre los moldes y hornear 30-35 minutos o hasta que al insertar un palillo salga limpio.', 35, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(103, 14, 7, 'Dejar enfriar 10 minutos en el molde, luego desmoldar sobre una rejilla.', 15, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(104, 14, 8, 'Para el ganache: calentar la crema y verter sobre el chocolate picado. Mezclar hasta obtener una consistencia suave.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(105, 14, 9, 'Cubrir el pastel con el ganache y decorar al gusto.', 15, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(115, 16, 1, 'Precalentar el horno a 175°C. Rallar 400g de zanahorias frescas.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(116, 16, 2, 'Mezclar harina, especias, polvo para hornear y bicarbonato.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(117, 16, 3, 'Batir huevos con azúcar morena. Agregar aceite gradualmente.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(118, 16, 4, 'Incorporar los ingredientes secos y mezclar. Añadir zanahorias y nueces.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(119, 16, 5, 'Verter en moldes y hornear 35-40 minutos.', 40, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(120, 16, 6, 'Para el betún: batir queso crema y mantequilla suavizada hasta obtener una mezcla suave.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(121, 16, 7, 'Agregar azúcar glass gradualmente y vainilla. Batir hasta obtener consistencia cremosa.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(122, 16, 8, 'Cubrir el pastel frío con el betún y decorar con nueces.', 15, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(123, 17, 1, 'Precalentar horno a 175°C. Preparar molde de 23cm.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(124, 17, 2, 'Batir mantequilla con 200g de azúcar hasta esponjar. Agregar 4 huevos y ralladura.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(125, 17, 3, 'Incorporar harina y polvo para hornear alternando con leche. Hornear 30-35 min.', 40, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(126, 17, 4, 'Para la cuajada: cocinar jugo de limón, 100g azúcar, 2 yemas y 50g mantequilla a baño maría hasta espesar.', 15, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(127, 17, 5, 'Dejar enfriar la cuajada y extender sobre el pastel frío.', 20, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(128, 17, 6, 'Para el merengue: batir 2 claras con 50g azúcar y crémor tártaro a baño maría hasta alcanzar 70°C.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(129, 17, 7, 'Retirar del calor y batir hasta obtener picos firmes y brillantes.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(130, 17, 8, 'Cubrir con merengue y dorar con soplete o bajo el grill.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(131, 18, 1, 'Precalentar horno a 175°C. Preparar tres moldes de 20cm.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(132, 18, 2, 'Mezclar la cocoa con colorante rojo hasta formar una pasta. Reservar.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(133, 18, 3, 'Batir azúcar con aceite y mantequilla. Agregar huevos uno a uno.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(134, 18, 4, 'Incorporar la pasta de cocoa y vainilla. Mezclar bien.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(135, 18, 5, 'Alternar harina con leche (mezclar vinagre blanco 1 cda con la leche antes).', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(136, 18, 6, 'Añadir bicarbonato y mezclar rápidamente. Dividir en moldes.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(137, 18, 7, 'Hornear 25-30 minutos. Enfriar completamente.', 40, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(138, 18, 8, 'Betún: batir queso crema, mantequilla suave y azúcar glass hasta cremoso.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(139, 18, 9, 'Armar pastel de 3 capas con betún entre cada una y cubrir exterior.', 20, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(140, 19, 1, 'Precalentar horno a 175°C. Tostar ligeramente 100g de coco rallado.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(141, 19, 2, 'Batir mantequilla con azúcar. Agregar huevos y vainilla.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(142, 19, 3, 'Mezclar harina con polvo para hornear y 100g de coco sin tostar.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(143, 19, 4, 'Incorporar los ingredientes secos alternando con la leche.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(144, 19, 5, 'Hornear en dos moldes por 30-35 minutos. Enfriar.', 40, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(145, 19, 6, 'Batir crema con azúcar glass hasta obtener picos firmes.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(146, 19, 7, 'Armar el pastel con crema entre las capas y cubrir todo.', 12, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(147, 19, 8, 'Decorar con el coco tostado presionando suavemente sobre la crema.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(148, 20, 1, 'Preparar café fuerte: disolver el café instantáneo en 300ml de agua caliente. Enfriar.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(149, 20, 2, 'Batir huevos con azúcar hasta triplicar volumen (punto listón).', 12, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(150, 20, 3, 'Incorporar harina tamizada con movimientos envolventes.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(151, 20, 4, 'Hornear a 180°C por 25 minutos en molde rectangular.', 30, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(152, 20, 5, 'Batir queso crema con azúcar glass hasta suavizar.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(153, 20, 6, 'Batir crema aparte hasta formar picos e incorporar al queso crema.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(154, 20, 7, 'Cortar el bizcocho en tres capas. Bañar cada capa con café.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(155, 20, 8, 'Armar: bizcocho, crema, bizcocho, crema, bizcocho. Refrigerar 4 horas.', 15, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(156, 20, 9, 'Espolvorear cocoa generosamente antes de servir.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(157, 21, 1, 'Precalentar horno a 175°C. Enharinar ligeramente los arándanos.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(158, 21, 2, 'Batir mantequilla con azúcar. Agregar huevos y ralladura de limón.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(159, 21, 3, 'Incorporar yogurt y mezclar bien.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(160, 21, 4, 'Añadir harina y polvo para hornear. Incorporar arándanos.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(161, 21, 5, 'Hornear 40-45 minutos hasta que esté dorado.', 45, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(162, 21, 6, 'Preparar glaseado: mezclar azúcar glass con jugo de limón hasta consistencia fluida.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(163, 21, 7, 'Dejar enfriar el pastel y verter el glaseado encima.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(164, 21, 8, 'Decorar con arándanos frescos y ralladura de limón.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(165, 22, 1, 'Precalentar horno a 175°C. Machacar 4 plátanos maduros.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(166, 22, 2, 'Batir mantequilla derretida con azúcar morena. Agregar huevos y vainilla.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(167, 22, 3, 'Incorporar el puré de plátano y yogurt.', 3, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(168, 22, 4, 'Mezclar harina, bicarbonato y canela. Añadir a la mezcla húmeda.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(169, 22, 5, 'Incorporar nueces. Verter en molde y hornear 45-50 minutos.', 50, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(170, 22, 6, 'Batir queso crema con azúcar glass para el glaseado.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(171, 22, 7, 'Enfriar el pastel y cubrir con glaseado. Decorar con nueces y rodajas de plátano.', 10, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(172, 23, 1, 'Precalentar horno a 175°C. Rallar la cáscara de 2 naranjas y exprimir su jugo.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(173, 23, 2, 'Batir mantequilla con azúcar hasta esponjar. Agregar huevos y vainilla.', 8, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(174, 23, 3, 'Añadir ralladura de naranja y mezclar.', 2, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(175, 23, 4, 'Incorporar harina y polvo para hornear alternando con jugo de naranja y leche.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(176, 23, 5, 'Hornear 35-40 minutos hasta dorar.', 40, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(177, 23, 6, 'Preparar glaseado: mezclar azúcar glass con 3 cdas de jugo de naranja.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(178, 23, 7, 'Verter glaseado sobre el pastel tibio y dejar que escurra por los lados.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(179, 23, 8, 'Decorar con rodajas de naranja confitada si se desea.', 5, '2026-01-15 03:50:19', '2026-01-15 03:50:19'),
(180, 7, 1, 'Precalentar horno a 175°C. Preparar molde de 23cm.', 5, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(181, 7, 2, 'Batir mantequilla con 200g de azúcar hasta esponjar. Agregar 4 huevos y ralladura.', 10, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(182, 7, 3, 'Incorporar harina y polvo para hornear alternando con leche. Hornear 30-35 min.', 40, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(183, 7, 4, 'Para la cuajada: cocinar jugo de limón, 100g azúcar, 2 yemas y 50g mantequilla a baño maría hasta espesar.', 15, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(184, 7, 5, 'Dejar enfriar la cuajada y extender sobre el pastel frío.', 20, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(185, 7, 6, 'Para el merengue: batir 2 claras con 50g azúcar y crémor tártaro a baño maría hasta alcanzar 70°C.', 10, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(186, 7, 7, 'Retirar del calor y batir hasta obtener picos firmes y brillantes.', 8, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(187, 7, 8, 'Cubrir con merengue y dorar con soplete o bajo el grill.', 5, '2026-01-15 04:05:25', '2026-01-15 04:05:25'),
(188, 1, 1, 'paso 1', NULL, '2026-01-15 07:46:28', '2026-01-15 07:46:28'),
(189, 1, 2, 'paso 2', NULL, '2026-01-15 07:46:28', '2026-01-15 07:46:28'),
(223, 25, 1, 'Ingredientes pesarlos', 10, '2026-01-19 07:44:25', '2026-01-19 07:44:25'),
(224, 25, 2, 'Hornear', 20, '2026-01-19 07:44:25', '2026-01-19 07:44:25'),
(225, 15, 1, 'Precalentar el horno a 175°C. Engrasar y enharinar dos moldes redondos.', 5, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(226, 15, 2, 'Batir mantequilla y azúcar hasta obtener una mezcla clara y esponjosa.', 8, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(227, 15, 3, 'Agregar los huevos uno a uno, luego la vainilla.', 5, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(228, 15, 4, 'Combinar harina y polvo para hornear. Añadir a la mezcla alternando con la leche.', 5, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(229, 15, 5, 'Hornear 25-30 minutos. Dejar enfriar completamente.', 40, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(230, 15, 6, 'Batir la crema con azúcar glass hasta formar picos firmes.', 8, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(231, 15, 7, 'Lavar y cortar las fresas en rebanadas, reservando algunas enteras para decorar.', 10, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(232, 15, 8, 'Armar el pastel: colocar una capa de bizcocho, crema y fresas. Repetir con la segunda capa.', 10, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(233, 15, 9, 'Cubrir con crema y decorar con fresas frescas.', 15, '2026-01-19 07:45:34', '2026-01-19 07:45:34'),
(234, 24, 1, 'Paso 1', 10, '2026-01-19 08:15:27', '2026-01-19 08:15:27'),
(235, 24, 2, 'Paso hago tal cosa', 15, '2026-01-19 08:15:27', '2026-01-19 08:15:27'),
(236, 24, 3, 'Horneado', 20, '2026-01-19 08:15:27', '2026-01-19 08:15:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('root','admin','usuario') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'usuario',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `permiso_ingredientes` tinyint(1) NOT NULL DEFAULT 1,
  `permiso_recetas` tinyint(1) NOT NULL DEFAULT 1,
  `permiso_presupuestos` tinyint(1) NOT NULL DEFAULT 1,
  `permiso_ventas` tinyint(1) NOT NULL DEFAULT 1,
  `permiso_reportes` tinyint(1) NOT NULL DEFAULT 1,
  `empresa_nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa_direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa_telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `productos_mensuales_estimados` int(11) NOT NULL DEFAULT 50,
  `costo_hora_trabajo` decimal(10,2) NOT NULL DEFAULT 10.00,
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nombre`, `email`, `avatar`, `password`, `rol`, `activo`, `permiso_ingredientes`, `permiso_recetas`, `permiso_presupuestos`, `permiso_ventas`, `permiso_reportes`, `empresa_nombre`, `empresa_logo`, `empresa_direccion`, `empresa_telefono`, `productos_mensuales_estimados`, `costo_hora_trabajo`, `ultimo_acceso`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrador Root', 'admin@pasteleria.com', '/storage/avatars/fxg3Fsu9cOGcMZ8wQDwkmkIclxkI71v8ptCcNQhV.jpg', '$2y$10$3sitHPwskd4RlwTFKw.Wr.hTwIXITgR.HSJWQJ5/HLW6OXG61OgMO', 'root', 1, 1, 1, 1, 1, 1, 'Pastelería Demo', '/storage/logos/XRVKCqyef7SoY74g5IHtECI3nQkatC2w0O5WnUam.jpg', NULL, NULL, 50, '10.00', '2026-01-15 03:50:22', NULL, NULL, '2026-01-13 21:05:02', '2026-01-15 05:54:35', NULL),
(2, 'Usuario Demossss', 'usuario@pasteleria.com', NULL, '$2y$10$pqlp7qQWPoWinTWpOGjNMucF65uUwfto4oNFRhyNK8CtVFDAuT32i', 'usuario', 1, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, 50, '10.00', NULL, NULL, NULL, '2026-01-13 21:05:02', '2026-01-14 18:51:31', NULL),
(3, 'Armando Zabala', 'armandozabala@gmail.com', '/storage/avatars/0ZqeYttJ5hllVIuPhXSOqBmOsDPpgyiPE8nyREs7.jpg', '$2y$10$3sitHPwskd4RlwTFKw.Wr.hTwIXITgR.HSJWQJ5/HLW6OXG61OgMO', 'root', 1, 1, 1, 1, 1, 1, 'Pastelería X', '/storage/logos/GISnhN8quBT4JEB1qtbQVjAtw7qEzJxjVX1KDRhg.webp', 'Walgreen\'s Liquor Store, 6626, Collins Avenue', '3016070088', 50, '10.00', '2026-07-20 06:40:11', NULL, '8TBUMNxurcnzyPRq0lnYtIxL71jOTj5rLHzZ3vHERhY122PP4C4j4NQMCPnf', '2026-01-13 21:09:04', '2026-07-20 06:40:11', NULL),
(4, 'Pepita Perez', 'pepita@gmail.com', NULL, '$2y$10$9rAhtycLgJyO7GlhggEtSu.utH4SEyaQyz6xEBbEJFDWJMxedzqeq', 'usuario', 1, 1, 1, 1, 1, 1, 'PepitaCakes', NULL, NULL, NULL, 50, '10.00', NULL, NULL, NULL, '2026-01-15 07:28:22', '2026-01-15 07:28:22', NULL),
(5, 'Driana', 'drianaviloria96@gmail.com', NULL, '$2y$10$gc5I4.7idQHIhqRoP.DpmuJntMNRr5MXZWMQa0YLcYDHwo5jFedM.', 'usuario', 1, 1, 1, 1, 1, 1, 'Burusas Cakes', NULL, NULL, NULL, 20, '10.00', '2026-07-20 06:42:46', NULL, NULL, '2026-07-20 06:40:37', '2026-07-20 06:48:34', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `presupuesto_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cliente_nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cliente_telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_direccion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_entrega` date NOT NULL,
  `estado` enum('pendiente','completada','cancelada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `metodo_pago` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `impuesto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notas` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_eliminacion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `user_id`, `presupuesto_id`, `cliente_id`, `cliente_nombre`, `cliente_telefono`, `cliente_email`, `cliente_direccion`, `fecha_venta`, `fecha_entrega`, `estado`, `metodo_pago`, `subtotal`, `impuesto`, `descuento`, `total`, `notas`, `activo`, `fecha_eliminacion`, `created_at`, `updated_at`) VALUES
(2, 3, NULL, NULL, 'Pepe', '3016070088', 'armandozabala@gmail.com', 'Calle 95 #71-45 Parque Central de Pontevedra Torre 4 Apto 502', '2026-01-14 03:55:02', '2026-01-15', 'pendiente', 'efectivo', '40000.00', '0.00', '0.00', '40000.00', 'Para lo mas pronto posible queda', 0, '2026-07-17 10:04:52', '2026-01-14 03:55:02', '2026-07-17 10:04:52'),
(3, 3, NULL, NULL, 'Pepe', '3016070088', 'armandozabala@gmail.com', 'Calle 95 #71-45 Parque Central de Pontevedra Torre 4 Apto 502', '2026-01-14 03:55:13', '2026-01-15', 'pendiente', 'efectivo', '0.00', '0.00', '0.00', '0.00', 'Para lo mas pronto posible queda', 1, NULL, '2026-01-14 03:55:13', '2026-01-14 03:55:13'),
(4, 3, NULL, 2, 'Pepe', '3016070088', 'armandozabala@gmail.com', 'Walgreen\'s Liquor Store, 6626, Collins Avenue', '2026-01-14 04:00:32', '2026-01-13', 'completada', 'efectivo', '90000.00', '0.00', '0.00', '90000.00', NULL, 1, NULL, '2026-01-14 04:00:32', '2026-01-15 01:43:21'),
(5, 3, 4, 1, 'Ecca', '30000000', 'ecca@gmail.com', 'Calle 95', '2026-01-15 00:37:32', '2026-01-16', 'completada', NULL, '90000.00', '0.00', '0.00', '90000.00', 'Entregar', 1, NULL, '2026-01-15 00:37:32', '2026-01-15 01:43:34'),
(6, 1, 8, 15, 'Diana Velázquez Ortiz', '55-1122-3344', 'diana.vo@gmail.com', 'Av. Coyoacán 456, Col. Del Valle Centro, CDMX', '2026-01-15 04:06:50', '2026-01-15', 'completada', NULL, '580.00', '0.00', '0.00', '580.00', 'Tiramiso', 1, NULL, '2026-01-15 04:06:50', '2026-01-15 04:06:55'),
(7, 1, NULL, 19, 'Sofía Castillo Ramos', '55-5566-7788', 'sofia.cr@yahoo.com', 'Av. Álvaro Obregón 890, Col. Roma, CDMX', '2026-01-15 05:00:17', '2026-01-14', 'pendiente', 'efectivo', '450.00', '0.00', '0.00', '450.00', 'Pedido para fiesta', 1, NULL, '2026-01-15 05:00:17', '2026-01-15 05:00:17'),
(8, 1, NULL, 5, 'María García López', '55-1234-5678', 'maria.garcia@gmail.com', 'Av. Reforma 123, Col. Juárez, CDMX', '2026-01-15 05:33:43', '2026-01-14', 'completada', 'efectivo', '520.00', '0.00', '0.00', '520.00', NULL, 1, NULL, '2026-01-15 05:33:43', '2026-01-15 05:33:45'),
(9, 3, 14, 32, 'Ana Sofía Hernández', '55-2345-6789', 'ana.hernandez@hotmail.com', 'Calle Durango 456, Col. Roma Norte, CDMX', '2026-01-16 05:18:32', '2026-01-16', 'completada', NULL, '490.00', '0.00', '0.00', '490.00', NULL, 1, NULL, '2026-01-16 05:18:32', '2026-01-16 05:18:34'),
(10, 3, 15, 50, 'Café La Parroquia', '55-9900-1122', 'compras@cafeparroquia.com', 'Calle Puebla 234, Col. Roma, CDMX', '2026-01-16 05:19:34', '2026-01-16', 'completada', NULL, '480.00', '0.00', '0.00', '480.00', NULL, 1, NULL, '2026-01-16 05:19:34', '2026-01-16 05:19:35'),
(11, 3, 16, 34, 'Carmen Rodríguez Vega', '55-4567-8901', 'carmen.rv@gmail.com', 'Calle Ámsterdam 321, Col. Hipódromo, CDMX', '2026-01-16 05:20:24', '2026-01-16', 'pendiente', NULL, '490.00', '0.00', '0.00', '490.00', NULL, 1, NULL, '2026-01-16 05:20:24', '2026-01-16 05:20:24'),
(12, 3, NULL, 2, 'Driabna', '453535234', 'armandozabala@gmail.com', 'calle 95', '2026-01-19 06:42:59', '2026-01-19', 'pendiente', NULL, '10000000.00', '0.00', '0.00', '10000000.00', 'para el martes', 1, NULL, '2026-01-19 06:42:59', '2026-01-19 06:43:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_items`
--

CREATE TABLE `venta_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `receta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `venta_items`
--

INSERT INTO `venta_items` (`id`, `venta_id`, `receta_id`, `nombre`, `descripcion`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 'Torta 3 Leches Full', 'Torta', 1, '40000.00', '40000.00', '2026-01-14 03:55:02', '2026-01-14 03:55:02'),
(3, 2, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-14 03:55:02', '2026-01-14 03:55:02'),
(4, 3, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-14 03:55:13', '2026-01-14 03:55:13'),
(5, 4, 1, 'Torta de Zanahoria', 'aaaa', 1, '50000.00', '50000.00', '2026-01-14 04:00:32', '2026-01-14 04:00:32'),
(6, 4, 2, 'Torta 3 Leches Full', 'Torta', 1, '40000.00', '40000.00', '2026-01-14 04:00:32', '2026-01-14 04:00:32'),
(7, 5, 2, 'Torta 3 Leches Full', 'Torta', 1, '40000.00', '40000.00', '2026-01-15 00:37:32', '2026-01-15 00:37:32'),
(8, 5, 1, 'Torta de Zanahoria', 'aaaa', 1, '50000.00', '50000.00', '2026-01-15 00:37:32', '2026-01-15 00:37:32'),
(9, 6, 10, 'Pastel Tiramisú', 'Elegante pastel inspirado en el clásico tiramisú italiano con capas de bizcocho, café y mascarpone.', 1, '580.00', '580.00', '2026-01-15 04:06:50', '2026-01-15 04:06:50'),
(10, 6, NULL, 'Producto sin nombre', '', 1, '0.00', '0.00', '2026-01-15 04:06:50', '2026-01-15 04:06:50'),
(11, 7, 4, 'Pastel de Chocolate Clásico', 'Delicioso pastel de chocolate húmedo con cobertura de ganache. Perfecto para cualquier celebración.', 1, '450.00', '450.00', '2026-01-15 05:00:17', '2026-01-15 05:00:17'),
(12, 8, 5, 'Pastel de Fresas con Crema', 'Esponjoso bizcocho de vainilla con capas de crema batida y fresas frescas. Ideal para primavera.', 1, '520.00', '520.00', '2026-01-15 05:33:43', '2026-01-15 05:33:43'),
(13, 9, 17, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', 1, '490.00', '490.00', '2026-01-16 05:18:32', '2026-01-16 05:18:32'),
(14, 10, 16, 'Pastel de Zanahoria con Betún de Queso Crema', 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.', 1, '480.00', '480.00', '2026-01-16 05:19:34', '2026-01-16 05:19:34'),
(15, 11, 17, 'Pastel de Limón con Merengue', 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.', 1, '490.00', '490.00', '2026-01-16 05:20:24', '2026-01-16 05:20:24'),
(16, 12, 3, 'Torta Choco Crema', 'Torta full de chocolate', 1, '10000000.00', '10000000.00', '2026-01-19 06:42:59', '2026-01-19 06:42:59');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clientes_user_id_nombre_index` (`user_id`,`nombre`),
  ADD KEY `clientes_user_id_telefono_index` (`user_id`,`telefono`),
  ADD KEY `clientes_email_index` (`email`);

--
-- Indices de la tabla `cloudinary_images`
--
ALTER TABLE `cloudinary_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cloudinary_images_user_id_modelo_index` (`user_id`,`modelo`);

--
-- Indices de la tabla `factor_conversiones`
--
ALTER TABLE `factor_conversiones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `factor_conversiones_ingrediente_id_unidad_destino_unique` (`ingrediente_id`,`unidad_destino`);

--
-- Indices de la tabla `gastos_fijos`
--
ALTER TABLE `gastos_fijos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gastos_fijos_user_id_nombre_mes_anio_unique` (`user_id`,`nombre`,`mes`,`anio`);

--
-- Indices de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ingredientes_user_id_activo_index` (`user_id`,`activo`);

--
-- Indices de la tabla `materiales`
--
ALTER TABLE `materiales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materiales_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `material_receta`
--
ALTER TABLE `material_receta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `material_receta_receta_id_foreign` (`receta_id`),
  ADD KEY `material_receta_material_id_foreign` (`material_id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `presupuestos_user_id_estado_activo_index` (`user_id`,`estado`,`activo`),
  ADD KEY `presupuestos_user_id_numero_index` (`user_id`,`numero`),
  ADD KEY `presupuestos_cliente_id_numero_pedido_cliente_index` (`cliente_id`,`numero_pedido_cliente`);

--
-- Indices de la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `presupuesto_items_receta_id_foreign` (`receta_id`),
  ADD KEY `presupuesto_items_presupuesto_id_index` (`presupuesto_id`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recetas_user_id_activo_index` (`user_id`,`activo`);

--
-- Indices de la tabla `receta_ingrediente`
--
ALTER TABLE `receta_ingrediente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receta_ingrediente_ingrediente_id_foreign` (`ingrediente_id`),
  ADD KEY `receta_ingrediente_receta_id_ingrediente_id_index` (`receta_id`,`ingrediente_id`);

--
-- Indices de la tabla `receta_pasos`
--
ALTER TABLE `receta_pasos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receta_pasos_receta_id_index` (`receta_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_presupuesto_id_foreign` (`presupuesto_id`),
  ADD KEY `ventas_user_id_estado_activo_index` (`user_id`,`estado`,`activo`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`);

--
-- Indices de la tabla `venta_items`
--
ALTER TABLE `venta_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_items_receta_id_foreign` (`receta_id`),
  ADD KEY `venta_items_venta_id_index` (`venta_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de la tabla `cloudinary_images`
--
ALTER TABLE `cloudinary_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `factor_conversiones`
--
ALTER TABLE `factor_conversiones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=394;

--
-- AUTO_INCREMENT de la tabla `gastos_fijos`
--
ALTER TABLE `gastos_fijos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT de la tabla `materiales`
--
ALTER TABLE `materiales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT de la tabla `material_receta`
--
ALTER TABLE `material_receta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `receta_ingrediente`
--
ALTER TABLE `receta_ingrediente`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT de la tabla `receta_pasos`
--
ALTER TABLE `receta_pasos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=237;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `venta_items`
--
ALTER TABLE `venta_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cloudinary_images`
--
ALTER TABLE `cloudinary_images`
  ADD CONSTRAINT `cloudinary_images_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `factor_conversiones`
--
ALTER TABLE `factor_conversiones`
  ADD CONSTRAINT `factor_conversiones_ingrediente_id_foreign` FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gastos_fijos`
--
ALTER TABLE `gastos_fijos`
  ADD CONSTRAINT `gastos_fijos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD CONSTRAINT `ingredientes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `materiales`
--
ALTER TABLE `materiales`
  ADD CONSTRAINT `materiales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `material_receta`
--
ALTER TABLE `material_receta`
  ADD CONSTRAINT `material_receta_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materiales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `material_receta_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD CONSTRAINT `presupuestos_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `presupuestos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  ADD CONSTRAINT `presupuesto_items_presupuesto_id_foreign` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presupuesto_items_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `receta_ingrediente`
--
ALTER TABLE `receta_ingrediente`
  ADD CONSTRAINT `receta_ingrediente_ingrediente_id_foreign` FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `receta_ingrediente_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `receta_pasos`
--
ALTER TABLE `receta_pasos`
  ADD CONSTRAINT `receta_pasos_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_presupuesto_id_foreign` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_items`
--
ALTER TABLE `venta_items`
  ADD CONSTRAINT `venta_items_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `venta_items_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
