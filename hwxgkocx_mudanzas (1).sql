-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 01-05-2026 a las 07:32:01
-- Versión del servidor: 10.6.20-MariaDB-cll-lve
-- Versión de PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hwxgkocx_mudanzas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_items`
--

CREATE TABLE `categorias_items` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `icono` varchar(50) NOT NULL,
  `orden` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_items`
--

INSERT INTO `categorias_items` (`id`, `nombre`, `icono`, `orden`, `activo`) VALUES
(1, 'Salón', 'salon', 1, 1),
(3, 'Cocina', 'comedor', 3, 1),
(5, 'Dormitorio', 'dormitorios', 5, 1),
(6, 'Baños y aseos', 'banos', 6, 1),
(8, 'Cajas y bultos', 'cajas', 8, 1),
(13, 'Terraza/Jardín', 'jardin', 6, 1),
(14, 'Oficina', 'oficina', 7, 1),
(15, 'Otros', 'cajas', 9, 1),
(18, 'Salon del Bebe', 'habitacion_infantil', 19, 1),
(20, 'Dormitorio infantil', 'dormitorios', 9, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `apellidos` varchar(150) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `telefono_alternativo` varchar(20) DEFAULT NULL,
  `direccion_actual` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `apellidos`, `email`, `telefono`, `telefono_alternativo`, `direccion_actual`, `notas`, `created_at`, `updated_at`) VALUES
(8, 'MARIO RAUL', 'ESTRELLA', 'antonellabrunocerqueiras@gmail.com', '665721145', '611583306', NULL, '', '2025-11-10 09:59:59', '2025-12-05 13:48:38'),
(31, 'claudia', 'saura', 'saura1970@hormail.com', '673487478', '', NULL, 'por favor sean cumplidores, y no envien vagos', '2025-12-04 12:36:03', '2025-12-04 12:36:03'),
(32, 'antonella', 'bruno', 'antonellabruno212014@gmail.com', '653512568', '', NULL, '', '2025-12-07 23:33:20', '2025-12-07 23:33:20'),
(33, 'Test', 'Test', 'nochesdigitales@gmail.com', '661507245', '', NULL, '', '2025-12-12 15:39:19', '2026-03-18 12:33:04'),
(34, 'Juan Manuel', 'Soler lujano', 'dartagnanlujano@gmail.com', '688300177', '677249974', NULL, '', '2025-12-18 14:41:48', '2025-12-18 14:51:04'),
(35, 'marifran', 'fuentes', 'ARTECREATIVO15@GMAIL.COM', '632255738', '632255738', NULL, '', '2025-12-19 14:17:40', '2025-12-19 14:17:40'),
(36, 'Angela', 'Sanz hucha', 'angelasanz_1@hotmail.com', '722317826', '', NULL, '2 trasteros', '2025-12-19 21:43:21', '2025-12-19 21:43:21'),
(37, 'Hunayda', 'Bumedien', 'hunaydabha@gmail.com', '652422642', '617934737', NULL, '', '2025-12-28 11:30:45', '2025-12-28 11:30:45'),
(38, 'Coral', 'Martínez García', 'coralmarga@gmail.com', '663270231', '640588059', NULL, '', '2025-12-30 10:15:00', '2025-12-30 10:15:00'),
(39, 'Angel', 'Abad Troyano', 'angelabadtroyano@icloud.com', '640885198', '', NULL, 'Llamar a partir de las 09:00', '2026-01-07 22:18:06', '2026-01-07 22:18:06'),
(40, 'Maria Jose', 'Rueda Truncer', 'ruedatruncer@icloud.com', '619917526', '', NULL, '', '2026-01-18 13:18:30', '2026-01-18 13:41:42'),
(41, 'Jose Luis', 'Sarria Lomeña', 'joseluissarria94@gmail.com', '697998014', '654511383', NULL, '', '2026-01-21 21:24:56', '2026-01-21 21:24:56'),
(42, 'test', 'test', 'juandelaguila@datadicoco.com', '66666525', '', NULL, '', '2026-01-22 12:42:36', '2026-01-22 12:42:36'),
(43, 'Pablo', 'García', 'pablo@gmail.com', '660586065', '333333333', NULL, '', '2026-01-26 09:15:34', '2026-01-26 09:15:34'),
(44, 'test', 'test', 'juan@datadicoco.com', '66666525', '', NULL, '', '2026-02-02 12:19:54', '2026-02-02 12:19:54'),
(45, 'prueba', 'teste', 'prueba@gmail.com', '1198765432', '123456789', NULL, 'prueba', '2026-02-02 12:49:47', '2026-02-02 12:49:47'),
(46, 'Anthony', 'Baleato', 'a.baleato.farrow@gmail.com', '669857955', '696421951', NULL, 'Queremos presupuesto para mudanza en el mismo dia de uno a otro piso de alquiler.', '2026-02-05 19:44:38', '2026-02-05 19:44:38'),
(47, 'Juan Alberto', 'Fernandez', 'juanguastini@outlook.com', '633159695', '', NULL, '', '2026-02-09 10:07:04', '2026-02-09 10:07:04'),
(48, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', NULL, '', '2026-02-09 12:57:43', '2026-04-17 18:10:40'),
(49, 'Ana', 'Moreno', 'amorcan872@gmail.com', '654745491', '', NULL, 'Buenos días, el número de jacas lo he puesto sin saber. Tengo muchísimos libros, y es lo que más complicado me resulta para calcular, tengo dos sofás (uno de tres y otro de 2 plazas), ropa y zapatos de de una persona y artículos de una cocina (vajilla y algunos pequeños electrodomésticos como microondas, cafetera, hervidora, lo demás se queda en la casa), 4 estanterías tipo expedit de Ikea.\r\nEn el edificio donde vivo ahora no hay ascensor (son tres plantas) y lo llevaremos a un trastero donde me voy a comprar un piso (se entra por el aparcamiento y este da al trastero). \r\nPara el 27 tengo que tener todo ya fuera porque firmo la venta (esa semana el 25/26  febrero sería perfecto). Si pueden antes, cualquier día de esa semana que estaré libre. \r\nMuchas gracias', '2026-02-15 10:01:38', '2026-02-15 10:01:38'),
(50, 'Pilar', 'García Sanz', 'pilar.garcia.28@gmail.com', '627545916', '659272515', NULL, 'La fecha y hora es aprox. Hay ascensor en destino. En la recogida es un bajo, se puede aparcar bien en la puerta de calle o dentro de urbanización. Las cajas son aprox.', '2026-02-17 17:15:11', '2026-02-17 17:15:11'),
(51, 'Maricarmen', 'Herrera Gutierrez', 'maricarmen8349@gmail.com', '677745576', '', NULL, '', '2026-03-10 14:24:35', '2026-03-10 14:24:35'),
(52, 'Test', 'Test', 'rafa.guerrero@datadicoco.com', '600000000', '', NULL, '', '2026-03-11 01:10:30', '2026-03-11 01:10:30'),
(53, 'Gemma', 'Martin', 'gemmam073@gmail.com', '618875489', '', NULL, '', '2026-03-19 22:08:44', '2026-03-19 22:08:44'),
(54, 'Antonio', 'Moreno Postigo', 'antonio777mp@gmail.com', '641614326', '641614326', NULL, 'Transportar 27 placas Sandwich y varias cosas más', '2026-03-26 02:46:10', '2026-03-26 02:46:10'),
(55, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', NULL, '', '2026-04-02 12:01:17', '2026-04-02 12:01:17'),
(56, 'Maje', 'Muñiz', 'majemsevilla@gmail.com', '654025362', '', NULL, '', '2026-04-09 11:11:26', '2026-04-09 11:11:26'),
(57, 'Ana Rita', 'Ferreira Ramos', 'ritaferreirar@gmail.com', '615976219', '', NULL, '', '2026-04-14 23:20:23', '2026-04-14 23:20:23'),
(58, 'Carolina', 'Tardaguila', 'amycvargas@gmail.com', '662467230', '662467230', NULL, '', '2026-04-20 05:53:36', '2026-04-20 05:53:36'),
(59, 'María', 'Claros', 'amerinoclaros@gmail.com', '610614307', '', NULL, '', '2026-04-20 16:10:27', '2026-04-20 16:10:27'),
(60, 'Test', 'Test', 'test@gmail.com', '600000000', '', NULL, '', '2026-04-21 09:29:25', '2026-04-21 09:29:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `codigos_postales`
--

CREATE TABLE `codigos_postales` (
  `id` int(11) NOT NULL,
  `codigo_postal` varchar(5) NOT NULL,
  `localidad` varchar(100) NOT NULL,
  `provincia_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `codigos_postales`
--

INSERT INTO `codigos_postales` (`id`, `codigo_postal`, `localidad`, `provincia_id`) VALUES
(1, '28001', 'Madrid', 1),
(2, '28002', 'Madrid', 1),
(3, '28003', 'Madrid', 1),
(4, '28004', 'Madrid', 1),
(5, '28005', 'Madrid', 1),
(6, '28006', 'Madrid', 1),
(7, '28007', 'Madrid', 1),
(8, '28008', 'Madrid', 1),
(9, '28009', 'Madrid', 1),
(10, '28010', 'Madrid', 1),
(11, '29001', 'Málaga', 5),
(12, '29002', 'Málaga', 5),
(13, '29003', 'Málaga', 5),
(14, '29004', 'Málaga', 5),
(15, '29005', 'Málaga', 5),
(16, '29006', 'Málaga', 5),
(17, '29007', 'Málaga', 5),
(18, '29008', 'Málaga', 5),
(19, '29009', 'Málaga', 5),
(20, '29010', 'Málaga', 5),
(21, '28011', 'Madrid', 1),
(22, '28012', 'Madrid', 1),
(23, '28013', 'Madrid', 1),
(24, '28014', 'Madrid', 1),
(25, '28015', 'Madrid', 1),
(26, '28016', 'Madrid', 1),
(27, '28020', 'Madrid', 1),
(28, '28025', 'Madrid', 1),
(29, '28030', 'Madrid', 1),
(30, '28035', 'Madrid', 1),
(31, '28040', 'Madrid', 1),
(32, '28050', 'Madrid', 1),
(33, '28100', 'Alcobendas', 1),
(34, '28220', 'Majadahonda', 1),
(35, '28230', 'Las Rozas', 1),
(36, '28240', 'Hoyo de Manzanares', 1),
(37, '28290', 'Las Matas', 1),
(38, '28300', 'Aranjuez', 1),
(39, '28400', 'Collado Villalba', 1),
(40, '28500', 'Arganda del Rey', 1),
(41, '08001', 'Barcelona', 2),
(42, '08002', 'Barcelona', 2),
(51, '28011', 'Madrid', 1),
(52, '28012', 'Madrid', 1),
(53, '28013', 'Madrid', 1),
(54, '28014', 'Madrid', 1),
(55, '28015', 'Madrid', 1),
(56, '28016', 'Madrid', 1),
(57, '28020', 'Madrid', 1),
(58, '28025', 'Madrid', 1),
(59, '28030', 'Madrid', 1),
(60, '28035', 'Madrid', 1),
(61, '28040', 'Madrid', 1),
(62, '28050', 'Madrid', 1),
(63, '28100', 'Alcobendas', 1),
(64, '28220', 'Majadahonda', 1),
(65, '28230', 'Las Rozas', 1),
(66, '28240', 'Hoyo de Manzanares', 1),
(67, '28290', 'Las Matas', 1),
(68, '28300', 'Aranjuez', 1),
(69, '28400', 'Collado Villalba', 1),
(70, '28500', 'Arganda del Rey', 1),
(71, '08001', 'Barcelona', 2),
(72, '08002', 'Barcelona', 2),
(81, '28011', 'Madrid', 1),
(82, '28012', 'Madrid', 1),
(83, '28013', 'Madrid', 1),
(84, '28014', 'Madrid', 1),
(85, '28015', 'Madrid', 1),
(86, '28016', 'Madrid', 1),
(87, '28020', 'Madrid', 1),
(88, '28025', 'Madrid', 1),
(89, '28030', 'Madrid', 1),
(90, '28035', 'Madrid', 1),
(91, '28040', 'Madrid', 1),
(92, '28050', 'Madrid', 1),
(93, '28100', 'Alcobendas', 1),
(94, '28220', 'Majadahonda', 1),
(95, '28230', 'Las Rozas', 1),
(96, '28240', 'Hoyo de Manzanares', 1),
(97, '28290', 'Las Matas', 1),
(98, '28300', 'Aranjuez', 1),
(99, '28400', 'Collado Villalba', 1),
(100, '28500', 'Arganda del Rey', 1),
(101, '08001', 'Barcelona', 2),
(102, '08002', 'Barcelona', 2),
(103, '08003', 'Barcelona', 2),
(104, '08004', 'Barcelona', 2),
(105, '08005', 'Barcelona', 2),
(106, '08006', 'Barcelona', 2),
(107, '08007', 'Barcelona', 2),
(108, '08008', 'Barcelona', 2),
(109, '08009', 'Barcelona', 2),
(110, '08010', 'Barcelona', 2),
(111, '08011', 'Barcelona', 2),
(112, '08012', 'Barcelona', 2),
(113, '08013', 'Barcelona', 2),
(114, '08014', 'Barcelona', 2),
(115, '08015', 'Barcelona', 2),
(116, '08016', 'Barcelona', 2),
(117, '08017', 'Barcelona', 2),
(118, '08018', 'Barcelona', 2),
(119, '08019', 'Barcelona', 2),
(120, '08020', 'Barcelona', 2),
(121, '46001', 'Valencia', 3),
(122, '46002', 'Valencia', 3),
(123, '46003', 'Valencia', 3),
(124, '46004', 'Valencia', 3),
(125, '46005', 'Valencia', 3),
(126, '46006', 'Valencia', 3),
(127, '46007', 'Valencia', 3),
(128, '46008', 'Valencia', 3),
(129, '46009', 'Valencia', 3),
(130, '46010', 'Valencia', 3),
(131, '46011', 'Valencia', 3),
(132, '46012', 'Valencia', 3),
(133, '46013', 'Valencia', 3),
(134, '46014', 'Valencia', 3),
(135, '46015', 'Valencia', 3),
(136, '41001', 'Sevilla', 4),
(137, '41002', 'Sevilla', 4),
(138, '41003', 'Sevilla', 4),
(139, '41004', 'Sevilla', 4),
(140, '41005', 'Sevilla', 4),
(141, '41006', 'Sevilla', 4),
(142, '41007', 'Sevilla', 4),
(143, '41008', 'Sevilla', 4),
(144, '41009', 'Sevilla', 4),
(145, '41010', 'Sevilla', 4),
(146, '41011', 'Sevilla', 4),
(147, '41012', 'Sevilla', 4),
(148, '41013', 'Sevilla', 4),
(149, '41014', 'Sevilla', 4),
(150, '41015', 'Sevilla', 4),
(151, '29011', 'Málaga', 5),
(152, '29012', 'Málaga', 5),
(153, '29013', 'Málaga', 5),
(154, '29014', 'Málaga', 5),
(155, '29015', 'Málaga', 5),
(156, '29016', 'Málaga', 5),
(157, '29017', 'Málaga', 5),
(158, '29018', 'Málaga', 5),
(159, '29590', 'Málaga', 5),
(160, '29600', 'Marbella', 5),
(161, '29620', 'Torremolinos', 5),
(162, '29630', 'Benalmádena', 5),
(163, '29640', 'Fuengirola', 5),
(164, '29650', 'Mijas', 5),
(165, '03001', 'Alicante', 6),
(166, '03002', 'Alicante', 6),
(167, '03003', 'Alicante', 6),
(168, '03004', 'Alicante', 6),
(169, '03005', 'Alicante', 6),
(170, '03006', 'Alicante', 6),
(171, '03007', 'Alicante', 6),
(172, '03008', 'Alicante', 6),
(173, '03009', 'Alicante', 6),
(174, '03010', 'Alicante', 6),
(175, '03011', 'Alicante', 6),
(176, '03012', 'Alicante', 6),
(177, '03013', 'Alicante', 6),
(178, '03014', 'Alicante', 6),
(179, '03015', 'Alicante', 6),
(180, '50001', 'Zaragoza', 7),
(181, '50002', 'Zaragoza', 7),
(182, '50003', 'Zaragoza', 7),
(183, '50004', 'Zaragoza', 7),
(184, '50005', 'Zaragoza', 7),
(185, '50006', 'Zaragoza', 7),
(186, '50007', 'Zaragoza', 7),
(187, '50008', 'Zaragoza', 7),
(188, '50009', 'Zaragoza', 7),
(189, '50010', 'Zaragoza', 7),
(190, '50011', 'Zaragoza', 7),
(191, '50012', 'Zaragoza', 7),
(192, '50013', 'Zaragoza', 7),
(193, '50014', 'Zaragoza', 7),
(194, '50015', 'Zaragoza', 7),
(195, '30001', 'Murcia', 8),
(196, '30002', 'Murcia', 8),
(197, '30003', 'Murcia', 8),
(198, '30004', 'Murcia', 8),
(199, '30005', 'Murcia', 8),
(200, '30006', 'Murcia', 8),
(201, '30007', 'Murcia', 8),
(202, '30008', 'Murcia', 8),
(203, '30009', 'Murcia', 8),
(204, '30010', 'Murcia', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizaciones`
--

CREATE TABLE `cotizaciones` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `referencia` varchar(20) NOT NULL,
  `recogida_codigo_postal` varchar(5) NOT NULL,
  `recogida_direccion` text NOT NULL,
  `recogida_localidad` varchar(100) NOT NULL,
  `recogida_provincia` varchar(100) NOT NULL,
  `recogida_tipo_propiedad_id` int(11) NOT NULL,
  `entrega_codigo_postal` varchar(5) NOT NULL,
  `entrega_direccion` text NOT NULL,
  `entrega_localidad` varchar(100) NOT NULL,
  `entrega_provincia` varchar(100) NOT NULL,
  `entrega_tipo_propiedad_id` int(11) NOT NULL,
  `fecha_mudanza` varchar(20) DEFAULT NULL,
  `hora_mudanza` time DEFAULT NULL COMMENT 'Hora programada para la mudanza (8:00 AM - 8:00 PM)',
  `sin_fecha` tinyint(1) DEFAULT 0,
  `ayudante_extra` tinyint(1) DEFAULT 0,
  `costo_ayudante` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `total_final` decimal(10,2) DEFAULT 0.00,
  `metodo_pago` enum('paypal','destino','redsys') DEFAULT NULL,
  `tipo_pago` enum('completo','reserva') DEFAULT 'completo' COMMENT 'Tipo de pago: completo (con descuento) o reserva (30%-70%)',
  `descuento_aplicado` decimal(10,2) DEFAULT 0.00 COMMENT 'Monto del descuento aplicado (10% para pago completo)',
  `total_con_descuento` decimal(10,2) DEFAULT 0.00 COMMENT 'Total después de aplicar descuento',
  `monto_reserva` decimal(10,2) DEFAULT 0.00 COMMENT 'Monto de la reserva (30% del total)',
  `monto_pendiente` decimal(10,2) DEFAULT 0.00 COMMENT 'Monto pendiente de pago (70% restante)',
  `reserva_pagada` tinyint(1) DEFAULT 0 COMMENT 'Indica si la reserva fue pagada',
  `fecha_pago_reserva` datetime DEFAULT NULL COMMENT 'Fecha de pago de la reserva',
  `saldo_pagado` tinyint(1) DEFAULT 0 COMMENT 'Indica si el saldo fue pagado',
  `fecha_pago_saldo` datetime DEFAULT NULL COMMENT 'Fecha de pago del saldo',
  `estado_pago` enum('pendiente','pagado','fallido','pago_rechazado') DEFAULT 'pendiente',
  `codigo_autorizacion_pago` varchar(20) DEFAULT NULL COMMENT 'Código de autorización de REDSYS',
  `tarjeta_ultimos_digitos` varchar(4) DEFAULT NULL COMMENT 'Últimos 4 dígitos de la tarjeta',
  `fecha_pago` datetime DEFAULT NULL COMMENT 'Fecha y hora en que se completó el pago',
  `codigo_error_pago` varchar(10) DEFAULT NULL COMMENT 'Código de error de REDSYS si el pago falla',
  `distancia_km` decimal(10,2) DEFAULT NULL,
  `costo_distancia` decimal(10,2) DEFAULT 0.00,
  `costo_servicios` decimal(10,2) DEFAULT 0.00,
  `total_metros_cubicos` decimal(10,2) DEFAULT 0.00 COMMENT 'Total de metros cuadrados de todos los artículos',
  `costo_transporte_extra` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo adicional si excede 25 m² (€100)',
  `costo_embalaje` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo de embalaje de artículos',
  `costo_montaje` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo de montaje de artículos (€30 por artículo)',
  `costo_desmontaje` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo de desmontaje de artículos (€20 por artículo)',
  `tiempo_estimado_horas` decimal(5,2) DEFAULT NULL,
  `estado` enum('borrador','pendiente','confirmada','completada','cancelada','confirmado','bloqueado_admin') DEFAULT 'borrador',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `recogida_tiene_ascensor` tinyint(1) DEFAULT 0,
  `recogida_piso` int(11) DEFAULT 0,
  `entrega_tiene_ascensor` tinyint(1) DEFAULT 0,
  `entrega_piso` int(11) DEFAULT 0,
  `costo_escalera_origen` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo por escaleras en dirección de origen',
  `costo_escalera_destino` decimal(10,2) DEFAULT 0.00 COMMENT 'Costo por escaleras en dirección de destino',
  `acceso_origen_tipo` enum('ascensor','escalera','pie_calle') DEFAULT 'ascensor' COMMENT 'Tipo de acceso en origen',
  `acceso_destino_tipo` enum('ascensor','escalera','pie_calle') DEFAULT 'ascensor' COMMENT 'Tipo de acceso en destino',
  `piso_origen_numero` int(11) DEFAULT 0 COMMENT 'Número de piso en origen (0 = planta baja)',
  `piso_destino_numero` int(11) DEFAULT 0 COMMENT 'Número de piso en destino (0 = planta baja)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizaciones`
--

INSERT INTO `cotizaciones` (`id`, `cliente_id`, `referencia`, `recogida_codigo_postal`, `recogida_direccion`, `recogida_localidad`, `recogida_provincia`, `recogida_tipo_propiedad_id`, `entrega_codigo_postal`, `entrega_direccion`, `entrega_localidad`, `entrega_provincia`, `entrega_tipo_propiedad_id`, `fecha_mudanza`, `hora_mudanza`, `sin_fecha`, `ayudante_extra`, `costo_ayudante`, `subtotal`, `total_final`, `metodo_pago`, `tipo_pago`, `descuento_aplicado`, `total_con_descuento`, `monto_reserva`, `monto_pendiente`, `reserva_pagada`, `fecha_pago_reserva`, `saldo_pagado`, `fecha_pago_saldo`, `estado_pago`, `codigo_autorizacion_pago`, `tarjeta_ultimos_digitos`, `fecha_pago`, `codigo_error_pago`, `distancia_km`, `costo_distancia`, `costo_servicios`, `total_metros_cubicos`, `costo_transporte_extra`, `costo_embalaje`, `costo_montaje`, `costo_desmontaje`, `tiempo_estimado_horas`, `estado`, `created_at`, `updated_at`, `recogida_tiene_ascensor`, `recogida_piso`, `entrega_tiene_ascensor`, `entrega_piso`, `costo_escalera_origen`, `costo_escalera_destino`, `acceso_origen_tipo`, `acceso_destino_tipo`, `piso_origen_numero`, `piso_destino_numero`) VALUES
(142, 32, '20251212212392', 'Calle', 'C. Marqués de Larios, Distrito Centro, Málaga, España', 'Málaga', 'Málaga', 2, 'Calle', 'Calle del Laurel, 26001 Logroño, La Rioja, España', '0', 'La Rioja', 7, '2025-12-15', '12:00:00', 0, 0, 0.00, 78.88, 1268.04, 'destino', 'reserva', 0.00, 1268.04, 380.41, 887.63, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1109.16, 1109.16, 0.00, 3.16, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-12 13:38:44', '2025-12-12 13:38:44', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(144, 34, '20251218939194', 'Calle', 'C. Almería, Málaga-Este, Málaga, España', 'Málaga', 'Málaga', 7, 'Carre', 'Ctra. Cártama Pueblo a Estac, 29570 Cártama, Málaga, España', '0', 'Málaga', 2, '2025-12-22', '12:00:00', 0, 0, 0.00, 0.00, 122.77, 'destino', 'reserva', 0.00, 122.77, 36.83, 85.94, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 42.77, 42.77, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-18 14:41:48', '2025-12-18 14:41:48', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(145, 34, '20251218896194', 'Calle', 'C. Almería, Málaga-Este, Málaga, España', 'Málaga', 'Málaga', 7, 'Calle', 'C. Mariano Jose de Larra, 29580 Estación de Cártama, Málaga, España', '0', 'Málaga', 5, '2025-12-22', '16:00:00', 0, 0, 0.00, 0.00, 122.64, 'destino', 'completo', 12.26, 110.38, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 42.64, 42.64, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 'confirmada', '2025-12-18 14:51:04', '2025-12-18 15:10:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(146, 35, '20251219981443', 'Calle', 'C. Cuarteles, 51, Distrito Centro, 29002 Málaga, España', 'Málaga', 'Málaga', 7, 'Calle', 'C. Ing. de la Torre Acosta, Málaga, España', '0', 'Málaga', 13, '2025-12-20', '12:00:00', 0, 0, 0.00, 8.14, 89.83, 'destino', 'completo', 8.98, 80.85, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1.69, 1.69, 0.00, 0.33, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-19 14:17:40', '2025-12-19 14:17:40', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(171, NULL, 'BLOQ-1766163442-9652', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(172, NULL, 'BLOQ-1766163442-1814', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(173, NULL, 'BLOQ-1766163442-1855', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(174, NULL, 'BLOQ-1766163442-5956', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(175, NULL, 'BLOQ-1766163442-5143', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(176, NULL, 'BLOQ-1766163442-2775', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2025-12-25', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:22', '2025-12-19 16:57:22', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(177, NULL, 'BLOQ-1766163455-9500', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(178, NULL, 'BLOQ-1766163455-8319', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(179, NULL, 'BLOQ-1766163455-5739', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(180, NULL, 'BLOQ-1766163455-5229', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(181, NULL, 'BLOQ-1766163455-5251', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(182, NULL, 'BLOQ-1766163455-6910', '00000', 'Festivo', 'Sistema', 'Sistema', 1, '00000', 'Festivo', 'Sistema', 'Sistema', 1, '2026-01-01', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:35', '2025-12-19 16:57:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(183, NULL, 'BLOQ-1766163465-8971', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(184, NULL, 'BLOQ-1766163465-3257', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(185, NULL, 'BLOQ-1766163465-3216', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(186, NULL, 'BLOQ-1766163465-3955', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(187, NULL, 'BLOQ-1766163465-6357', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(188, NULL, 'BLOQ-1766163465-5033', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-01-09', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 16:57:45', '2025-12-19 16:57:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(213, NULL, 'BLOQ-1766179432-7441', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(214, NULL, 'BLOQ-1766179432-4590', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(215, NULL, 'BLOQ-1766179432-9760', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(216, NULL, 'BLOQ-1766179432-9800', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(217, NULL, 'BLOQ-1766179432-4107', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(218, NULL, 'BLOQ-1766179432-4868', '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '00000', 'Vacaciones', 'Sistema', 'Sistema', 1, '2025-12-12', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-19 21:23:52', '2025-12-19 21:23:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(233, 36, '20251219396422', 'Aveni', 'Av. Manilva, 9, 29692 Manilva, Málaga, España', 'Manilva', 'Málaga', 4, 'Aveni', 'Av. Cruz de Juárez, Nte. Sierra, 14006 Córdoba, España', '0', 'Córdoba', 2, '2026-01-06', '08:00:00', 0, 1, 85.00, 163.75, 658.09, 'destino', 'completo', 65.81, 592.28, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 329.03, 329.03, 0.00, 6.55, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-19 21:43:21', '2025-12-19 21:43:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(244, 37, '20251228090134', 'Calle', 'C. la Testa, 18690, Granada, España', '', 'Granada', 7, 'Calle', 'C. Carreterías, 20, 18200 Maracena, Granada, España', '0', 'Granada', 3, '2025-12-29', '08:00:00', 0, 1, 69.00, 118.75, 391.55, 'destino', 'completo', 39.16, 352.39, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 123.24, 123.24, 0.00, 4.75, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-28 11:30:45', '2025-12-28 11:30:45', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(245, NULL, 'BLOQ-1767008030-4232', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(246, NULL, 'BLOQ-1767008030-6651', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(247, NULL, 'BLOQ-1767008030-7021', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(248, NULL, 'BLOQ-1767008030-1863', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(249, NULL, 'BLOQ-1767008030-9835', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(250, NULL, 'BLOQ-1767008030-8296', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-01-07', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2025-12-29 11:33:50', '2025-12-29 11:33:50', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(251, 38, '20251230502007', 'Plaça', 'Plaça del Centre, 08014 Barcelona, España', 'Barcelona', 'Barcelona', 7, 'Camin', 'Cam. de la Confederación, 29770, Málaga, España', '0', 'Málaga', 2, '2026-01-22', '10:00:00', 0, 2, 393.00, 481.75, 2172.16, 'destino', 'completo', 217.22, 1954.94, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1217.19, 1217.19, 0.00, 19.27, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2025-12-30 10:15:00', '2025-12-30 10:15:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(252, 39, '20260107029516', 'Calle', 'C. Zamora, 14, 29700 Vélez-Málaga, Málaga, España', 'Vélez-Málaga', 'Málaga', 2, 'Calle', 'C. Fraguas, 17, 45589 Caleruela, Toledo, España', '0', 'Toledo', 2, '2026-01-19', '10:00:00', 0, 1, 28.00, 2.50, 796.61, 'destino', 'completo', 79.66, 716.95, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 685.23, 685.23, 0.00, 0.10, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-01-07 22:18:06', '2026-01-07 22:18:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(271, NULL, 'BLOQ-1768079392-8297', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(272, NULL, 'BLOQ-1768079392-6647', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(273, NULL, 'BLOQ-1768079392-7831', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(274, NULL, 'BLOQ-1768079392-9820', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(275, NULL, 'BLOQ-1768079392-5409', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(276, NULL, 'BLOQ-1768079392-9136', '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '00000', 'Mantenimiento', 'Sistema', 'Sistema', 1, '2026-01-12', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-10 21:09:52', '2026-01-10 21:09:52', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(277, NULL, 'BLOQ-1768215795-5099', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(278, NULL, 'BLOQ-1768215795-4968', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(279, NULL, 'BLOQ-1768215795-6097', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(280, NULL, 'BLOQ-1768215795-2883', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(281, NULL, 'BLOQ-1768215795-1356', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(282, NULL, 'BLOQ-1768215795-7633', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-13', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:15', '2026-01-12 11:03:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(283, NULL, 'BLOQ-1768215803-1090', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(284, NULL, 'BLOQ-1768215803-1994', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(285, NULL, 'BLOQ-1768215803-6849', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(286, NULL, 'BLOQ-1768215803-2591', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(287, NULL, 'BLOQ-1768215803-8652', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(288, NULL, 'BLOQ-1768215803-2036', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-01-19', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-01-12 11:03:23', '2026-01-12 11:03:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(295, 40, '20260118188435', 'Av. G', 'Av. Guadarrama, 20, 28220 Majadahonda, Madrid, España', 'Majadahonda', 'Madrid', 9, 'Calle', 'C. Artemisa, 29100, Málaga, España', '0', 'Málaga', 2, '2026-01-18', '18:00:00', 0, 2, 49.00, 21.39, 864.18, 'destino', 'completo', 86.42, 777.76, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 742.82, 742.82, 0.00, 0.86, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-01-18 13:18:30', '2026-01-18 13:18:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(296, 40, '20260118239126', 'Aveni', 'Av. Guadarrama, 20, 28220 Majadahonda, Madrid, España', 'Majadahonda', 'Madrid', 9, 'Calle', 'C. Artemisa, 6, 29100 Coín, Málaga, España', '0', 'Málaga', 2, '2026-01-20', '12:00:00', 0, 2, 49.00, 20.00, 861.82, 'destino', 'completo', 86.18, 775.64, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 742.82, 742.82, 0.00, 0.80, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-01-18 13:41:42', '2026-01-18 13:41:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(297, 41, '20260121688525', 'Calle', 'C. Magnolio, 29603 Marbella, Málaga, España', 'Marbella', 'Málaga', 7, 'Polig', 'Poligono Industrial Llanos Negro, 29689, Málaga, España', '0', 'Málaga', 10, '2026-02-02', '08:00:00', 0, 1, 244.00, 457.50, 975.03, 'destino', 'completo', 97.50, 877.53, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 33.41, 33.41, 190.00, 18.30, 0.00, 190.00, 0.00, 0.00, 0.00, '', '2026-01-21 21:24:56', '2026-01-21 21:24:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(299, 43, '20260126169307', 'Aveni', 'Av. Málaga, 29400 Ronda, Málaga, España', 'Ronda', 'Málaga', 2, 'Calle', 'C. Malaga, 14640 Villa del Río, Córdoba, España', '0', 'Córdoba', 2, '2026-01-27', '16:00:00', 0, 0, 0.00, 50.00, 371.05, 'destino', 'completo', 37.11, 333.94, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 271.05, 271.05, 0.00, 2.00, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-01-26 09:15:34', '2026-01-26 09:15:34', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(300, 41, '20260126277823', 'Calle', 'C. Magnolio, 29603 Marbella, Málaga, España', 'Marbella', 'Málaga', 7, 'Calle', 'C. San Pedro de Alcantara, 29601 Marbella, Málaga, España', '0', 'Málaga', 10, '2026-03-06', '08:00:00', 0, 0, 0.00, 538.00, 592.03, 'destino', 'completo', 59.20, 532.83, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 4.03, 4.03, 0.00, 21.52, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-01-26 10:00:14', '2026-01-26 10:00:14', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(312, 46, '20260205597209', 'Aveni', 'Av. Octavio Paz, 12, Puerto de la Torre, 29190 Málaga, España', 'Málaga', 'Málaga', 12, 'Calle', 'C. Astrea, 12, Puerto de la Torre, 29190 Málaga, España', '0', 'Málaga', 9, '2026-03-02', '12:00:00', 0, 2, 109.00, 106.25, 270.96, 'destino', 'completo', 27.10, 243.86, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 5.33, 5.33, 0.00, 4.25, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-02-05 19:44:38', '2026-02-05 19:44:38', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(313, 32, '20260205875933', 'Mala ', 'Mala Estrata, Basurto-Zorroza, 48012 Bilbao, Vizcaya, España', 'Bilbao', 'Vizcaya', 2, 'Calle', 'C. de Azcoitia, Carabanchel, 28044 Madrid, España', '0', 'Madrid', 2, '2026-02-06', '08:00:00', 0, 0, 0.00, 31.25, 681.53, 'destino', 'completo', 68.15, 613.38, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 540.28, 540.28, 60.00, 1.25, 0.00, 0.00, 60.00, 0.00, 0.00, '', '2026-02-05 19:53:46', '2026-02-05 19:53:46', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(314, 47, '20260209175242', 'Aveni', 'Av. las Palmeras, 82, 29630 Benalmádena, Málaga, España', 'Benalmádena', 'Málaga', 2, 'Calle', 'C. Río Seco, 29651 Las Lagunas de Mijas, Málaga, España', '0', 'Málaga', 8, '2026-02-09', '10:00:00', 0, 2, 270.00, 146.00, 678.43, 'destino', 'completo', 67.84, 610.59, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 22.23, 22.23, 0.00, 5.84, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-02-09 10:07:04', '2026-02-09 10:07:04', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(315, 48, '20260209437456', 'Cale ', 'Cale D los Pinos, 29604 Marbella, Málaga, España', 'Marbella', 'Málaga', 2, 'Calle', 'C. de Azcoitia, Carabanchel, 28044 Madrid, España', '0', 'Madrid', 2, '2026-02-18', '08:00:00', 0, 1, 55.00, 108.00, 953.39, 'destino', 'completo', 95.34, 858.05, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 740.09, 740.09, 0.00, 4.32, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-02-09 12:57:43', '2026-02-09 12:57:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(316, 49, '20260215102952', 'Calle', 'C/ El Espinar, 1, 29640 Fuengirola, Málaga, España', 'Fuengirola', 'Málaga', 5, 'Calle', 'C. Quilla, Benalmádena, Málaga, España', '0', 'Málaga', 10, '2026-02-26', '12:00:00', 0, 2, 85.00, 62.15, 221.69, 'destino', 'completo', 22.17, 199.52, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 14.04, 14.04, 0.00, 2.49, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-02-15 10:01:38', '2026-02-15 10:01:38', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(317, 50, '20260217009732', 'Calle', 'C. Ágave, 3, 29639 Benalmádena, Málaga, España', 'Benalmádena', 'Málaga', 2, 'P.º d', 'P.º del Arenal, 15, 15940 A Pobra do Caramiñal, La Coruña, España', '0', 'La Coruña', 9, '2026-02-25', '12:00:00', 0, 1, 79.00, 168.51, 1642.29, 'destino', 'completo', 164.23, 1478.06, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1333.80, 1333.80, 0.00, 6.74, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-02-17 17:15:11', '2026-02-17 17:15:11', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(330, NULL, 'BLOQ-1771350660-1104', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(331, NULL, 'BLOQ-1771350660-9458', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(332, NULL, 'BLOQ-1771350660-1356', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(333, NULL, 'BLOQ-1771350660-8036', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(334, NULL, 'BLOQ-1771350660-2061', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(335, NULL, 'BLOQ-1771350660-8252', '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '00000', 'Ocupado', 'Sistema', 'Sistema', 1, '2026-02-27', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-02-17 17:51:00', '2026-02-17 17:51:00', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(345, NULL, 'BLOQ-1773225915-5231', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(346, NULL, 'BLOQ-1773225915-2659', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(347, NULL, 'BLOQ-1773225915-7228', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(348, NULL, 'BLOQ-1773225915-4917', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(349, NULL, 'BLOQ-1773225915-8191', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(350, NULL, 'BLOQ-1773225915-4703', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-26', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:15', '2026-03-11 10:45:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(351, NULL, 'BLOQ-1773225925-8219', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(352, NULL, 'BLOQ-1773225925-3000', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(353, NULL, 'BLOQ-1773225925-2356', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(354, NULL, 'BLOQ-1773225925-2149', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(355, NULL, 'BLOQ-1773225925-7194', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(356, NULL, 'BLOQ-1773225925-6876', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '0202-03-25', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:25', '2026-03-11 10:45:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(357, NULL, 'BLOQ-1773225935-8888', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(358, NULL, 'BLOQ-1773225935-3015', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(359, NULL, 'BLOQ-1773225935-4243', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(360, NULL, 'BLOQ-1773225935-9215', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(361, NULL, 'BLOQ-1773225935-1901', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(362, NULL, 'BLOQ-1773225935-7872', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-27', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:35', '2026-03-11 10:45:35', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(363, NULL, 'BLOQ-1773225942-2407', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(364, NULL, 'BLOQ-1773225942-8264', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(365, NULL, 'BLOQ-1773225942-7803', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(366, NULL, 'BLOQ-1773225942-5026', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(367, NULL, 'BLOQ-1773225942-2345', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(368, NULL, 'BLOQ-1773225942-4415', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-28', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:42', '2026-03-11 10:45:42', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(369, NULL, 'BLOQ-1773225956-2645', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(370, NULL, 'BLOQ-1773225956-9132', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(371, NULL, 'BLOQ-1773225956-2014', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(372, NULL, 'BLOQ-1773225956-7369', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(373, NULL, 'BLOQ-1773225956-8909', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(374, NULL, 'BLOQ-1773225956-5159', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-29', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:45:56', '2026-03-11 10:45:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(375, NULL, 'BLOQ-1773225966-9694', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(376, NULL, 'BLOQ-1773225966-9223', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(377, NULL, 'BLOQ-1773225966-5537', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0);
INSERT INTO `cotizaciones` (`id`, `cliente_id`, `referencia`, `recogida_codigo_postal`, `recogida_direccion`, `recogida_localidad`, `recogida_provincia`, `recogida_tipo_propiedad_id`, `entrega_codigo_postal`, `entrega_direccion`, `entrega_localidad`, `entrega_provincia`, `entrega_tipo_propiedad_id`, `fecha_mudanza`, `hora_mudanza`, `sin_fecha`, `ayudante_extra`, `costo_ayudante`, `subtotal`, `total_final`, `metodo_pago`, `tipo_pago`, `descuento_aplicado`, `total_con_descuento`, `monto_reserva`, `monto_pendiente`, `reserva_pagada`, `fecha_pago_reserva`, `saldo_pagado`, `fecha_pago_saldo`, `estado_pago`, `codigo_autorizacion_pago`, `tarjeta_ultimos_digitos`, `fecha_pago`, `codigo_error_pago`, `distancia_km`, `costo_distancia`, `costo_servicios`, `total_metros_cubicos`, `costo_transporte_extra`, `costo_embalaje`, `costo_montaje`, `costo_desmontaje`, `tiempo_estimado_horas`, `estado`, `created_at`, `updated_at`, `recogida_tiene_ascensor`, `recogida_piso`, `entrega_tiene_ascensor`, `entrega_piso`, `costo_escalera_origen`, `costo_escalera_destino`, `acceso_origen_tipo`, `acceso_destino_tipo`, `piso_origen_numero`, `piso_destino_numero`) VALUES
(378, NULL, 'BLOQ-1773225966-8179', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(379, NULL, 'BLOQ-1773225966-1091', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(380, NULL, 'BLOQ-1773225966-1549', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-25', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-11 10:46:06', '2026-03-11 10:46:06', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(383, 48, '20260318911553', 'Calle', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', 'Málaga', 8, 'Calle', 'C. Turquesa, 30310 Cartagena, Murcia, España', '0', 'Murcia', 7, '2026-03-24', '08:00:00', 0, 0, 0.00, 87.88, 665.28, 'destino', 'completo', 66.53, 598.75, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 517.40, 517.40, 0.00, 3.52, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-03-18 11:02:33', '2026-03-18 11:02:33', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(385, 53, '20260319963913', 'Calle', 'C. Segismundo Moret, 1, Bailén-Miraflores, 29011 Málaga, España', 'Málaga', 'Málaga', 12, 'Calle', 'C. del Capitán Blanco Argibay, Tetuán, 28029 Madrid, España', '0', 'Madrid', 9, '2026-03-23', '12:00:00', 0, 0, 0.00, 55.90, 816.60, 'destino', 'completo', 81.66, 734.94, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 700.70, 700.70, 0.00, 2.23, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-03-19 22:08:44', '2026-03-19 22:08:44', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(386, 54, '20260325151730', 'Plaza', 'Pl. Mayor, Churriana, 29140, Málaga, España', '', 'Málaga', 2, 'Barri', 'Bda. Nueva Aljaima, 29580, Málaga, España', '0', 'Málaga', 10, '2026-04-07', '12:00:00', 0, 0, 0.00, 18.00, 98.80, 'destino', 'completo', 9.88, 88.92, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 20.80, 20.80, 0.00, 0.72, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-03-26 02:46:10', '2026-03-26 02:46:10', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(387, NULL, 'BLOQ-1774610803-2338', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(388, NULL, 'BLOQ-1774610803-7108', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(389, NULL, 'BLOQ-1774610803-7184', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(390, NULL, 'BLOQ-1774610803-8741', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(391, NULL, 'BLOQ-1774610803-2740', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(392, NULL, 'BLOQ-1774610803-5865', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-30', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:43', '2026-03-27 11:26:43', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(393, NULL, 'BLOQ-1774610816-2863', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(394, NULL, 'BLOQ-1774610816-5056', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(395, NULL, 'BLOQ-1774610816-9426', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(396, NULL, 'BLOQ-1774610816-6582', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(397, NULL, 'BLOQ-1774610816-3496', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(398, NULL, 'BLOQ-1774610816-6993', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-03-31', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:26:56', '2026-03-27 11:26:56', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(399, NULL, 'BLOQ-1774610835-7839', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(400, NULL, 'BLOQ-1774610835-2836', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(401, NULL, 'BLOQ-1774610835-4730', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(402, NULL, 'BLOQ-1774610835-2854', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(403, NULL, 'BLOQ-1774610835-5578', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(404, NULL, 'BLOQ-1774610835-7481', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-01', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-03-27 11:27:15', '2026-03-27 11:27:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(405, 55, '20260402223550', 'Calle', 'Calle de Narciso Serra, 15, Retiro, 28007 Madrid, España', 'Madrid', 'Madrid', 2, 'Carre', 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', '0', 'Barcelona', 2, '2026-04-06', '10:00:00', 0, 0, 0.00, 45.00, 905.67, 'destino', 'completo', 90.57, 815.10, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 800.67, 800.67, 0.00, 1.80, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-02 12:01:17', '2026-04-02 12:01:17', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(424, NULL, 'BLOQ-1775132120-7546', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(425, NULL, 'BLOQ-1775132120-7844', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(426, NULL, 'BLOQ-1775132120-9712', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(427, NULL, 'BLOQ-1775132120-3997', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(428, NULL, 'BLOQ-1775132120-7513', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(429, NULL, 'BLOQ-1775132120-6096', '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '00000', 'Compromiso Personal', 'Sistema', 'Sistema', 1, '2026-04-02', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:15:20', '2026-04-02 12:15:20', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(448, NULL, 'BLOQ-1775132175-6399', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(449, NULL, 'BLOQ-1775132175-3810', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(450, NULL, 'BLOQ-1775132175-8132', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(451, NULL, 'BLOQ-1775132175-2610', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(452, NULL, 'BLOQ-1775132175-5118', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(453, NULL, 'BLOQ-1775132175-3335', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-03', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:15', '2026-04-02 12:16:15', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(454, NULL, 'BLOQ-1775132181-2050', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(455, NULL, 'BLOQ-1775132181-4317', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(456, NULL, 'BLOQ-1775132181-8202', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(457, NULL, 'BLOQ-1775132181-3586', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(458, NULL, 'BLOQ-1775132181-4064', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(459, NULL, 'BLOQ-1775132181-5181', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-04', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:21', '2026-04-02 12:16:21', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(466, NULL, 'BLOQ-1775132190-8282', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(467, NULL, 'BLOQ-1775132190-6542', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(468, NULL, 'BLOQ-1775132190-3984', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(469, NULL, 'BLOQ-1775132190-5192', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(470, NULL, 'BLOQ-1775132190-5158', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(471, NULL, 'BLOQ-1775132190-1543', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-05', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:30', '2026-04-02 12:16:30', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(478, NULL, 'BLOQ-1775132196-9339', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(479, NULL, 'BLOQ-1775132196-1029', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(480, NULL, 'BLOQ-1775132196-4239', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(481, NULL, 'BLOQ-1775132196-1054', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(482, NULL, 'BLOQ-1775132196-1914', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(483, NULL, 'BLOQ-1775132196-1846', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-06', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-02 12:16:36', '2026-04-02 12:16:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(484, 55, '20260402789774', 'C. Ma', 'C. Manrique, 21, Distrito Centro, 29013 Málaga, España', 'Málaga', 'Málaga', 2, 'Carre', 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', '0', 'Barcelona', 2, '2026-04-08', '08:00:00', 0, 0, 0.00, 45.00, 1357.81, 'destino', 'completo', 135.78, 1222.03, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1252.81, 1252.81, 0.00, 1.80, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-02 12:44:05', '2026-04-02 12:44:05', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(485, 56, '20260409827320', 'Calle', 'C. Kandinsky, 20, Teatinos-Universidad, 29010 Málaga, Spain', 'Málaga', 'Málaga', 12, 'Isla ', 'Isla Gomera, 17, Noroeste, 14011 Córdoba, Spain', '0', 'Córdoba', 9, '2026-04-28', '08:00:00', 0, 0, 0.00, 294.36, 564.18, 'destino', 'completo', 56.42, 507.76, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 209.82, 209.82, 0.00, 11.77, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-09 11:11:26', '2026-04-09 11:11:26', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(486, 57, '20260414765024', 'Calle', 'C. la Serna, Distrito Centro, 29002 Málaga, España', 'Málaga', 'Málaga', 8, 'Calle', 'C. de la Fuente, 37210 Vitigudino, Salamanca, España', '0', 'Salamanca', 7, '2026-04-25', '10:00:00', 0, 0, 0.00, 132.08, 1147.06, 'destino', 'completo', 114.71, 1032.35, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 954.98, 954.98, 0.00, 5.28, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-14 23:20:23', '2026-04-14 23:20:23', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(488, 58, '20260420692754', 'Calle', 'C. Armelina, Distrito Centro, 29013 Málaga, Spain', 'Málaga', 'Málaga', 3, 'Calle', 'C. José Simón Cabarga, 39005 Santander, Cantabria, Spain', '0', 'Cantabria', 5, '2026-04-19', '08:00:00', 0, 0, 0.00, 7.50, 1339.68, 'destino', 'completo', 133.97, 1205.71, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 1272.18, 1272.18, 0.00, 0.30, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-20 05:53:36', '2026-04-20 05:53:36', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(489, NULL, 'BLOQ-1776681264-6853', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '08:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(490, NULL, 'BLOQ-1776681264-1704', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '10:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(491, NULL, 'BLOQ-1776681264-9344', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '12:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(492, NULL, 'BLOQ-1776681264-3513', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '14:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(493, NULL, 'BLOQ-1776681264-9451', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '16:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(494, NULL, 'BLOQ-1776681264-1670', '00000', 'Otro', 'Sistema', 'Sistema', 1, '00000', 'Otro', 'Sistema', 'Sistema', 1, '2026-04-21', '18:00:00', 0, 0, 0.00, 0.00, 0.00, NULL, 'completo', 0.00, 0.00, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'bloqueado_admin', '2026-04-20 10:34:24', '2026-04-20 10:34:24', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(495, 59, '20260420872723', 'Aveni', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', 'Málaga', 5, 'Calle', 'C. Rapa, 19, 04638 Mojácar, Almería, España', '0', 'Almería', 4, '2026-05-15', '14:00:00', 0, 2, 193.00, 216.50, 891.77, 'destino', 'completo', 89.18, 802.59, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 421.72, 421.72, 0.00, 8.66, 0.00, 0.00, 0.00, 0.00, 0.00, '', '2026-04-20 16:10:27', '2026-04-20 16:10:27', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(496, 60, '20260421193935', 'Av. C', 'Av. Condes de San Isidro, 29640 Fuengirola, Málaga, España', 'Fuengirola', 'Málaga', 5, 'C. Ra', 'C. Rapa, 19, 04638 Mojácar, Almería, España', '0', 'Almería', 4, '2026-04-29', '08:00:00', 0, 0, 0.00, 90.00, 811.72, 'destino', 'completo', 81.17, 730.55, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 421.72, 421.72, 240.00, 3.60, 0.00, 30.00, 90.00, 120.00, 0.00, '', '2026-04-21 09:29:25', '2026-04-21 09:29:25', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(497, 60, '20260421971891', 'Calle', 'Carrer de Cartagena, 331, Horta-Guinardó, 08025 Barcelona, España', 'Barcelona', 'Barcelona', 4, 'Av. D', 'Av. Diagonal, 331, Eixample, 08009 Barcelona, España', '0', 'Barcelona', 4, '2026-04-30', '08:00:00', 0, 0, 0.00, 20.00, 122.99, 'destino', 'completo', 12.30, 110.69, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 2.99, 2.99, 40.00, 0.80, 0.00, 0.00, 0.00, 40.00, 0.00, '', '2026-04-21 09:34:19', '2026-04-21 09:34:19', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0),
(498, 60, '20260421839866', 'Av. C', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', 'Málaga', 4, 'C. Ra', 'C. Rapa, 19, 04638 Mojácar, Almería, España', '0', 'Almería', 5, '2026-04-25', '18:00:00', 0, 0, 0.00, 30.00, 551.72, 'destino', 'completo', 55.17, 496.55, 0.00, 0.00, 0, NULL, 0, NULL, 'pendiente', NULL, NULL, NULL, NULL, 324.40, 421.72, 40.00, 1.20, 0.00, 0.00, 0.00, 40.00, 0.00, '', '2026-04-21 09:49:32', '2026-04-21 09:49:32', 0, 0, 0, 0, 0.00, 0.00, 'ascensor', 'ascensor', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizacion_items`
--

CREATE TABLE `cotizacion_items` (
  `id` int(11) NOT NULL,
  `cotizacion_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizacion_items`
--

INSERT INTO `cotizacion_items` (`id`, `cotizacion_id`, `item_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(282, 142, 194, 1, 7.50, 7.50),
(283, 142, 196, 1, 2.50, 2.50),
(284, 142, 197, 1, 5.00, 5.00),
(285, 142, 98, 1, 20.00, 20.00),
(286, 142, 19, 1, 30.00, 30.00),
(287, 142, 63, 1, 2.00, 2.00),
(288, 142, 65, 1, 9.25, 9.25),
(289, 142, 66, 1, 0.88, 0.88),
(290, 142, 88, 1, 1.75, 1.75),
(292, 146, 64, 1, 1.00, 1.00),
(293, 146, 66, 3, 0.88, 2.64),
(294, 146, 85, 3, 1.50, 4.50),
(295, 233, 98, 1, 20.00, 20.00),
(296, 233, 97, 1, 1.25, 1.25),
(297, 233, 101, 2, 15.00, 30.00),
(298, 233, 107, 9, 2.50, 22.50),
(299, 233, 116, 1, 2.50, 2.50),
(300, 233, 96, 1, 2.50, 2.50),
(301, 233, 1, 1, 10.00, 10.00),
(302, 233, 148, 1, 37.50, 37.50),
(303, 233, 152, 1, 37.50, 37.50),
(310, 244, 205, 2, 10.00, 20.00),
(311, 244, 97, 1, 1.25, 1.25),
(312, 244, 1, 1, 10.00, 10.00),
(313, 244, 149, 1, 37.50, 37.50),
(314, 244, 163, 2, 25.00, 50.00),
(315, 251, 205, 1, 10.00, 10.00),
(316, 251, 97, 1, 1.25, 1.25),
(317, 251, 101, 2, 15.00, 30.00),
(318, 251, 96, 1, 2.50, 2.50),
(319, 251, 149, 1, 37.50, 37.50),
(320, 251, 171, 1, 25.00, 25.00),
(321, 251, 21, 1, 20.00, 20.00),
(322, 251, 22, 1, 1.75, 1.75),
(323, 251, 26, 1, 30.00, 30.00),
(324, 251, 28, 4, 3.25, 13.00),
(325, 251, 39, 1, 55.00, 55.00),
(326, 251, 103, 2, 20.00, 40.00),
(327, 251, 69, 1, 5.00, 5.00),
(328, 251, 42, 2, 25.00, 50.00),
(329, 251, 206, 1, 5.00, 5.00),
(330, 251, 157, 1, 0.00, 0.00),
(331, 251, 158, 1, 0.00, 0.00),
(332, 251, 180, 1, 5.00, 5.00),
(333, 251, 181, 1, 10.00, 10.00),
(334, 251, 63, 20, 2.00, 40.00),
(335, 251, 86, 3, 2.75, 8.25),
(336, 251, 175, 4, 7.50, 30.00),
(337, 251, 186, 1, 50.00, 50.00),
(338, 251, 194, 1, 7.50, 7.50),
(339, 251, 197, 1, 5.00, 5.00),
(340, 252, 96, 1, 2.50, 2.50),
(341, 295, 62, 2, 3.13, 6.26),
(342, 295, 63, 5, 2.00, 10.00),
(343, 295, 66, 1, 0.88, 0.88),
(344, 295, 85, 1, 1.50, 1.50),
(345, 295, 86, 1, 2.75, 2.75),
(346, 296, 63, 10, 2.00, 20.00),
(347, 297, 101, 4, 15.00, 60.00),
(348, 297, 96, 1, 2.50, 2.50),
(349, 297, 1, 2, 10.00, 20.00),
(350, 297, 148, 1, 37.50, 37.50),
(351, 297, 149, 1, 37.50, 37.50),
(352, 297, 155, 1, 50.00, 50.00),
(353, 297, 160, 1, 50.00, 50.00),
(354, 297, 161, 2, 25.00, 50.00),
(355, 297, 163, 2, 25.00, 50.00),
(356, 297, 170, 1, 25.00, 25.00),
(357, 297, 171, 3, 25.00, 75.00),
(359, 299, 162, 1, 50.00, 50.00),
(360, 300, 101, 2, 15.00, 30.00),
(361, 300, 96, 1, 2.50, 2.50),
(362, 300, 1, 1, 10.00, 10.00),
(363, 300, 148, 1, 37.50, 37.50),
(364, 300, 152, 1, 37.50, 37.50),
(365, 300, 160, 1, 50.00, 50.00),
(366, 300, 161, 2, 25.00, 50.00),
(367, 300, 170, 1, 25.00, 25.00),
(368, 300, 19, 1, 30.00, 30.00),
(369, 300, 130, 1, 20.00, 20.00),
(370, 300, 21, 1, 20.00, 20.00),
(371, 300, 22, 1, 1.75, 1.75),
(372, 300, 27, 1, 37.50, 37.50),
(373, 300, 28, 5, 3.25, 16.25),
(374, 300, 207, 1, 35.00, 35.00),
(375, 300, 67, 1, 25.00, 25.00),
(376, 300, 70, 3, 20.00, 60.00),
(377, 300, 128, 3, 2.50, 7.50),
(378, 300, 69, 2, 5.00, 10.00),
(379, 300, 179, 1, 12.50, 12.50),
(380, 300, 181, 1, 10.00, 10.00),
(381, 300, 193, 1, 10.00, 10.00),
(401, 312, 205, 2, 10.00, 20.00),
(402, 312, 97, 1, 1.25, 1.25),
(403, 312, 101, 1, 15.00, 15.00),
(404, 312, 100, 5, 2.50, 12.50),
(405, 312, 116, 1, 2.50, 2.50),
(406, 312, 117, 1, 5.00, 5.00),
(407, 312, 96, 1, 2.50, 2.50),
(408, 312, 1, 1, 10.00, 10.00),
(409, 312, 148, 1, 37.50, 37.50),
(410, 313, 205, 1, 10.00, 10.00),
(411, 313, 98, 1, 20.00, 20.00),
(412, 313, 97, 1, 1.25, 1.25),
(413, 314, 21, 1, 20.00, 20.00),
(414, 314, 22, 1, 1.75, 1.75),
(415, 314, 38, 1, 20.00, 20.00),
(416, 314, 42, 1, 25.00, 25.00),
(417, 314, 168, 1, 0.00, 0.00),
(418, 314, 8, 1, 20.00, 20.00),
(419, 314, 106, 2, 2.50, 5.00),
(420, 314, 173, 1, 0.00, 0.00),
(421, 314, 63, 3, 2.00, 6.00),
(422, 314, 86, 3, 2.75, 8.25),
(423, 314, 141, 1, 12.50, 12.50),
(424, 314, 175, 1, 7.50, 7.50),
(425, 314, 204, 1, 10.00, 10.00),
(426, 314, 193, 1, 10.00, 10.00),
(427, 315, 97, 2, 9.00, 18.00),
(428, 315, 101, 2, 15.00, 30.00),
(429, 315, 100, 2, 2.50, 5.00),
(430, 315, 179, 2, 12.50, 25.00),
(431, 315, 180, 2, 5.00, 10.00),
(432, 315, 51, 1, 10.00, 10.00),
(433, 315, 144, 2, 5.00, 10.00),
(434, 316, 62, 5, 3.13, 15.65),
(435, 316, 63, 14, 2.00, 28.00),
(436, 316, 65, 2, 9.25, 18.50),
(437, 317, 116, 1, 2.50, 2.50),
(438, 317, 1, 1, 10.00, 10.00),
(439, 317, 152, 1, 37.50, 37.50),
(440, 317, 81, 1, 10.00, 10.00),
(441, 317, 145, 1, 5.00, 5.00),
(442, 317, 169, 1, 12.50, 12.50),
(443, 317, 69, 1, 5.00, 5.00),
(444, 317, 210, 1, 12.50, 12.50),
(445, 317, 216, 2, 1.25, 2.50),
(446, 317, 206, 1, 5.00, 5.00),
(447, 317, 63, 16, 2.00, 32.00),
(448, 317, 64, 2, 1.00, 2.00),
(449, 317, 66, 2, 0.88, 1.76),
(450, 317, 86, 1, 2.75, 2.75),
(451, 317, 87, 1, 10.00, 10.00),
(452, 317, 175, 1, 7.50, 7.50),
(453, 317, 50, 1, 10.00, 10.00),
(471, 383, 6, 1, 1.75, 1.75),
(472, 383, 128, 2, 2.50, 5.00),
(473, 383, 42, 2, 25.00, 50.00),
(474, 383, 9, 1, 9.00, 9.00),
(475, 383, 62, 1, 3.13, 3.13),
(476, 383, 63, 7, 2.00, 14.00),
(477, 383, 201, 1, 5.00, 5.00),
(479, 385, 62, 4, 3.13, 12.52),
(480, 385, 63, 15, 2.00, 30.00),
(481, 385, 64, 3, 1.00, 3.00),
(482, 385, 66, 1, 0.88, 0.88),
(483, 385, 85, 1, 1.50, 1.50),
(484, 385, 86, 1, 2.75, 2.75),
(485, 385, 88, 3, 1.75, 5.25),
(486, 386, 215, 1, 18.00, 18.00),
(487, 405, 63, 15, 2.00, 30.00),
(488, 405, 64, 15, 1.00, 15.00),
(489, 484, 63, 15, 2.00, 30.00),
(490, 484, 64, 15, 1.00, 15.00),
(491, 485, 98, 1, 20.00, 20.00),
(492, 485, 116, 1, 2.50, 2.50),
(493, 485, 96, 1, 2.50, 2.50),
(494, 485, 171, 1, 25.00, 25.00),
(495, 485, 128, 2, 2.50, 5.00),
(496, 485, 206, 2, 5.00, 10.00),
(497, 485, 9, 2, 9.00, 18.00),
(498, 485, 8, 4, 20.00, 80.00),
(499, 485, 106, 1, 2.50, 2.50),
(500, 485, 174, 1, 0.00, 0.00),
(501, 485, 62, 5, 3.13, 15.65),
(502, 485, 63, 10, 2.00, 20.00),
(503, 485, 64, 10, 1.00, 10.00),
(504, 485, 66, 2, 0.88, 1.76),
(505, 485, 85, 2, 1.50, 3.00),
(506, 485, 86, 1, 2.75, 2.75),
(507, 485, 87, 4, 10.00, 40.00),
(508, 485, 88, 10, 1.75, 17.50),
(509, 485, 175, 1, 7.50, 7.50),
(510, 485, 182, 1, 7.50, 7.50),
(511, 485, 214, 1, 3.20, 3.20),
(512, 486, 116, 1, 2.50, 2.50),
(513, 486, 81, 1, 10.00, 10.00),
(514, 486, 167, 1, 10.00, 10.00),
(515, 486, 179, 1, 12.50, 12.50),
(516, 486, 51, 1, 10.00, 10.00),
(517, 486, 106, 2, 2.50, 5.00),
(518, 486, 173, 1, 2.25, 2.25),
(519, 486, 62, 15, 3.13, 46.95),
(520, 486, 66, 1, 0.88, 0.88),
(521, 486, 85, 1, 1.50, 1.50),
(522, 486, 86, 2, 2.75, 5.50),
(523, 486, 143, 1, 5.00, 5.00),
(524, 486, 182, 2, 7.50, 15.00),
(525, 486, 203, 1, 5.00, 5.00),
(529, 488, 100, 1, 2.50, 2.50),
(530, 488, 107, 1, 2.50, 2.50),
(531, 488, 116, 1, 2.50, 2.50),
(532, 495, 97, 1, 9.00, 9.00),
(533, 495, 96, 1, 2.50, 2.50),
(534, 495, 150, 1, 50.00, 50.00),
(535, 495, 152, 1, 37.50, 37.50),
(536, 495, 36, 2, 42.50, 85.00),
(537, 495, 210, 1, 12.50, 12.50),
(538, 495, 8, 1, 20.00, 20.00),
(539, 496, 205, 3, 10.00, 30.00),
(540, 496, 98, 3, 20.00, 60.00),
(541, 497, 205, 2, 10.00, 20.00),
(542, 498, 205, 1, 10.00, 10.00),
(543, 498, 98, 1, 20.00, 20.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizacion_servicios`
--

CREATE TABLE `cotizacion_servicios` (
  `id` int(11) NOT NULL,
  `cotizacion_id` int(11) NOT NULL,
  `servicio_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dias_bloqueados`
--

CREATE TABLE `dias_bloqueados` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL COMMENT 'Fecha del bloqueo',
  `franja_horaria` varchar(10) DEFAULT NULL COMMENT 'Franja horaria específica (NULL = día completo)',
  `motivo` varchar(255) DEFAULT NULL COMMENT 'Motivo del bloqueo',
  `tipo_bloqueo` enum('dia_completo','franja_horaria') DEFAULT 'dia_completo' COMMENT 'Tipo de bloqueo',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'Si el bloqueo está activo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL COMMENT 'ID del usuario que creó el bloqueo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Gestión de días y franjas horarias bloqueadas';

--
-- Volcado de datos para la tabla `dias_bloqueados`
--

INSERT INTO `dias_bloqueados` (`id`, `fecha`, `franja_horaria`, `motivo`, `tipo_bloqueo`, `activo`, `created_at`, `created_by`) VALUES
(1, '2025-12-25', NULL, 'Navidad', 'dia_completo', 1, '2025-12-19 15:39:52', NULL),
(2, '2026-01-01', NULL, 'Año Nuevo', 'dia_completo', 1, '2025-12-19 15:39:52', NULL),
(3, '2026-01-06', NULL, 'Reyes Magos', 'dia_completo', 1, '2025-12-19 15:39:52', NULL),
(4, '2026-01-12', NULL, 'Vacaciones', 'dia_completo', 1, '2025-12-19 16:19:02', 1),
(5, '2026-01-07', '08:00', 'Compromiso Personal', 'franja_horaria', 1, '2025-12-19 16:19:39', 1),
(6, '2026-01-07', '10:00', 'Compromiso Personal', 'franja_horaria', 1, '2025-12-19 16:19:39', 1),
(7, '2025-12-12', NULL, 'Vacaciones', 'dia_completo', 1, '2025-12-19 16:21:21', 1),
(8, '2025-12-27', NULL, 'Festivo', 'dia_completo', 1, '2025-12-19 16:22:40', 1),
(9, '2026-01-14', NULL, 'Festivo', 'dia_completo', 1, '2025-12-19 16:29:18', 1),
(10, '2026-01-17', '10:00', 'Compromiso Personal', 'franja_horaria', 1, '2025-12-19 16:33:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `items_mudanza`
--

CREATE TABLE `items_mudanza` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `precio_base` decimal(10,2) NOT NULL DEFAULT 0.00,
  `costo_inicial` decimal(10,3) NOT NULL DEFAULT 0.000,
  `metros_cubicos` decimal(10,3) NOT NULL DEFAULT 0.000,
  `orden` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `items_mudanza`
--

INSERT INTO `items_mudanza` (`id`, `categoria_id`, `nombre`, `precio_base`, `costo_inicial`, `metros_cubicos`, `orden`, `activo`) VALUES
(1, 1, 'Mesa de Centro', 10.00, 25.000, 0.400, 10, 1),
(2, 1, 'Sofá de dos plazas', 20.00, 25.000, 0.800, 11, 1),
(6, 1, 'Televisor Pequeño/TV (Menos de 30\")', 1.75, 25.000, 0.070, 8, 1),
(7, 14, 'Ordenador', 2.50, 25.000, 0.100, 4, 1),
(8, 14, 'Escritorio', 20.00, 25.000, 0.800, 2, 1),
(9, 14, 'Silla de Oficina', 9.00, 25.000, 0.360, 1, 1),
(19, 3, 'Frigorífico', 30.00, 25.000, 1.200, 1, 1),
(20, 3, 'Frigorífico Americano', 60.00, 25.000, 2.400, 2, 1),
(21, 3, 'Lavadora', 20.00, 25.000, 0.800, 3, 1),
(22, 3, 'Microondas', 1.75, 25.000, 0.070, 4, 1),
(23, 3, 'Arrocera', 1.75, 25.000, 0.070, 5, 1),
(24, 3, 'Lavavajillas', 20.00, 25.000, 0.800, 6, 1),
(25, 3, 'Mesa de Cocina', 25.00, 25.000, 1.000, 7, 1),
(26, 3, 'Mesa de Comedor 4 Plazas', 30.00, 25.000, 1.200, 8, 1),
(27, 3, 'Mesa comedor 6 plazas o +', 37.50, 25.000, 1.500, 9, 1),
(28, 3, 'Silla de Comedor', 3.25, 25.000, 0.130, 10, 1),
(36, 5, 'Cama Doble + Colchón', 42.50, 25.000, 1.700, 1, 1),
(37, 5, 'Cama doble', 22.50, 25.000, 0.900, 2, 1),
(38, 5, 'Colchon doble', 20.00, 25.000, 0.800, 3, 1),
(39, 5, 'Cama Doble Extra Grande + Colchón', 55.00, 25.000, 2.200, 4, 1),
(40, 5, 'Cama Doble Extra Grande', 30.00, 25.000, 1.200, 5, 1),
(41, 5, 'Cama Individual', 12.50, 25.000, 0.500, 16, 1),
(42, 5, 'Cama Individual + Colchón', 25.00, 25.000, 1.000, 17, 1),
(43, 5, 'colchon individual', 12.50, 25.000, 0.500, 15, 1),
(49, 6, 'Alfombra', 7.50, 25.000, 0.300, 3, 1),
(50, 15, 'Espejo Grande', 10.00, 25.000, 0.400, 6, 1),
(51, 6, 'Cesto ropa', 10.00, 25.000, 0.400, 4, 1),
(62, 8, 'Caja Grande Aprox. 60 x 40 x 40 cm', 3.13, 25.000, 0.125, 1, 1),
(63, 8, 'Caja Mediana Aprox. 50 x 30 x 30 cm', 2.00, 25.000, 0.080, 2, 1),
(64, 8, 'Caja Pequeña Aprox. 40 x 30 x 30 cm', 1.00, 25.000, 0.040, 3, 1),
(65, 8, 'Caja  Armarío', 9.25, 25.000, 0.370, 4, 1),
(66, 8, 'Maleta pequeña', 0.88, 25.000, 0.035, 5, 1),
(67, 5, 'Colchon doble', 25.00, 25.000, 1.000, 6, 1),
(69, 5, 'TV', 5.00, 25.000, 0.200, 14, 1),
(70, 5, 'cajonera 3 cajones', 20.00, 25.000, 0.800, 11, 1),
(81, 3, 'Cubo de Basura', 10.00, 25.000, 0.400, 11, 1),
(85, 8, 'Maleta mediana', 1.50, 25.000, 0.060, 6, 1),
(86, 8, 'Maleta grande', 2.75, 25.000, 0.110, 7, 1),
(87, 8, 'Bolsa cremayera grandes', 10.00, 25.000, 0.400, 8, 1),
(88, 8, 'Bolsa compra', 1.75, 25.000, 0.070, 9, 1),
(96, 1, 'Televisor grande/TV (Más de 40\")', 2.50, 25.000, 0.100, 9, 1),
(97, 1, 'Mueble de Televisión', 9.00, 25.000, 0.360, 2, 1),
(98, 1, 'Sillón/butaca', 20.00, 25.000, 0.800, 1, 1),
(100, 1, 'Alfombra', 2.50, 25.000, 0.100, 4, 1),
(101, 1, 'Estantería', 15.00, 25.000, 0.600, 3, 1),
(102, 5, 'Armario 1 puerta', 20.00, 25.000, 0.800, 9, 1),
(103, 5, 'Cajonera 6 cajones o +', 20.00, 25.000, 0.800, 10, 1),
(104, 5, 'Armario 2 puertas', 25.00, 25.000, 1.000, 8, 1),
(105, 5, 'Armario 3 puertas o mas', 40.00, 25.000, 1.600, 7, 1),
(106, 14, 'Monitor', 2.50, 25.000, 0.100, 3, 1),
(107, 1, 'Obra de arte', 2.50, 25.000, 0.100, 5, 1),
(116, 1, 'Lámpara de pie', 2.50, 25.000, 0.100, 6, 1),
(117, 1, 'Perchero', 5.00, 25.000, 0.200, 7, 1),
(124, 15, 'Espejo Pequeño', 5.00, 25.000, 0.200, 5, 1),
(127, 5, 'Tocador', 20.00, 25.000, 0.800, 13, 1),
(128, 5, 'Mesilla de Noche', 2.50, 25.000, 0.100, 12, 1),
(130, 3, 'Secadora', 20.00, 25.000, 0.800, 3, 1),
(141, 15, 'Bicicleta', 12.50, 25.000, 0.500, 1, 1),
(143, 15, 'Cesto ropa', 5.00, 25.000, 0.200, 2, 1),
(144, 6, 'Mueble de Baño', 5.00, 25.000, 0.200, 5, 1),
(145, 3, 'Tabla de Planchar', 5.00, 25.000, 0.200, 13, 1),
(146, 13, 'Silla de Jardín', 3.25, 25.000, 0.130, 1, 1),
(147, 13, 'Mesa de Jardin', 30.00, 25.000, 1.200, 2, 1),
(148, 1, 'Sofá de tres plazas', 37.50, 25.000, 1.500, 12, 1),
(149, 1, 'Sofa cama 2 plazas', 37.50, 25.000, 1.500, 13, 1),
(150, 1, 'Sofa chaise lounge', 50.00, 25.000, 2.000, 14, 1),
(151, 1, 'Sofa extra grande', 62.50, 25.000, 2.500, 15, 1),
(152, 1, 'Vitrina 1 o 2 puertas', 37.50, 25.000, 1.500, 16, 1),
(155, 1, 'Vitrina 3 puertas o +', 50.00, 25.000, 2.000, 17, 1),
(156, 13, 'Tumbona', 0.00, 0.000, 0.000, 3, 1),
(157, 13, 'Sillon de Ratán', 15.00, 25.000, 0.600, 4, 1),
(158, 13, 'Sofá de Ratán 2 plazas', 20.00, 25.000, 0.800, 5, 1),
(159, 13, 'Sofá de Ratán 3 plazas', 37.50, 25.000, 1.500, 6, 1),
(160, 1, 'Mueble de salon Grande', 50.00, 25.000, 2.000, 18, 1),
(161, 1, 'Mueble de salon pequeño', 25.00, 25.000, 1.000, 19, 1),
(162, 1, 'Aparador Grande', 50.00, 25.000, 2.000, 21, 1),
(163, 1, 'Aparador pequeño', 25.00, 25.000, 1.000, 20, 1),
(164, 3, 'Mueble de cocina grande', 60.00, 25.000, 2.400, 14, 1),
(165, 3, 'Mueble de cocina pequeño', 30.00, 25.000, 1.200, 15, 1),
(166, 3, 'Vitrocermica-Anafe', 5.00, 25.000, 0.200, 16, 1),
(167, 3, 'Horno', 10.00, 25.000, 0.400, 17, 1),
(168, 13, 'Barbacoa', 30.00, 25.000, 1.200, 7, 1),
(169, 3, 'Mesa auxiliar', 12.50, 25.000, 0.500, 18, 1),
(170, 1, 'Estanteria Grande', 25.00, 25.000, 1.000, 22, 1),
(171, 1, 'Estanteria pequeña', 25.00, 25.000, 1.000, 23, 1),
(172, 14, 'Archivador', 2.00, 25.000, 0.080, 5, 1),
(173, 14, 'Impresora', 2.25, 25.000, 0.090, 6, 1),
(174, 14, 'Lámpara de escritorio', 1.75, 25.000, 0.070, 7, 1),
(175, 15, 'Zapatero', 7.50, 25.000, 0.300, 3, 1),
(176, 15, 'Caja de Herramientas', 5.00, 25.000, 0.200, 4, 1),
(179, 6, 'Estanteria', 12.50, 25.000, 0.500, 0, 1),
(180, 6, 'Espejo pequeño', 5.00, 25.000, 0.200, 0, 1),
(181, 6, 'Espejo Grande', 10.00, 25.000, 0.400, 0, 1),
(182, 15, 'Aspiradora', 7.50, 25.000, 0.300, 7, 1),
(185, 20, 'Cama nido', 50.00, 25.000, 2.000, 1, 1),
(186, 20, 'Cuna', 50.00, 25.000, 2.000, 2, 1),
(187, 20, 'Cama individual', 12.50, 25.000, 0.500, 3, 1),
(188, 20, 'Cama individual y colchon', 25.00, 25.000, 1.000, 4, 1),
(189, 20, 'COLCHON INDIVIDUAL', 12.50, 25.000, 0.500, 5, 1),
(190, 20, 'TV', 1.75, 25.000, 0.070, 6, 1),
(191, 20, 'Tocador', 20.00, 25.000, 0.800, 7, 1),
(192, 20, 'Litera', 50.00, 25.000, 2.000, 8, 1),
(193, 20, 'MESA AUXILIAR', 10.00, 25.000, 0.400, 9, 1),
(194, 18, 'Carro', 7.50, 25.000, 0.300, 1, 1),
(195, 18, 'Silla de coche', 2.50, 25.000, 0.100, 2, 1),
(196, 18, 'Bañera', 2.50, 25.000, 0.100, 3, 1),
(197, 18, 'TRONA', 5.00, 25.000, 0.200, 4, 1),
(199, 18, 'Cambiador bebe', 7.50, 25.000, 0.300, 5, 1),
(200, 15, 'Bombona de Butano', 5.00, 25.000, 0.200, 8, 1),
(201, 15, 'Tendedero', 5.00, 25.000, 0.200, 9, 1),
(202, 15, 'Tabla de planchar', 5.00, 25.000, 0.200, 10, 1),
(203, 15, 'Ventilador', 5.00, 25.000, 0.200, 11, 1),
(204, 15, 'Mesa auxiliar', 10.00, 25.000, 0.400, 12, 1),
(205, 1, 'Mesa auxiliar', 10.00, 25.000, 0.400, 0, 1),
(206, 13, 'Tendedero', 5.00, 25.000, 0.200, 0, 1),
(207, 3, 'Congelador', 35.00, 25.000, 1.400, 19, 1),
(208, 15, 'Patinete', 12.50, 25.000, 0.500, 0, 1),
(209, 1, 'Lámpara de Techo/Pared', 5.00, 25.000, 0.200, 24, 1),
(210, 5, 'Cabecero Matrimonio', 12.50, 25.000, 0.500, 18, 1),
(211, 20, 'Cabecero Individual', 7.50, 25.000, 0.300, 10, 1),
(212, 15, 'Carrito auxiliar', 2.50, 25.000, 0.100, 13, 1),
(213, 15, 'Equipo de Música', 12.50, 25.000, 0.500, 14, 1),
(214, 15, 'Baúl', 3.20, 25.000, 0.128, 15, 1),
(215, 1, 'Mueble de Televisión Modulos', 18.00, 25.000, 0.720, 25, 1),
(216, 5, 'Lámpara de Noche', 1.25, 25.000, 0.050, 19, 1),
(217, 15, 'Rascador de gato', 12.50, 25.000, 0.500, 16, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `leads_contacto`
--

CREATE TABLE `leads_contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `telefono_alternativo` varchar(20) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `origen_direccion` varchar(255) DEFAULT NULL,
  `origen_localidad` varchar(100) DEFAULT NULL,
  `origen_codigo_postal` varchar(10) DEFAULT NULL,
  `destino_direccion` varchar(255) DEFAULT NULL,
  `destino_localidad` varchar(100) DEFAULT NULL,
  `destino_codigo_postal` varchar(10) DEFAULT NULL,
  `fecha_mudanza` date DEFAULT NULL,
  `hora_mudanza` varchar(10) DEFAULT NULL,
  `sin_fecha` tinyint(1) DEFAULT 0,
  `items_seleccionados` text DEFAULT NULL,
  `completado` tinyint(1) DEFAULT 0 COMMENT '0=no completó, 1=completó el proceso',
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `leads_contacto`
--

INSERT INTO `leads_contacto` (`id`, `nombre`, `apellidos`, `email`, `telefono`, `telefono_alternativo`, `notas`, `origen_direccion`, `origen_localidad`, `origen_codigo_postal`, `destino_direccion`, `destino_localidad`, `destino_codigo_postal`, `fecha_mudanza`, `hora_mudanza`, `sin_fecha`, `items_seleccionados`, `completado`, `fecha_registro`, `ip_address`) VALUES
(1, 'Rafa', 'Test', 'nochesdigitales@gmail.com', '627018478', '', '', 'Carrer del Consell de Cent, 221, Eixample, 08011 Barcelona, España', 'Barcelona', NULL, 'C. de José Ortega y Gasset, 22, Salamanca, 28001 Madrid, España', 'Madrid', NULL, '2026-02-28', '12:00', NULL, '{\"205\":2}', 0, '2026-02-19 07:37:53', '89.37.95.219'),
(2, 'Rafa', 'Test', 'nochesdigitales@gmail.com', '627018478', '', '', 'Carrer de la Diputació, 221, Eixample, 08011 Barcelona, España', 'Barcelona', NULL, 'Ronda del Guinardó, 222, Horta-Guinardó, 08041 Barcelona, España', 'Barcelona', NULL, '2026-03-04', '08:00', NULL, '{\"205\":2,\"98\":1}', 0, '2026-02-19 07:41:50', '89.37.95.219'),
(3, 'Tiziana', 'Tedoldi', 'ttedoldi@yahoo.co.uk', '637758224', '', '', '', '', NULL, 'Av. de la Marina, 11310, 11310 San Roque, Cádiz, Spain', 'San Roque', NULL, '2026-02-21', '08:00', NULL, '{\"98\":1,\"97\":1,\"96\":1,\"1\":1,\"148\":2,\"150\":1,\"160\":1,\"21\":1,\"27\":1,\"28\":6,\"164\":1,\"36\":1,\"128\":1,\"43\":2,\"9\":1}', 0, '2026-02-21 04:24:36', '81.35.28.196'),
(4, 'Rubi', 'Cortes', 'rubi.cortes@efimarbella.com', '644978840', '', '', 'Av. de Ceuta, 29602 Marbella, Málaga, Espagne', 'Marbella', NULL, 'C. Pañero, 10530 Serradilla, Cáceres, Espagne', 'Serradilla', NULL, '2026-02-21', '10:00', NULL, '{\"205\":2,\"101\":2,\"96\":1,\"1\":1,\"2\":1,\"148\":1,\"149\":1,\"160\":1,\"161\":5,\"21\":1,\"24\":1,\"36\":1,\"38\":1,\"103\":1,\"128\":2,\"69\":3,\"63\":8}', 0, '2026-02-21 04:55:43', '90.173.196.55'),
(5, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Av. de Ceuta, 29602 Marbella, Málaga, España', 'Marbella', NULL, 'C. Pañero, 10530 Serradilla, Cáceres, España', 'Serradilla', NULL, '2026-02-21', '14:00', NULL, '{\"205\":2,\"101\":2,\"96\":1,\"1\":1,\"2\":1,\"148\":1,\"149\":1,\"160\":1,\"161\":5,\"21\":1,\"24\":1,\"36\":1,\"38\":1,\"103\":1,\"128\":2,\"69\":3,\"63\":8}', 0, '2026-02-21 05:18:12', '90.71.237.167'),
(6, 'Angie', 'Brito toro', 'angiemb95@gmail.com', '602082427', '', '', 'C. Conde de Luna, 11, Distrito Centro, 29014 Málaga, España', 'Málaga', NULL, 'C. las Kábilas, 29400 Ronda, Málaga, España', 'Ronda', NULL, '2026-02-24', '16:00', NULL, '{\"62\":3}', 0, '2026-02-23 05:51:36', '213.195.90.223'),
(7, 'Test', 'Test', 'nochesdigitales@gmail.com', '627018478', '', '', '', '', NULL, 'Madrid, 18199 Cájar, Granada, España', 'Cájar', NULL, '2026-03-14', '14:00', NULL, '{\"205\":2,\"98\":2}', 0, '2026-02-23 06:29:39', '212.102.48.19'),
(8, 'Juan', 'Del Aguila', 'nochesdigitales@gmail.com', '627018478', '', '', '', '', NULL, 'Carrer de Mallorca, 221, Eixample, 08008 Barcelona, España', 'Barcelona', NULL, '2026-03-14', '08:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-02-23 06:31:12', '212.102.48.19'),
(9, 'Simona', 'Jonsson', 'simonajonsson59@gmail.com', '643646983', '', 'la fecha es aproximada', 'Pje. Don Valentín Martínez, Distrito Centro, Málaga, Španělsko', 'Málaga', NULL, 'C. Ancha del Carmen, Distrito Centro, 29002 Málaga, Španělsko', 'Málaga', NULL, '2026-03-03', '12:00', NULL, '{\"205\":1,\"98\":2,\"1\":1,\"2\":1,\"152\":1,\"161\":2}', 0, '2026-02-23 10:38:27', '62.87.103.47'),
(10, 'Amaya', 'Castillo angulo', 'Amaya.castilloangulo@hotmail.com', '627563234', '', '', 'C. de Alemania, 29630 Benalmádena, Málaga, España', 'Benalmádena', NULL, 'C. de Finlandia, 29630 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-03-20', '10:00', NULL, '{\"205\":1,\"98\":1,\"101\":1,\"96\":1,\"1\":1,\"148\":2,\"36\":3,\"104\":1,\"70\":1,\"127\":1}', 0, '2026-02-25 00:41:57', '90.166.201.117'),
(11, 'Myriam', 'Ocaña', 'my.oc.ma@gmail.com', '675971888', '', '', 'C. Ceuta, 29680 Estepona, Málaga, España', 'Estepona', NULL, 'Rúa das Augas, 32004 Ourense, España', '', NULL, '2026-02-26', '08:00', NULL, '{\"96\":1,\"22\":1,\"36\":1,\"69\":1}', 0, '2026-02-26 03:59:55', '81.38.213.34'),
(12, 'sara', 'alberola', 'sarra.alberola@gmail.com', '639253331', '', '', 'Passeig de la República de Malta, 46760 Tavernes de la Valldigna, Valencia, España', 'Tavernes de la Valldigna', NULL, 'C. Plato, 40, 29200 Antequera, Málaga, España', 'Antequera', NULL, '2026-03-12', '10:00', NULL, '{\"150\":1}', 0, '2026-02-28 13:04:35', '91.206.194.28'),
(13, 'Maria', 'Buendia', 'ikerlopezbuendia@gmail.com', '696736884', '', '', 'Pl. Mayor, Valladolid, España', 'Valladolid', NULL, 'C. Prta de Ubeda, 23591 Larva, Jaén, España', 'Larva', NULL, '2026-03-09', '10:00', NULL, '{\"205\":1,\"97\":1,\"101\":1}', 0, '2026-03-01 12:23:22', '90.167.158.174'),
(14, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. del Santuario, 47002 Valladolid, España', 'Valladolid', NULL, 'C. Siete de Mayo, 23591 Larva, Jaén, España', 'Larva', NULL, '2026-03-26', '18:00', NULL, '{\"97\":1}', 0, '2026-03-02 06:32:45', '90.71.237.167'),
(15, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Mónaco, Cruz de Humilladero, 29004 Málaga, España', 'Málaga', NULL, 'C. Jimera de Libar, Cruz de Humilladero, 29006 Málaga, España', 'Málaga', NULL, '2026-03-27', '14:00', NULL, '{\"98\":1,\"162\":1,\"171\":1,\"26\":1,\"28\":4,\"36\":1,\"9\":1,\"8\":2,\"63\":10,\"50\":3,\"185\":1}', 0, '2026-03-02 07:47:55', '90.71.237.167'),
(16, 'jose', 'del amo', 'josedelamomontero@gmail.com', '622315598', '', 'solicitud de presupuesto.', 'C. Mármoles, Distrito Centro, 29007 Málaga, España', 'Málaga', NULL, 'C. Malaka, Puerto de la Torre, 29190 Málaga, España', 'Málaga', NULL, '2026-03-19', '10:00', NULL, '{\"98\":1,\"97\":1,\"96\":1,\"1\":1,\"148\":1,\"170\":1}', 0, '2026-03-02 08:53:29', '77.224.75.103'),
(17, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. de Alemania, 11, 29630 Benalmádena, Málaga, España', 'Benalmádena', NULL, 'C. de Finlandia, 26, 29630 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-03-19', '14:00', NULL, '{\"96\":1,\"1\":1,\"148\":2,\"161\":1,\"170\":3,\"171\":1,\"25\":1,\"36\":1,\"70\":1,\"146\":4,\"147\":1,\"9\":1,\"8\":2,\"185\":2}', 0, '2026-03-02 10:12:46', '90.71.237.167'),
(18, 'Celia', 'Conejoi MArquez', 'celiaconem@gmail.com', '698346835', '', '', 'C. Atarazanas, Distrito Centro, 29005 Málaga, España', 'Málaga', NULL, 'C. Marqués de Ovieco, 8, Bailén-Miraflores, 29011 Málaga, España', 'Málaga', NULL, '2026-03-16', '10:00', NULL, '{\"98\":7,\"97\":1}', 0, '2026-03-06 04:18:41', '212.102.48.19'),
(19, 'Mayte', 'Me', 'mayment4@gmail.com', '609819944', '', 'Es solo transportar un sofá aprovechando una mudanza de ustedes', '', '', NULL, 'A Coruña, La Coruña, 15003 La Coruña, España', 'La Coruña', NULL, '2026-03-09', '14:00', NULL, '{\"2\":1}', 0, '2026-03-08 21:34:43', '83.34.113.102'),
(20, 'Mayte', 'Me', 'mayment4@gmail.com', '609819944', '609819944', 'Es solo transportar un sofá aprovechando una mudanza de ustedes', 'Av. Málaga Oloroso, Cdad. Jardín, 29014 Málaga, España', 'Málaga', NULL, 'Rúa Manuel Azaña, A Coruña, 15011 A Coruña, España', 'A Coruña', NULL, '2026-03-14', '10:00', NULL, '{\"148\":1}', 0, '2026-03-08 21:37:53', '83.34.113.102'),
(21, 'Francisco', 'Caamaño', 'fjcaamano@gmail.com', '679462868', '', '', 'Calle de Maldonado, Salamanca, Madrid, España', 'Madrid', NULL, 'C. Sta. Ana, 29602 Marbella, Málaga, España', 'Marbella', NULL, '2026-03-16', '08:00', NULL, '{\"19\":1,\"102\":1,\"9\":1,\"8\":1}', 0, '2026-03-09 05:52:00', '81.45.82.187'),
(22, 'JOSE CARLOS', 'MONTES', 'jcmontesz@hotmail.com', '666666666', '666666666', '', 'Av. de las Postas, Cdad. Jardín, 29014 Málaga, España', 'Málaga', NULL, 'C. Limonero, La Cala del Moral, Málaga, España', 'La Cala del Moral', NULL, '2026-03-09', '16:00', NULL, '{\"148\":1}', 0, '2026-03-09 09:59:53', '66.81.182.249'),
(23, 'Mercedes', 'Scanlon Barranco', 'mercedesscanlon@gmail.com', '652925314', '', '', 'Av. de Mijas, Las Lagunas de Mijas, Málaga, Spain', 'Las Lagunas de Mijas', NULL, 'C. Francisco Tubino, 11360 San Roque, Cádiz, Spain', 'San Roque', NULL, '2026-03-13', '14:00', NULL, '{\"148\":1}', 0, '2026-03-10 08:27:26', '178.208.204.88'),
(24, 'Maricarmen', 'Herrera Gutierrez', 'maricarmen8349@gmail.com', '677745576', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-28', '08:00', NULL, '{\"128\":2,\"42\":2,\"9\":1,\"8\":1,\"63\":10,\"201\":1}', 0, '2026-03-10 09:21:26', '79.116.225.138'),
(25, 'Maricarmen', 'Herrera Gutierrez', 'maricarmen8349@gmail.com', '677745576', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-28', '08:00', NULL, '{\"128\":2,\"42\":2,\"9\":1,\"8\":1,\"63\":10,\"201\":1}', 0, '2026-03-10 09:24:25', '79.116.225.138'),
(26, 'Test', 'Test', 'rafa.guerrero@datadicoco.com', '600000000', '', '', 'Carrer de Balmes, 221, Sarrià-Sant Gervasi, 08006 Barcelona, España', 'Barcelona', NULL, 'Travessera de les Corts, 222, Les Corts, 08028 Barcelona, España', 'Barcelona', NULL, '2026-03-11', '08:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-03-10 19:55:32', '212.102.48.3'),
(27, 'Test', 'Test', 'rafa.guerrero@datadicoco.com', '600000000', '', '', 'Carrer de Balmes, 221, Sarrià-Sant Gervasi, 08006 Barcelona, España', 'Barcelona', NULL, 'Carrer de Mallorca, 221, Eixample, 08008 Barcelona, España', 'Barcelona', NULL, '2026-03-10', '14:00', NULL, '{\"205\":100}', 0, '2026-03-10 20:09:08', '212.102.48.3'),
(29, 'Tatiana', 'Tovar', 'tatianatovar13426@gmail.com', '643080198', '', '', 'C. Pasadera, 26006 Logroño, La Rioja, España', 'Logroño', NULL, 'C. España, Málaga-Este, Málaga, España', 'Málaga', NULL, '2026-04-10', '10:00', NULL, '{\"209\":1}', 0, '2026-03-12 05:36:45', '79.117.185.2'),
(30, 'Asunción', 'Chía Gutiérrez', 'Asuntichia@gmail.com', '666708170', '', '', 'SE-20, Sevilla, España', 'Sevilla', NULL, 'C. Gilena, 41006 Sevilla, España', 'Sevilla', NULL, '2026-03-19', '10:00', NULL, '{\"101\":1}', 0, '2026-03-13 11:41:27', '185.238.145.89'),
(31, 'Julia', 'Sánchez Linares', 'julialinares9@gmail.com', '610455292', '610455292', '', '', '', NULL, '', '', NULL, '2026-03-17', '10:00', NULL, '{\"98\":3}', 0, '2026-03-16 05:33:59', '85.61.41.191'),
(32, 'Julia', 'Sánchez Linares', 'julialinares9@gmail.com', '610455292', '610455292', '', '', '', NULL, '', '', NULL, '2026-03-17', '18:00', NULL, '{\"98\":3}', 0, '2026-03-16 07:00:07', '85.61.41.191'),
(33, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. Diderot, Churriana, 29004 Málaga, España', 'Málaga', NULL, 'C. Laredo, Murcia, España', 'Murcia', NULL, '2026-03-18', '10:00', NULL, '{\"98\":2,\"148\":1}', 0, '2026-03-16 07:05:31', '90.167.55.72'),
(34, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-21', '12:00', NULL, '{\"6\":1,\"128\":2,\"9\":1,\"62\":1,\"63\":7,\"201\":1,\"188\":2,\"189\":2}', 0, '2026-03-18 05:32:49', '90.71.239.103'),
(35, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-21', '12:00', NULL, '{\"6\":1,\"128\":2,\"9\":1,\"62\":1,\"63\":7,\"201\":1,\"188\":2}', 0, '2026-03-18 05:33:52', '90.71.239.103'),
(36, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-21', '12:00', NULL, '{\"6\":1,\"128\":2,\"42\":2,\"9\":1,\"62\":1,\"63\":7,\"201\":1}', 0, '2026-03-18 05:36:40', '90.71.239.103'),
(37, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-21', '12:00', NULL, '{\"96\":1,\"128\":2,\"42\":2,\"9\":1,\"62\":1,\"63\":7,\"201\":1}', 0, '2026-03-18 05:39:39', '90.71.239.103'),
(38, 'Maricarmen', 'Herrera Gutierrez', 'saura18910511@gmail.com', '658834749', '', '', 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Turquesa, 30310 Cartagena, Murcia, España', 'Cartagena', NULL, '2026-03-24', '08:00', NULL, '{\"6\":1,\"128\":2,\"42\":2,\"9\":1,\"62\":1,\"63\":7,\"201\":1}', 0, '2026-03-18 06:02:15', '90.71.239.103'),
(40, 'Jesus', 'Prieto', 'jesusprietomier@gmail.com', '644362719', '', '', 'C. Alta, 6, Distrito Centro, 29012 Málaga, España', 'Málaga', NULL, 'C. Cuarteles, Distrito Centro, 29002 Málaga, España', 'Málaga', NULL, '2026-04-04', '08:00', NULL, '{\"205\":1,\"101\":1,\"96\":1,\"148\":1,\"161\":1,\"209\":1,\"36\":1,\"104\":1,\"70\":1,\"128\":2,\"210\":1,\"216\":2,\"62\":5,\"185\":1,\"186\":1,\"189\":1,\"196\":1,\"197\":1}', 0, '2026-03-19 02:51:18', '90.167.158.158'),
(41, 'Gemma', 'Martin', 'gemmam073@gmail.com', '618875489', '', '', 'C. Segismundo Moret, 1, 11012 Cádiz, España', 'Cádiz', NULL, 'C. del Capitán Blanco Argibay, 184, Tetuán, 28029 Madrid, España', 'Madrid', NULL, '2026-03-23', '12:00', NULL, '{\"62\":11,\"63\":11,\"64\":3,\"66\":1,\"85\":1,\"86\":1,\"87\":3,\"88\":3}', 0, '2026-03-19 17:04:45', '212.225.225.102'),
(42, 'Gemma', 'Martin', 'gemmam073@gmail.com', '618875489', '', '', 'C. Segismundo Moret, 1, Bailén-Miraflores, 29011 Málaga, España', 'Málaga', NULL, 'C. del Capitán Blanco Argibay, Tetuán, 28029 Madrid, España', 'Madrid', NULL, '2026-03-23', '12:00', NULL, '{\"62\":4,\"63\":15,\"64\":3,\"66\":1,\"85\":1,\"86\":1,\"88\":3}', 0, '2026-03-19 17:07:44', '212.225.225.102'),
(43, 'Rubi', 'Ortiz', 'rortizyepes@gmail.com', '604896130', '', '', 'C. de Leopoldo Panero, 10, Churriana, 29140 Málaga, España', 'Málaga', NULL, 'C. Constitución, 24, 29130 Alhaurín de la Torre, Málaga, España', 'Alhaurín de la Torre', NULL, '2026-03-20', '12:00', NULL, '{\"150\":1,\"19\":1,\"21\":1}', 0, '2026-03-19 18:06:22', '188.26.222.27'),
(44, 'David', 'Guerrero Espinosa', 'davidealer@gmail.com', '606636058', '', 'Sofá chaise long', 'C. Catamarán, 29130 Alhaurín de la Torre, Málaga, España', 'Alhaurín de la Torre', NULL, 'Cam. Cta. del Palmar, 29130 Alhaurín de la Torre, Málaga, España', 'Alhaurín de la Torre', NULL, '2026-03-24', '12:00', NULL, '{\"148\":1}', 0, '2026-03-20 18:24:48', '217.61.226.112'),
(45, 'David', 'Muñoz Herrera', 'davidmh19920@gmail.com', '624381065', '', 'En el listado he puesto alguna caja más de las que tengo ya preparadas, por si salen más cosas para añadir a la mudanza. Más vale prevenir que curar.', 'Pintor Berrobianco Meléndez, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Gregorio de Frías, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, '2026-03-24', '16:00', NULL, '{\"100\":1,\"96\":1,\"19\":1,\"28\":1,\"9\":1,\"174\":1,\"62\":1,\"63\":22,\"64\":8,\"87\":8,\"208\":1,\"141\":1,\"214\":1,\"190\":1}', 0, '2026-03-23 04:46:12', '79.147.176.96'),
(46, 'Pablo', 'Candau Lozano', 'sevillacandau@gmail.com', '611420706', '', '', 'C. Granada, 18, 29400 Ronda, Málaga, España', 'Ronda', NULL, 'Av. de Grecia, 35, 41012 Sevilla, España', 'Sevilla', NULL, '2026-04-14', '10:00', NULL, '{\"9\":1,\"8\":1}', 0, '2026-03-23 05:37:10', '46.25.169.11'),
(47, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Calle del, Pintor Berrobianco Meléndez, 3, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Gregorio de Frías, 3, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, '2026-03-24', '12:00', NULL, '{\"98\":1,\"6\":1,\"96\":1,\"19\":1,\"62\":2,\"63\":20,\"64\":10,\"87\":10,\"141\":1,\"214\":1}', 0, '2026-03-23 06:09:12', '90.71.237.167'),
(48, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Calle del, Pintor Berrobianco Meléndez, 3, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, 'C. Gregorio de Frías, 3, Carretera de Cádiz, 29006 Málaga, España', 'Málaga', NULL, '2026-03-24', '12:00', NULL, '{\"100\":1,\"96\":1,\"19\":1,\"28\":1,\"69\":1,\"9\":1,\"174\":1,\"62\":1,\"63\":22,\"64\":8,\"87\":8,\"208\":1,\"141\":1,\"214\":1}', 0, '2026-03-23 06:13:15', '90.71.237.167'),
(49, 'Francisca', 'Campoy  Gomez', 'franchecg67@gmail.com', '695902959', '', '', 'Cam. de los Guindos, Carretera de Cádiz, 29004 Málaga, España', 'Málaga', NULL, 'Av. de Molière, Carretera de Cádiz, 29004 Málaga, España', 'Málaga', NULL, '2026-05-18', '08:00', NULL, '{\"62\":10}', 0, '2026-03-24 10:09:26', '66.81.186.67'),
(50, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Cam. de los Guindos, Carretera de Cádiz, 29004 Málaga, España', 'Málaga', NULL, 'Av. de Molière, Carretera de Cádiz, 29004 Málaga, España', 'Málaga', NULL, '2026-05-05', '08:00', NULL, '{\"62\":10}', 0, '2026-03-24 13:06:57', '90.71.239.103'),
(51, 'Antonio', 'Moreno Postigo', 'antonio777mp@gmail.com', '641614326', '641614326', 'Transportar 27 placas Sandwich y varias cosas más', 'Pl. Mayor, Churriana, 29140, Málaga, España', '', NULL, 'Bda. Nueva Aljaima, 29580, Málaga, España', '', NULL, '2026-04-07', '12:00', NULL, '{\"215\":1}', 0, '2026-03-25 21:45:06', '79.117.98.229'),
(52, 'Ana', 'García', '7_objetos.solado@icloud.com', '627903128', '', '', 'C. Victoria, Distrito Centro, 29012 Málaga, España', 'Málaga', NULL, 'Av. Cartagena, 29604 Marbella, Málaga, España', 'Marbella', NULL, '2026-03-31', '16:00', NULL, '{\"205\":1,\"98\":1,\"101\":1,\"1\":1,\"152\":1}', 0, '2026-03-26 14:20:51', '104.28.88.127'),
(57, 'Catalina', 'Bellinghausen Ariztía', 'catabellinghausen@gmail.com', '672591706', '672591706', '', 'C. Manuel del Palacio, Málaga-Este, Málaga, España', 'Málaga', NULL, 'C. Maestranza, 29016 Málaga, España', 'Málaga', NULL, '2026-04-27', '10:00', NULL, '{\"98\":1,\"101\":2,\"100\":2,\"96\":2,\"1\":1,\"152\":2,\"171\":2,\"26\":1,\"27\":1,\"28\":4,\"36\":1,\"104\":1,\"102\":1,\"70\":1,\"42\":1,\"168\":1,\"9\":1,\"8\":3,\"175\":2,\"50\":1,\"214\":1,\"189\":4,\"192\":2}', 0, '2026-03-27 06:36:24', '77.225.78.17'),
(58, 'Gema', 'Esteban', 'gema.estesan@gmail.com', '665030629', '', '', 'C. Barcelona, 7, 29793 Los Llanos, Málaga, España', 'Los Llanos', NULL, 'Calle del Matadero, 2, Tetuán, 28039 Madrid, España', 'Madrid', NULL, '2026-06-20', '08:00', NULL, '{\"63\":10}', 0, '2026-03-31 05:04:54', '82.159.13.110'),
(59, 'Luis', 'Martínez Rodrigo', 'mrcaballos@hotmail.com', '658106536', '658106536', '', 'C. del Alcalde de la Cruz Ceballos, Poniente Sur, 14004 Córdoba, España', 'Córdoba', NULL, 'C. Frigiliana, Carretera de Cádiz, 29003 Málaga, España', 'Málaga', NULL, '2026-05-15', '08:00', NULL, '{\"188\":1}', 0, '2026-03-31 05:27:38', '84.127.207.40'),
(60, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. del Alcalde de la Cruz Ceballos, Poniente Sur, 14004 Córdoba, España', 'Córdoba', NULL, 'C. Frigiliana, Carretera de Cádiz, 29003 Málaga, España', 'Málaga', NULL, '2026-05-01', '14:00', NULL, '{\"188\":1}', 0, '2026-03-31 11:29:16', '104.28.88.126'),
(61, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Ramos Puente, 29620 Torremolinos, Málaga, España', 'Torremolinos', NULL, 'C. Pérez de Castro, Centro, 14003 Córdoba, España', 'Córdoba', NULL, '2026-04-02', '16:00', NULL, '{\"96\":2,\"148\":1,\"19\":1,\"21\":1,\"22\":1,\"24\":1,\"36\":1,\"104\":2,\"70\":2,\"147\":1,\"157\":2,\"51\":1,\"62\":1,\"63\":4,\"64\":2,\"86\":1,\"188\":2}', 0, '2026-04-01 13:12:59', '90.166.18.129'),
(62, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', '', 'C. Manrique, 21, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-06', '10:00', NULL, '{\"63\":15,\"64\":15}', 0, '2026-04-02 06:53:30', '38.41.16.171'),
(63, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', '', 'Calle de Narciso Serra, 15, Retiro, 28007 Madrid, España', 'Madrid', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-06', '10:00', NULL, '{\"63\":15,\"64\":15}', 0, '2026-04-02 06:59:38', '38.41.16.171'),
(64, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Calle de Narciso Serra, 15, Retiro, 28007 Madrid, España', 'Madrid', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-03', '10:00', NULL, '{\"62\":15,\"63\":15}', 0, '2026-04-02 07:07:46', '90.166.19.209'),
(65, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', '', 'C. Manrique, 21, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-06', '14:00', NULL, '{\"63\":15,\"64\":15}', 0, '2026-04-02 07:14:02', '38.41.16.171'),
(66, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', '', 'Calle de Narciso Serra, 15, Retiro, 28007 Madrid, España', 'Madrid', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-07', '08:00', NULL, '{\"63\":15,\"64\":15}', 0, '2026-04-02 07:30:30', '38.41.16.171'),
(67, 'EXPERIMENTART, S.L.', 'EXPERIMENTART, S.L.', 'eventos@artwine.es', '34668587025', '', '', 'C. Manrique, 21, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-08', '08:00', NULL, '{\"63\":15,\"64\":15}', 0, '2026-04-02 07:43:56', '38.41.16.171'),
(68, 'Guillermo', 'López Bravo', 'guillelobra28@gmail.com', '638978858', '', '', 'C. Alférez González Berrocal, Cruz de Humilladero, 29007 Málaga, España', 'Málaga', NULL, 'Av. Ntra. Sra. de las Guías, Cdad. Jardín, 29014 Málaga, España', 'Málaga', NULL, '2026-04-07', '18:00', NULL, '{\"205\":1,\"36\":1}', 0, '2026-04-03 10:13:54', '79.116.107.177'),
(69, 'Guillermo', 'López Bravo', 'guillelobra28@gmail.com', '638978858', '', '', 'C. Alférez González Berrocal, Cruz de Humilladero, 29007 Málaga, España', 'Málaga', NULL, 'Av. Ntra. Sra. de las Guías, Cdad. Jardín, 29014 Málaga, España', 'Málaga', NULL, '2026-04-07', '18:00', NULL, '{\"205\":1,\"36\":1}', 0, '2026-04-03 10:32:50', '77.226.182.46'),
(70, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'Calle de Narciso Serra, 15, Retiro, 28007 Madrid, España', 'Madrid', NULL, 'Carrer de la Mare de Déu dels Desemparats, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-22', '08:00', NULL, '{\"24\":1,\"62\":58}', 0, '2026-04-05 04:32:49', '104.28.88.128'),
(71, 'Dayana', 'Herrera', 'samsaray@gmail.com', '698438614', '', '', 'Blas de Otero Kalea, 01010 Vitoria-Gasteiz, Araba, España', 'Vitoria-Gasteiz', NULL, 'C. Ágave, 29639 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-04-30', '10:00', NULL, '{\"205\":2,\"98\":4,\"38\":2,\"69\":2,\"62\":2,\"208\":1,\"141\":2}', 0, '2026-04-05 06:40:52', '178.139.163.49'),
(72, 'Daniel', 'Gilaranz', 'daniel@xyrex.com', '637211667', '', '', 'C. Manrique, 18, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'Av. Moscatel, 41, 29740 Torre del Mar, Málaga, España', 'Torre del Mar', NULL, '2026-04-11', '10:00', NULL, '{\"1\":1,\"38\":1,\"104\":1}', 0, '2026-04-06 05:13:49', '213.27.193.18'),
(73, 'Jose Carlos', 'Rodríguez Díaz', 'joey_rodi@hotmail.com', '636170442', '', '', 'Tr.ª de las Fuentes, 28701 San Sebastián de los Reyes, Madrid, España', 'San Sebastián de los Reyes', NULL, 'C. Horno Pan Cocer, 18690 Almuñécar, Granada, España', 'Almuñécar', NULL, '2026-04-13', '16:00', NULL, '{\"36\":1,\"103\":1,\"8\":1,\"63\":4}', 0, '2026-04-06 06:19:27', '195.77.203.66'),
(74, 'Nicole', 'Tatavitto', 'marlene.fgr@icloud.com', '602295592', '', '', 'Urb. La Reserva, 29604 Marbella, Málaga, España', 'Marbella', NULL, 'C. Príncipe de Asturias, 6, 29520 Fuente de Piedra, Málaga, España', 'Fuente de Piedra', NULL, '2026-04-27', '08:00', NULL, '{\"205\":1,\"97\":1,\"96\":1,\"2\":1,\"160\":1,\"209\":1,\"19\":1,\"21\":1,\"22\":1,\"25\":1,\"28\":6,\"81\":1,\"145\":1,\"207\":1,\"36\":1,\"103\":2,\"70\":1,\"128\":2,\"69\":1,\"43\":2,\"41\":2,\"206\":2,\"146\":5,\"147\":1,\"156\":1,\"168\":1,\"179\":1,\"180\":2,\"49\":1,\"51\":2,\"144\":1,\"9\":1,\"8\":1,\"7\":1,\"173\":1,\"174\":1,\"62\":6,\"66\":1,\"85\":1,\"86\":1,\"208\":1,\"141\":2,\"176\":1,\"182\":1,\"200\":1,\"203\":1,\"213\":1}', 0, '2026-04-07 07:59:36', '88.30.19.153'),
(75, 'Raquel', 'Cisneros Martinez', 'raquelcis@hotmail.es', '645863738', '', '', 'C. Manuel Flores Calderón, Puerto de la Torre, 29010 Málaga, España', 'Málaga', NULL, 'C. Guadalhorce, Churriana, 29004, Málaga, España', '', NULL, '2026-04-13', '12:00', NULL, '{\"36\":1}', 0, '2026-04-07 23:49:56', '176.113.85.176'),
(76, 'Ana', 'Salinero Soriano', 'anasalinerosoriano@gmail.com', '674458794', '', 'Hay ascensor en ambos pisos y garaje en el mismo edificio donde poder entrar con furgoneta para cargar y descargar.', 'Av. Ricardo Soriano, 53, 29601 Marbella, Málaga, España', 'Marbella', NULL, 'Av. Bulevar Príncipe Alfonso de Hohenlohe, 29602 Marbella, Málaga, España', 'Marbella', NULL, '2026-05-11', '10:00', NULL, '{\"101\":2,\"107\":1,\"96\":1,\"145\":1,\"38\":1,\"128\":1,\"206\":1,\"174\":1,\"62\":5,\"63\":15,\"66\":2,\"85\":2,\"186\":1,\"196\":1,\"197\":1,\"199\":1}', 0, '2026-04-08 06:26:37', '79.144.118.10'),
(77, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. Manuel Flores Calderón, Puerto de la Torre, 29010 Málaga, España', 'Málaga', NULL, 'C. Guadalhorce, 2, 29510 Álora, Málaga, España', 'Álora', NULL, '2026-04-09', '08:00', NULL, '{\"36\":1}', 0, '2026-04-08 07:40:44', '104.28.88.129'),
(78, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. Manuel Flores Calderón, Puerto de la Torre, 29010 Málaga, España', 'Málaga', NULL, 'C. Guadalhorce, Churriana, 29004 Málaga, España', 'Málaga', NULL, '2026-04-17', '12:00', NULL, '{\"36\":1}', 0, '2026-04-08 07:43:25', '104.28.88.126'),
(79, 'Cristina', 'Díaz Ortiz', 'cdiazortiz94@gmail.com', '689075642', '', 'El edificio no tiene ascensor. Sería para después de las 15h ya que entraría en el piso por la mañana', 'C. Almería, 41800 Sanlúcar la Mayor, Sevilla, España', 'Sanlúcar la Mayor', NULL, 'Passatge Progrés, 08206 Sabadell, Barcelona, España', 'Sabadell', NULL, '2026-05-16', '16:00', NULL, '{\"106\":1,\"62\":8,\"141\":1}', 0, '2026-04-08 15:44:03', '79.116.245.20'),
(80, 'Loli', 'Belso Oribe', 'lolibelso68@gmail.com', '661206038', '', '', 'C. Marqués de Larios, Distrito Centro, Málaga, España', 'Málaga', NULL, 'Argenta Kalea, 48903 San Vicente de Barakaldo, Bizkaia, España', 'San Vicente de Barakaldo', NULL, '2026-04-13', '10:00', NULL, '{\"36\":1}', 0, '2026-04-09 02:47:34', '85.87.87.197'),
(81, 'Antonio', 'Ferre Alonso', 'antonio.ferre.alonso@gmail.com', '653336086', '', 'hay ascensor', 'C. Victoria, 8, Distrito Centro, 29012 Málaga, España', 'Málaga', NULL, 'C. Don Cristian, 48, Distrito Centro, 29007 Málaga, España', 'Málaga', NULL, '2026-04-15', '10:00', NULL, '{\"1\":1,\"162\":1,\"170\":3,\"171\":1}', 0, '2026-04-09 04:55:32', '212.169.221.124'),
(82, 'Maje', 'Muñiz', 'majemsevilla@gmail.com', '654025362', '', '', 'C. Kandinsky, 20, Teatinos-Universidad, 29010 Málaga, Spain', 'Málaga', NULL, 'Isla Gomera, 17, Noroeste, 14011 Córdoba, Spain', 'Córdoba', NULL, '2026-04-28', '08:00', NULL, '{\"98\":1,\"116\":1,\"96\":1,\"171\":1,\"128\":2,\"206\":2,\"9\":2,\"8\":4,\"106\":1,\"174\":1,\"62\":5,\"63\":10,\"64\":10,\"66\":2,\"85\":2,\"86\":1,\"87\":4,\"88\":10,\"175\":1,\"182\":1,\"214\":1}', 0, '2026-04-09 06:09:26', '66.81.178.101'),
(83, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Pg. de Fabra i Puig, Barcelona, España', 'Barcelona', NULL, 'Carrer J-K Zona Industrial, 43810, Tarragona, España', '', NULL, '2026-04-15', '16:00', NULL, '{\"62\":10}', 0, '2026-04-09 06:24:42', '212.12.120.243'),
(84, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '65834749', '', '', 'C. Tortola, 29639 Benalmádena, Málaga, España', 'Benalmádena', NULL, 'Av. de los Argonautas, 29639 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-04-13', '10:00', NULL, '{\"161\":1,\"163\":1,\"171\":1,\"102\":1,\"70\":1,\"62\":15}', 0, '2026-04-09 13:58:49', '104.28.88.127'),
(85, 'Silvia', 'Zamora', 'dolomitas05@hotmail.com', '601393253', '', 'Son los dos baúles de la foto y dos más pequeños de dormitorio más unas plantas de tamaño mediano que pueden ser 15. Hay que recoger los baúles grandes y algunas plantas en una casa cerca de la mía en Garrucha y el resto en el piso que tiene rampa y ascensor. El piso de Mijas tiene Son los dos baúles de la foto y dos más pequeños de dormitorio más unas plantas de tamaño mediano que pueden ser 15. Hay que recoger los baúles grandes y algunas plantas en una casa cerca de la mía en Garrucha y el resto en el piso que tiene rampa y ascensor. El piso de Mijas tiene rampa y es un bajo.', 'C. Tenis, 4, 04630 Garrucha, Almería, España', 'Garrucha', NULL, 'Cmo. de Coín, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, '2026-08-30', '08:00', NULL, '{\"62\":6,\"63\":6,\"64\":3,\"65\":1,\"66\":1,\"85\":1,\"87\":1,\"88\":2}', 0, '2026-04-09 18:29:45', '92.176.151.252'),
(86, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. Manuel del Palacio, Málaga-Este, Málaga, España', 'Málaga', NULL, 'C. Maestranza, 29016 Málaga, España', 'Málaga', NULL, '2026-04-16', '12:00', NULL, '{\"98\":1,\"97\":1,\"96\":2,\"1\":1,\"152\":2,\"170\":2,\"25\":1,\"26\":4,\"27\":1,\"36\":1,\"104\":1,\"70\":2,\"147\":1,\"158\":1,\"9\":1,\"50\":1,\"188\":1,\"192\":2}', 0, '2026-04-10 05:09:35', '146.75.210.14'),
(87, 'Nadia', 'Saura', 'saura18910511@gmail.com', '658834749', '', '', 'C. Manuel del Palacio, Málaga-Este, Málaga, España', 'Málaga', NULL, 'C. Maestranza, 29016 Málaga, España', 'Málaga', NULL, '2026-04-18', '10:00', NULL, '{\"98\":1,\"101\":2,\"100\":2,\"96\":2,\"1\":1,\"152\":2,\"171\":2,\"26\":1,\"27\":1,\"28\":4,\"36\":1,\"104\":1,\"102\":1,\"70\":1,\"42\":1,\"168\":1,\"9\":1,\"8\":3,\"50\":1,\"214\":1,\"189\":4,\"192\":2}', 0, '2026-04-10 05:19:37', '90.161.210.55'),
(88, 'Antonio', 'Alcantara changa', 'alcantara1074@hotmail.com', '647953848', '', '', 'Madrid Etorb., Donostia / San Sebastián, Gipuzkoa, España', 'Donostia / San Sebastián', NULL, 'C. Mayor, 29660 Marbella, Málaga, España', 'Marbella', NULL, '2026-04-20', '08:00', NULL, '{\"36\":4,\"37\":1,\"38\":1,\"39\":1,\"40\":1,\"67\":1,\"105\":1,\"104\":1,\"102\":1,\"103\":1,\"70\":1,\"128\":1,\"127\":1}', 0, '2026-04-10 09:08:09', '90.167.185.245'),
(89, 'Nadia', 'Saura', 'nadiasaura.18910511@icloud.com', '658834749', '', '', 'C. Luis Cernuda, 29639 Benalmádena, Málaga, España', 'Benalmádena', NULL, 'Av. de los Argonautas, 29639 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-04-24', '10:00', NULL, '{\"205\":3,\"107\":3,\"25\":1,\"28\":4,\"179\":2,\"106\":1,\"7\":1,\"62\":6}', 0, '2026-04-10 10:29:41', '104.28.88.128'),
(90, 'Art', 'Wine', 'eventos@artwine.es', '34668587025', '', 'Hola quisiéramos realizar una cotización\r\n\r\naproximadamente son \r\n\r\nSmall boxes (30x30x30cm, max. 11kg): 15\r\n\r\nMedium boxes (46x46x46cm, max. 19kg): 20\r\n\r\nLarge boxes (61x46x46cm, max. 27kg): 5\r\n\r\nUstedes hacen envios con servicios de pallet ? De ser así ustedes acomodan las cajas o debe estar paletizado?', 'C. Manrique, 21, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'Carrer de la Mare de Déu dels Desemparats, 14, Gràcia, 08012 Barcelona, España', 'Barcelona', NULL, '2026-04-15', '12:00', NULL, '{\"62\":5,\"63\":15,\"64\":20}', 0, '2026-04-10 11:36:22', '38.41.16.125'),
(91, 'María', 'Soto Pardo', 'mariasotopardo@gmail.com', '619822533', '', 'El piso desde donde se hace la mudanza es un cuarto sin ascensor', 'C. Pintor Pedro Sáenz, Distrito Centro, 29007 Málaga, España', 'Málaga', NULL, 'C. Zamorano, Distrito Centro, 29009 Málaga, España', 'Málaga', NULL, '2026-04-17', '10:00', NULL, '{\"96\":1,\"150\":1,\"36\":1,\"104\":1,\"70\":3,\"42\":1}', 0, '2026-04-11 08:49:22', '31.221.149.92'),
(92, 'Juan Miguel', 'Fernández Hitos', 'Ferhitos1984@gmail.com', '667424526', '679452408', '', 'Av. de Iker Casillas, 28935 Móstoles, Madrid, España', 'Móstoles', NULL, 'C. las Naciones, 29630 Benalmádena, Málaga, España', 'Benalmádena', NULL, '2026-04-25', '08:00', NULL, '{\"205\":1,\"101\":1,\"1\":1,\"162\":1,\"215\":1}', 0, '2026-04-12 08:35:50', '46.222.189.22'),
(93, 'Laura', 'Aranda Rivera', 'nenkheftka3@gmail.com', '656487537', '610635307', '', 'C. Arrecife, 29720 La Cala del Moral, Málaga, España', 'La Cala del Moral', NULL, 'C. Canarias, 03130 Gran Alacant, Alicante, España', 'Gran Alacant', NULL, '2026-06-22', '10:00', NULL, '{\"6\":1,\"96\":1}', 0, '2026-04-13 05:06:06', '79.112.52.227'),
(94, 'Noelia', 'Romero rodriguez', 'noropi86@hotmail.com', '600818672', '657879016', '', 'C. Tirso de Molina, 18, 21620 Trigueros, Huelva, España', 'Trigueros', NULL, 'Pl. Teresa Panza, 3, 3d, 21007 Huelva, España', 'Huelva', NULL, '2026-04-21', '10:00', NULL, '{\"116\":1}', 0, '2026-04-14 00:31:02', '90.167.158.14'),
(95, 'Marta', 'Munk de Alba', 'marta.munk@gmail.com', '672098791', '', 'Necesito hacer un porte de una mesa de centro de 30kg aproximadamente.', 'C. Juan Valera, 2, Málaga-Este, 29017 Málaga, Spain', 'Málaga', NULL, 'C. Smara, 5, Gijon-Este, 33204 Gijón, Asturias, Spain', 'Gijón', NULL, '2026-04-14', '18:00', NULL, '{\"1\":1}', 0, '2026-04-14 07:58:03', '79.116.225.55'),
(96, 'Ana Rita', 'Ferreira Ramos', 'ritaferreirar@gmail.com', '615976219', '', '', 'C. la Serna, Distrito Centro, 29002 Málaga, España', 'Málaga', NULL, 'C. de la Fuente, 37210 Vitigudino, Salamanca, España', 'Vitigudino', NULL, '2026-04-25', '10:00', NULL, '{\"116\":1,\"81\":1,\"167\":1,\"179\":1,\"51\":1,\"106\":2,\"173\":1,\"62\":15,\"66\":1,\"85\":1,\"86\":2,\"143\":1,\"182\":2,\"203\":1}', 0, '2026-04-14 18:19:30', '212.225.225.11'),
(97, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Marqués de Larios, Distrito Centro, Málaga, España', 'Málaga', NULL, 'Calle del Laurel, 26001 Logroño, La Rioja, España', 'Logroño', NULL, '2026-04-17', '10:00', NULL, '{\"116\":4,\"96\":3,\"1\":3}', 0, '2026-04-16 05:41:00', '212.12.120.243'),
(98, 'kenjiro', 'ito', 'kenjiro.one@gmail.com', '6394290000', '', '', 'Carrer de Lleó XIII, 08222 Terrassa, Barcelona, España', 'Terrassa', NULL, 'C. Galveston, 29601 Marbella, Málaga, España', 'Marbella', NULL, '2026-07-01', '10:00', NULL, '{\"205\":1,\"96\":1,\"23\":1,\"70\":1,\"62\":10,\"176\":1}', 0, '2026-04-16 10:47:00', '79.117.174.58'),
(99, 'Antonio', 'Garcia Garcia', 'alhazan54@hotmail.com', '607462925', '', '', 'C. Comercio, 29730 Rincón de la Victoria, Málaga, España', 'Rincón de la Victoria', NULL, 'Ctra. Argés, 45111 Cobisa, Toledo, España', 'Cobisa', NULL, '2026-04-16', '10:00', NULL, '{\"62\":3,\"63\":3,\"64\":3,\"88\":1}', 0, '2026-04-16 12:01:59', '94.248.77.154'),
(100, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Av. Joan Miró, 7, 29620 Torremolinos, Málaga, España', 'Torremolinos', NULL, 'Pje. Río Mundo, 29620 Torremolinos, Málaga, España', 'Torremolinos', NULL, '2026-04-23', '14:00', NULL, '{\"36\":1,\"62\":10,\"63\":10}', 0, '2026-04-17 12:42:24', '90.161.210.55'),
(101, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Calle del Laurel, 26001 Logroño, La Rioja, España', 'Logroño', NULL, 'C. Sierpes, Casco Antiguo, 41004 Sevilla, España', 'Sevilla', NULL, '2026-04-22', '08:00', NULL, '{\"98\":3,\"97\":2,\"101\":2}', 0, '2026-04-17 13:10:22', '90.161.210.55'),
(102, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'Calle del Laurel, 26001 Logroño, La Rioja, España', 'Logroño', NULL, 'C. Feria, Casco Antiguo, Sevilla, España', 'Sevilla', NULL, '2026-04-18', '08:00', NULL, '{\"98\":2,\"97\":2,\"101\":2}', 0, '2026-04-17 13:11:51', '90.161.210.55'),
(103, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Arenal, 15, 11100 San Fernando, Cádiz, España', 'San Fernando', NULL, 'Av. la Vega, 11670 El Bosque, Cádiz, España', 'El Bosque', NULL, '2026-04-21', '12:00', NULL, '{\"97\":3,\"107\":3,\"6\":1,\"96\":1,\"128\":1,\"146\":2,\"62\":36,\"63\":30,\"85\":3,\"86\":2,\"201\":2,\"202\":1,\"213\":1}', 0, '2026-04-19 11:44:12', '212.12.120.243'),
(104, 'Nadia', 'Saura Barrera', 'saura18910511@gmail.com', '658834749', '', '', 'C. Arenal, 15, 11100 San Fernando, Cádiz, España', 'San Fernando', NULL, 'Av. la Vega, 11670 El Bosque, Cádiz, España', 'El Bosque', NULL, '2026-04-21', '12:00', NULL, '{\"97\":3,\"107\":3,\"6\":1,\"96\":1,\"128\":1,\"146\":2,\"62\":36,\"63\":30,\"85\":3,\"86\":2,\"201\":2,\"202\":1,\"213\":1}', 0, '2026-04-19 11:44:12', '212.12.120.243'),
(105, 'Carolina', 'Tardaguila', 'amycvargas@gmail.com', '662467230', '662467230', '', 'C. Armelina, Distrito Centro, 29013 Málaga, Spain', 'Málaga', NULL, 'C. José Simón Cabarga, 39005 Santander, Cantabria, Spain', 'Santander', NULL, '2026-04-19', '08:00', NULL, '{\"100\":1,\"107\":1,\"116\":1}', 0, '2026-04-20 00:53:30', '209.215.92.77'),
(106, 'Bryce', 'Adams', 'adams.bryce.j@gmail.com', '+34 711 066 040', '', 'Hello, I’d like to request a quote for a small local move in Fuengirola.\r\n \r\nMove date: 07 May 2026 (flexible within a few days) \r\nFrom: Fuengirola \r\nCalle Río Viñuela #1\r\n(Edificio Villa Carmen)\r\nPortal 3, Apt 4a\r\n29651, Mijas\r\nTo:  Torreblanca\r\nCalle Pensamiento 56\r\nEdif. Altos de Torreblanca\r\nNivel 5, Apt 3A\r\n29640, Fuengirola\r\nSpain\r\n \r\nItems: ~40 boxes, 2 bicycles, several suitcases, and some kitchenware (no large furniture) \r\nAccess: Please let me know if you need details about the elevator/stairs.\r\n \r\nCould you provide availability and an estimated price? \r\nThank you.\r\n---\r\nHola, me gustaría solicitar un presupuesto para una mudanza pequeña dentro de Fuengirola.\r\n \r\nFecha de mudanza: 07 de mayo 2026 (flexible unos días) \r\nDesde: Fuengirola \r\nCalle Río Viñuela #1\r\n(Edificio Villa Carmen)\r\nPortal 3, Apt 4a\r\n29651, Mijas\r\nHasta: Torreblanca \r\nCalle Pensamiento 56\r\nEdif. Altos de Torreblanca\r\nNivel 5, Apt 3A\r\n29640, Fuengirola\r\nSpain\r\nContenido: Unas 40 cajas, 2 bicicletas, varias maletas y algo de menaje de cocina (sin muebles grandes) \r\nAcceso: Dígame si necesita detalles sobre ascensor/escaleras.', 'C. Río Viñuela, 1, 29651 Las Lagunas de Mijas, Málaga, Spain', 'Las Lagunas de Mijas', NULL, 'C. Pensamiento, 56, 29640 Fuengirola, Málaga, Spain', 'Fuengirola', NULL, '2026-05-07', '08:00', NULL, '{\"96\":1,\"51\":1,\"9\":1,\"106\":2,\"173\":1,\"62\":10,\"63\":30,\"64\":3,\"66\":2,\"85\":3,\"86\":3,\"141\":2,\"143\":1,\"182\":1}', 0, '2026-04-20 04:59:06', '46.6.117.104'),
(107, 'Test', 'Test', 'rafa@gmail.com', '600000000', '600000000', '', 'Carrer de Balmes, 221, Sarrià-Sant Gervasi, 08006 Barcelona, España', 'Barcelona', NULL, 'C. de Montesa, 22, Salamanca, 28006 Madrid, España', 'Madrid', NULL, '2026-04-21', '08:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-04-20 05:04:31', '89.37.95.60'),
(108, 'Test', 'Test', 'test@gmail.com', '600000000', '600000000', '', 'Carrer de Balmes, 221, Sarrià-Sant Gervasi, 08006 Barcelona, España', 'Barcelona', NULL, 'C. de Montesa, 22, Salamanca, 28006 Madrid, España', 'Madrid', NULL, '2026-04-23', '08:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-04-20 06:35:30', '89.37.95.10'),
(109, 'Test', 'Test', 'test@gmail.com', '600000000', '600000000', '', 'Pg. de St. Joan, 221, Gràcia, 08037 Barcelona, España', 'Barcelona', NULL, 'Carrer del Consell de Cent, 221, Eixample, 08011 Barcelona, España', 'Barcelona', NULL, '2026-04-23', '12:00', NULL, '{\"205\":1}', 0, '2026-04-20 07:04:27', '89.37.95.10'),
(110, 'Test', 'Test', 'test@gmail.com', '600000000', '600000000', '', 'C. de Serrano, 43, Salamanca, 28001 Madrid, España', 'Madrid', NULL, 'Av. de Aragón, 332, San Blas-Canillejas, 28022 Madrid, España', 'Madrid', NULL, '2026-04-23', '12:00', NULL, '{\"98\":2}', 0, '2026-04-20 07:07:04', '89.37.95.10'),
(111, 'María', 'Claros', 'amerinoclaros@gmail.com', '610614307', '', '', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, 'C. Rapa, 19, 04638 Mojácar, Almería, España', 'Mojácar', NULL, '2026-05-15', '14:00', NULL, '{\"97\":1,\"96\":1,\"150\":1,\"152\":1,\"36\":2,\"210\":1,\"8\":1}', 0, '2026-04-20 11:09:05', '85.251.223.27'),
(112, 'María', 'Claros', 'amerinoclaros@gmail.com', '610614307', '', '', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, 'C. Rapa, 19, 04638 Mojácar, Almería, España', 'Mojácar', NULL, '2026-05-15', '14:00', NULL, '{\"97\":1,\"96\":1,\"150\":1,\"152\":1,\"36\":2,\"210\":1,\"8\":1}', 0, '2026-04-20 11:09:08', '85.251.223.27'),
(113, 'Pawel', 'Ciok', 'ceikss@gmail.com', '691979480', '', 'La casa destino es un duplex', 'Cam. Viejo de Málaga, Málaga, Spain', '', NULL, 'C. Espíritu Santo, 29100 Coín, Málaga, Spain', 'Coín', NULL, '2026-05-09', '10:00', NULL, '{\"98\":2,\"101\":1,\"149\":1,\"161\":1,\"36\":2,\"105\":1,\"104\":1,\"102\":1,\"103\":1,\"63\":40}', 0, '2026-04-20 13:01:55', '79.117.156.156'),
(114, 'Test', 'Test', 'test@gmail.com', '600000000', '', '', 'Av. Condes de San Isidro, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, 'C. Rapa, 19, 04638 Mojácar, Almería, España', 'Mojácar', NULL, '2026-04-29', '08:00', NULL, '{\"205\":3,\"98\":3}', 0, '2026-04-21 04:28:33', '149.88.111.133'),
(115, 'Test', 'Test', 'test@gmail.com', '600000000', '', '', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, 'C. Rapa, 19, 04638 Mojácar, Almería, España', 'Mojácar', NULL, '2026-04-27', '12:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-04-21 04:33:02', '149.88.111.133'),
(116, 'Test', 'Test', 'test@gmail.com', '600000000', '', '', 'Carrer de Cartagena, 331, Horta-Guinardó, 08025 Barcelona, España', 'Barcelona', NULL, 'Av. Diagonal, 331, Eixample, 08009 Barcelona, España', 'Barcelona', NULL, '2026-04-30', '08:00', NULL, '{\"205\":2}', 0, '2026-04-21 04:34:07', '149.88.111.133'),
(117, 'Test', 'Test', 'test@gmail.com', '600000000', '', '', 'Av. Condes de San Isidro, 37, 29640 Fuengirola, Málaga, España', 'Fuengirola', NULL, 'C. Rapa, 19, 04638 Mojácar, Almería, España', 'Mojácar', NULL, '2026-04-25', '18:00', NULL, '{\"205\":1,\"98\":1}', 0, '2026-04-21 04:49:20', '149.88.111.133'),
(118, 'Gonzalo', 'Goyoaga Puzo', 'gongoyoaga@gmail.com', '691602859', '691602859', 'Peso: 66 kg.\r\nAltura: 62 cm.\r\nAnchura: 190cm\r\nProfundidad: 90 cm.', 'Av. Carlota Alessandri, 91, 29620 Torremolinos, Málaga, España', 'Torremolinos', NULL, 'C. Ballobar, 7, 22004 Huesca, España', 'Huesca', NULL, '2026-04-26', '08:00', NULL, '{\"149\":1}', 0, '2026-04-21 12:16:50', '85.55.73.94'),
(119, 'Macarena', 'Pardo García', 'medinaypardo@gmail.com', '690312074', '', '', 'C. Villanueva de Tapia, Carretera de Cádiz, 29004 Málaga, España', 'Málaga', NULL, 'Av. Infanta Elena, Torre del Mar, Málaga, España', 'Torre del Mar', NULL, '2026-06-26', '10:00', NULL, '{\"205\":1,\"98\":1,\"117\":1,\"1\":1,\"148\":1,\"152\":1,\"162\":1,\"130\":1,\"21\":1,\"24\":1,\"207\":1,\"36\":1,\"105\":1,\"103\":1,\"128\":2,\"157\":2,\"9\":2,\"8\":1,\"62\":6,\"197\":2}', 0, '2026-04-22 07:01:46', '31.221.248.97'),
(120, 'ALBA', 'DEL PINO RUZ', 'albadelpi@gmail.com', '610917370', '', '', 'C. Federico García Lorca, 14900 Lucena, Córdoba, España', 'Lucena', NULL, 'de Lucena a Iznajar Por, Ctra. de Rute, 44, 14900 Lucena, Córdoba, España', 'Lucena', NULL, '2026-05-30', '08:00', NULL, '{\"98\":2,\"1\":1,\"2\":1,\"162\":1,\"19\":1,\"36\":1,\"70\":1,\"128\":2,\"210\":1,\"144\":1,\"8\":1,\"185\":1}', 0, '2026-04-23 02:14:01', '47.61.61.77'),
(121, 'Catalina', 'Gómez Ordoñez', 'Catalina.gomez@juntadeandalucia.es', '670942576', '658084176', 'Depositarlos en sótano de la casa', 'Av. Arroyo de la Miel, Mazagón, Huelva, España', 'Mazagón', NULL, 'Pl. Andalucia, 14, 29461 Faraján, Málaga, España', 'Faraján', NULL, '2026-05-04', '10:00', NULL, '{\"205\":1,\"97\":1,\"107\":2,\"117\":1,\"155\":1,\"162\":1,\"36\":1}', 0, '2026-04-23 15:39:46', '79.147.97.97'),
(122, 'Claudia', 'Miranda', 'clau.m.r261991@gmail.com', '943049161', '', '', 'Calle 6, 11202, 11202 Algeciras, Cádiz, España', 'Algeciras', NULL, 'Carrer Sant Andreu de la Barca, 08760 Martorell, Barcelona, España', 'Martorell', NULL, '2026-05-02', '08:00', NULL, '{\"63\":2,\"66\":3,\"86\":3}', 0, '2026-04-23 15:41:02', '80.30.155.155'),
(123, 'Catalina', 'Gómez Ordoñez', 'Catalina.gomez@juntadeandalucia.es', '670942576', '658084176', 'Colocacion muebles en sótano casa', 'Cam. Arroyo de la Miel, 11138 Chiclana de la Frontera, Cádiz, España', 'Chiclana de la Frontera', NULL, 'Pl. Andalucia, 14, 29461 Faraján, Málaga, España', 'Faraján', NULL, '2026-05-04', '10:00', NULL, '{\"205\":1,\"107\":1,\"117\":1,\"1\":1,\"152\":1,\"162\":1,\"215\":1}', 0, '2026-04-23 23:21:50', '79.147.97.97'),
(124, 'Catalina', 'Gómez Ordoñez', 'Catalina.gomez@juntadeandalucia.es', '670942576', '658084176', 'Colocacion muebles en sótano casa', 'Av. Arroyo de la Miel, Mazagón, Huelva, España', 'Mazagón', NULL, 'Cam. de Faraján a Estepona, Málaga, España', '', NULL, '2026-05-04', '08:00', NULL, '{\"205\":1,\"97\":1,\"107\":2,\"117\":1,\"1\":1,\"152\":1,\"162\":1}', 0, '2026-04-23 23:32:28', '79.147.97.97'),
(125, 'Ian', 'Gath', 'ikgath@gmail.com', '663833528', '', 'Mudanza pequeña de artículos ya empaquetados y guardados en trastero, total unos 4m3. Acceso con furgoneta con altura maxima de 2,20m.', 'Carrer Nou, 17600 Figueres, Girona, Spain', 'Figueres', NULL, 'Av. Costa Galera, 29693 Buenas Noches, Málaga, Spain', 'Buenas Noches', NULL, '2026-05-14', '10:00', NULL, '{\"205\":1,\"98\":2,\"101\":1,\"100\":1,\"107\":1,\"6\":1}', 0, '2026-04-25 09:31:32', '95.61.84.58'),
(126, 'Azahara', 'Cano Jurado', 'azapedroches@hotmail.com', '600815989', '', 'El piso de entrega es un primero sin ascensor', 'Calle Pelayo, Distrito Centro, Málaga, España', 'Málaga', NULL, 'C. Carretería, Distrito Centro, 29008 Málaga, España', 'Málaga', NULL, '2026-05-01', '12:00', NULL, '{\"85\":1,\"86\":2,\"87\":3}', 0, '2026-04-25 15:00:18', '79.117.95.5'),
(127, 'Ana', 'Martín Ríos', 'amriosana@gmail.com', '658252131', '', '', 'C. Alcalá, 580, San Blas-Canillejas, 28022 Madrid, España', 'Madrid', NULL, 'Calle Azor del Coto, 29651, Málaga, España', '', NULL, '2026-05-29', '10:00', NULL, '{\"205\":1,\"97\":1,\"101\":1,\"100\":1,\"96\":1,\"1\":1,\"150\":1,\"209\":2,\"26\":1,\"36\":1,\"128\":2,\"216\":2,\"51\":1,\"9\":2,\"8\":2,\"106\":3,\"7\":2,\"174\":1}', 0, '2026-04-26 05:37:35', '45.152.13.50'),
(128, 'Nicolas', 'Antoniw', 'nicolasantoniw@gmail.com', '663448496', '', '', 'Av. Terramar Alto, Benalmádena, Málaga, Spain', 'Benalmádena', NULL, 'C. Río Danubio, 558, 03184 Torrevieja, Alicante, Spain', 'Torrevieja', NULL, '2026-05-29', '12:00', NULL, '{\"98\":2,\"96\":1,\"148\":1,\"209\":1,\"81\":1,\"38\":1}', 0, '2026-04-26 06:55:42', '89.141.242.78'),
(129, 'Mayssa', 'Achaouach', 'mayssa.ach@hotmail.com', '0470654818', '', '', 'C. Roquetas de Mar, 28939 Arroyomolinos, Madrid, Espagne', 'Arroyomolinos', NULL, 'Travessia del Pedró, 17251 Calonge, Girona, Espagne', 'Calonge', NULL, '2026-05-02', '12:00', NULL, '{\"98\":1,\"2\":2,\"148\":1}', 0, '2026-04-29 07:21:21', '91.180.185.81'),
(130, 'Cecilia', 'Fernández de los Ríos García', 'fernandez.delosrios@gmail.com', '627266812', '', '', 'Av. Cristo de la Resurrección, 41309 La Rinconada, Sevilla, España', 'La Rinconada', NULL, 'C. Decano Jacinto de Mesa, 29620 Torremolinos, Málaga, España', 'Torremolinos', NULL, '2026-04-30', '18:00', NULL, '{\"149\":1}', 0, '2026-04-30 07:47:46', '37.29.249.144'),
(131, 'Valentina', 'Cortes', 'dvrc9725@gmail.com', '629550949', '', '', 'C. Rodríguez de Berlanga, 1, Distrito Centro, 29013 Málaga, España', 'Málaga', NULL, 'C. Esperanto, 10, Distrito Centro, 29007 Málaga, España', 'Málaga', NULL, '2026-05-28', '14:00', NULL, '{\"9\":1,\"62\":11}', 0, '2026-04-30 12:53:52', '79.145.54.70');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `provincias`
--

CREATE TABLE `provincias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `codigo` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `provincias`
--

INSERT INTO `provincias` (`id`, `nombre`, `codigo`) VALUES
(1, 'Madrid', '28'),
(2, 'Barcelona', '08'),
(3, 'Valencia', '46'),
(4, 'Sevilla', '41'),
(5, 'Málaga', '29'),
(6, 'Alicante', '03'),
(7, 'Zaragoza', '50'),
(8, 'Murcia', '30'),
(9, 'Bilbao', '48'),
(10, 'Las Palmas', '35'),
(11, 'Valladolid', '47'),
(12, 'Córdoba', '14'),
(13, 'Granada', '18'),
(14, 'Vigo', '36'),
(15, 'Gijón', '33'),
(16, 'A Coruña', '15'),
(17, 'Vitoria', '01'),
(18, 'Santa Cruz de Tenerife', '38'),
(19, 'Pamplona', '31'),
(20, 'Santander', '39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `redsys_notificaciones`
--

CREATE TABLE `redsys_notificaciones` (
  `id` int(11) NOT NULL,
  `referencia_cotizacion` varchar(20) NOT NULL COMMENT 'Referencia de la cotización',
  `codigo_respuesta` varchar(10) DEFAULT NULL COMMENT 'Código de respuesta de REDSYS',
  `codigo_autorizacion` varchar(20) DEFAULT NULL COMMENT 'Código de autorización',
  `importe` decimal(10,2) DEFAULT NULL COMMENT 'Importe de la transacción en euros',
  `tarjeta_digitos` varchar(4) DEFAULT NULL COMMENT 'Últimos 4 dígitos de la tarjeta',
  `datos_json` text DEFAULT NULL COMMENT 'JSON completo con todos los datos de REDSYS',
  `fecha_notificacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha de recepción de la notificación',
  `ip_origen` varchar(45) DEFAULT NULL COMMENT 'IP desde donde se recibió la notificación'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro de todas las notificaciones recibidas del servidor REDSYS';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_adicionales`
--

CREATE TABLE `servicios_adicionales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `orden` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `servicios_adicionales`
--

INSERT INTO `servicios_adicionales` (`id`, `nombre`, `descripcion`, `precio`, `activo`, `orden`) VALUES
(1, 'Embalaje profesional', 'Empaquetamos todos tus objetos de forma segura', 150.00, 1, 1),
(2, 'Desmontaje de muebles', 'Desmontamos y montamos tus muebles', 100.00, 1, 2),
(3, 'Elevador/Grúa', 'Para edificios sin ascensor o acceso difícil', 200.00, 1, 3),
(4, 'Guardamuebles 1 mes', 'Almacenamiento seguro durante 30 días', 180.00, 1, 4),
(5, 'Seguro premium', 'Cobertura completa para tus pertenencias', 120.00, 1, 5),
(6, 'Limpieza final', 'Limpieza profunda de la vivienda anterior', 90.00, 1, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_propiedad`
--

CREATE TABLE `tipos_propiedad` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `orden` int(11) DEFAULT 0,
  `numero_piso` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_propiedad`
--

INSERT INTO `tipos_propiedad` (`id`, `nombre`, `descripcion`, `activo`, `orden`, `numero_piso`) VALUES
(1, 'Piso 6ta planta', 'Casa o piso de 1 dormitorio', 1, 11, 0),
(2, 'Casa planta baja', '', 1, 1, 0),
(3, 'Casa 1 planta', 'Casa o piso de 3 dormitorios', 1, 2, 0),
(4, 'Casa 2 plantas', '', 1, 3, 0),
(5, 'Casa 3 plantas', 'Casa o piso de 5 o más dormitorios', 1, 4, 0),
(6, 'Casa 4 plantas', 'Estudio o apartamento pequeño', 1, 5, 0),
(7, 'Piso 1ª planta', 'Oficina pequeña (hasta 50m²)', 1, 7, 0),
(8, 'piso 2ª planta', 'Oficina mediana (50-100m²)', 1, 8, 0),
(9, 'Piso 3ª planta', 'Oficina grande (más de 100m²)', 1, 9, 0),
(10, 'Trastero', 'Almacén o bodega', 1, 6, 0),
(12, 'Piso 4ª planta', '', 1, 10, 0),
(13, 'Piso 5ª planta', '', 1, 11, 0),
(14, 'Piso 7ª planta', '', 1, 12, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','operador','cliente') DEFAULT 'cliente',
  `estado` enum('activo','inactivo','suspendido') DEFAULT 'activo',
  `foto_perfil` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `ultima_conexion` datetime DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `email`, `usuario`, `password`, `rol`, `estado`, `foto_perfil`, `telefono`, `ultima_conexion`, `fecha_registro`, `updated_at`) VALUES
(1, 'Administrador', 'Sistema', 'admin@mudanzas.com', 'admin', '$2y$10$NPrZSQyizuFGdeJbUtXiGOBiOck7lROcgohT1UQI4P/ySCxUUBIaG', 'admin', 'activo', NULL, '642073788', '2026-04-27 04:51:38', '2025-10-19 14:28:59', '2026-04-27 09:51:38'),
(2, 'Rafa', 'Guerrero', 'rafa.guerrero@datadicoco.com', 'rafa', '$2y$10$7UYqedsRQRNv5sl5yKoXdeML5enIf1CQhvGWts0jQwiZ0dbthmj/.', 'admin', 'activo', NULL, '627018478', '2026-04-30 02:42:35', '2025-10-19 14:28:59', '2026-04-30 07:42:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id` int(11) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `matricula` varchar(20) NOT NULL,
  `tipo` enum('furgoneta','camion','camion_grande') DEFAULT 'furgoneta',
  `capacidad_m3` decimal(10,2) DEFAULT NULL,
  `capacidad_kg` decimal(10,2) DEFAULT NULL,
  `ano_fabricacion` int(11) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `estado` enum('disponible','en_uso','mantenimiento','inactivo') DEFAULT 'disponible',
  `kilometraje` int(11) DEFAULT 0,
  `fecha_ultima_revision` date DEFAULT NULL,
  `proxima_revision` date DEFAULT NULL,
  `seguro_vencimiento` date DEFAULT NULL,
  `itv_vencimiento` date DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id`, `marca`, `modelo`, `matricula`, `tipo`, `capacidad_m3`, `capacidad_kg`, `ano_fabricacion`, `color`, `estado`, `kilometraje`, `fecha_ultima_revision`, `proxima_revision`, `seguro_vencimiento`, `itv_vencimiento`, `notas`, `created_at`, `updated_at`) VALUES
(1, 'Volkswagen', 'Crafter', '0608NDB', 'furgoneta', 17.00, 35000.00, 2025, 'Blanco', 'disponible', 45000, '2025-09-15', '2026-03-15', '2026-06-30', '2026-10-15', 'Vehículo en excelente estado, ideal para mudanzas medianas', '2025-10-19 17:33:19', '2025-11-06 11:49:02'),
(2, 'Iveco', 'Daily', '2993NDK', 'camion', 18.00, 3500.00, 2017, 'Blanco', 'disponible', 78000, '2025-08-20', '2026-02-20', '2026-05-15', '2026-08-30', 'Camión para mudanzas grandes, equipado con rampa hidráulica', '2025-10-19 17:33:19', '2025-11-06 11:49:37'),
(3, 'Iveco', 'Daily', '3913HKW', 'furgoneta', 15.00, 1500.00, 2012, 'Blanco', 'disponible', 32000, '2025-10-01', '2026-04-01', '2026-12-20', '2027-01-15', 'En revisión por cambio de embrague', '2025-10-19 17:33:19', '2025-11-06 11:50:39');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias_items`
--
ALTER TABLE `categorias_items`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_email_unique` (`email`(191)),
  ADD KEY `idx_email` (`email`(191)),
  ADD KEY `idx_telefono` (`telefono`);

--
-- Indices de la tabla `codigos_postales`
--
ALTER TABLE `codigos_postales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cp` (`codigo_postal`),
  ADD KEY `idx_provincia` (`provincia_id`);

--
-- Indices de la tabla `cotizaciones`
--
ALTER TABLE `cotizaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `referencia` (`referencia`),
  ADD KEY `recogida_tipo_propiedad_id` (`recogida_tipo_propiedad_id`),
  ADD KEY `entrega_tipo_propiedad_id` (`entrega_tipo_propiedad_id`),
  ADD KEY `idx_referencia` (`referencia`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha` (`fecha_mudanza`),
  ADD KEY `idx_cliente` (`cliente_id`),
  ADD KEY `idx_fecha_pago` (`fecha_pago`),
  ADD KEY `idx_codigo_autorizacion` (`codigo_autorizacion_pago`),
  ADD KEY `idx_metodo_pago` (`metodo_pago`),
  ADD KEY `idx_estado_pago` (`estado_pago`),
  ADD KEY `idx_fecha_hora_mudanza` (`fecha_mudanza`,`hora_mudanza`),
  ADD KEY `idx_tipo_pago` (`tipo_pago`),
  ADD KEY `idx_reserva_pagada` (`reserva_pagada`),
  ADD KEY `idx_saldo_pagado` (`saldo_pagado`);

--
-- Indices de la tabla `cotizacion_items`
--
ALTER TABLE `cotizacion_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cotizacion_id` (`cotizacion_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `cotizacion_servicios`
--
ALTER TABLE `cotizacion_servicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cotizacion_id` (`cotizacion_id`),
  ADD KEY `servicio_id` (`servicio_id`);

--
-- Indices de la tabla `dias_bloqueados`
--
ALTER TABLE `dias_bloqueados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_franja` (`fecha`,`franja_horaria`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `items_mudanza`
--
ALTER TABLE `items_mudanza`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `leads_contacto`
--
ALTER TABLE `leads_contacto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_fecha_registro` (`fecha_registro`),
  ADD KEY `idx_completado` (`completado`);

--
-- Indices de la tabla `provincias`
--
ALTER TABLE `provincias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `redsys_notificaciones`
--
ALTER TABLE `redsys_notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_referencia` (`referencia_cotizacion`),
  ADD KEY `idx_fecha` (`fecha_notificacion`),
  ADD KEY `idx_codigo_respuesta` (`codigo_respuesta`);

--
-- Indices de la tabla `servicios_adicionales`
--
ALTER TABLE `servicios_adicionales`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_propiedad`
--
ALTER TABLE `tipos_propiedad`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_usuario` (`usuario`),
  ADD KEY `idx_rol` (`rol`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricula` (`matricula`),
  ADD KEY `idx_matricula` (`matricula`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_tipo` (`tipo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias_items`
--
ALTER TABLE `categorias_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `codigos_postales`
--
ALTER TABLE `codigos_postales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT de la tabla `cotizaciones`
--
ALTER TABLE `cotizaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=499;

--
-- AUTO_INCREMENT de la tabla `cotizacion_items`
--
ALTER TABLE `cotizacion_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=544;

--
-- AUTO_INCREMENT de la tabla `cotizacion_servicios`
--
ALTER TABLE `cotizacion_servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dias_bloqueados`
--
ALTER TABLE `dias_bloqueados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `items_mudanza`
--
ALTER TABLE `items_mudanza`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT de la tabla `leads_contacto`
--
ALTER TABLE `leads_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT de la tabla `provincias`
--
ALTER TABLE `provincias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `redsys_notificaciones`
--
ALTER TABLE `redsys_notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios_adicionales`
--
ALTER TABLE `servicios_adicionales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tipos_propiedad`
--
ALTER TABLE `tipos_propiedad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `codigos_postales`
--
ALTER TABLE `codigos_postales`
  ADD CONSTRAINT `codigos_postales_ibfk_1` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`);

--
-- Filtros para la tabla `cotizaciones`
--
ALTER TABLE `cotizaciones`
  ADD CONSTRAINT `cotizaciones_ibfk_1` FOREIGN KEY (`recogida_tipo_propiedad_id`) REFERENCES `tipos_propiedad` (`id`),
  ADD CONSTRAINT `cotizaciones_ibfk_2` FOREIGN KEY (`entrega_tipo_propiedad_id`) REFERENCES `tipos_propiedad` (`id`),
  ADD CONSTRAINT `fk_cotizacion_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `cotizacion_items`
--
ALTER TABLE `cotizacion_items`
  ADD CONSTRAINT `cotizacion_items_ibfk_1` FOREIGN KEY (`cotizacion_id`) REFERENCES `cotizaciones` (`id`),
  ADD CONSTRAINT `cotizacion_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items_mudanza` (`id`);

--
-- Filtros para la tabla `items_mudanza`
--
ALTER TABLE `items_mudanza`
  ADD CONSTRAINT `items_mudanza_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
