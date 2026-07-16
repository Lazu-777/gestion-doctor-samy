-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-07-2026 a las 14:30:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hospital_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_doctor` int(11) NOT NULL,
  `id_habitacion` int(11) NOT NULL,
  `fecha_cita` datetime NOT NULL,
  `motivo` text NOT NULL,
  `estado` enum('Programada','Completada','Cancelada') DEFAULT 'Programada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_paciente`, `id_doctor`, `id_habitacion`, `fecha_cita`, `motivo`, `estado`) VALUES
(29, 3, 2, 101, '2026-12-25 12:57:00', 'Caida', 'Programada'),
(30, 3, 14, 101, '2026-12-12 14:25:00', 'lesion de brazo', 'Programada'),
(31, 253, 2, 101, '2026-08-25 15:58:00', 'lesion craneal', 'Programada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctores`
--

CREATE TABLE `doctores` (
  `id_doctor` int(11) NOT NULL,
  `d_nombre` varchar(50) NOT NULL,
  `d_apellido` varchar(50) NOT NULL,
  `d_especialidad` varchar(50) NOT NULL,
  `d_telefono` varchar(20) NOT NULL,
  `d_email` varchar(100) NOT NULL,
  `d_estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `doctores`
--

INSERT INTO `doctores` (`id_doctor`, `d_nombre`, `d_apellido`, `d_especialidad`, `d_telefono`, `d_email`, `d_estado`) VALUES
(2, 'Sofía', 'Mendoza', 'Cardiología', '', '', ''),
(3, 'Doctor 1', 'Especialista', 'Medicina General', '', '', ''),
(4, 'Doctor 2', 'Especialista', 'Medicina General', '', '', ''),
(5, 'Doctor 3', 'Especialista', 'Medicina General', '', '', ''),
(6, 'Doctor 4', 'Especialista', 'Medicina General', '', '', ''),
(7, 'Doctor 5', 'Especialista', 'Medicina General', '', '', ''),
(8, 'Doctor 6', 'Especialista', 'Medicina General', '', '', ''),
(9, 'Doctor 7', 'Especialista', 'Medicina General', '', '', ''),
(10, 'Doctor 8', 'Especialista', 'Medicina General', '', '', ''),
(11, 'Doctor 9', 'Especialista', 'Medicina General', '', '', ''),
(12, 'Doctor 10', 'Especialista', 'Medicina General', '', '', ''),
(13, 'Jose Alfredo', 'Guzman', 'Cardiología', '7773368830', 'josegusman649@gmail.com', 'Activo'),
(14, 'José', 'Mejía', 'Cardiología', '7773368839', 'full@gmail.com', 'Activo'),
(15, 'juanito', 'gomez', 'Ginecología', '9374849034', 'josegusman69@gmail.com', 'Vacaciones');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id_habitacion` int(11) NOT NULL,
  `tipo` enum('Individual','Compartida','Urgencias') NOT NULL,
  `estado` enum('Disponible','Ocupada') DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `habitaciones`
--

INSERT INTO `habitaciones` (`id_habitacion`, `tipo`, `estado`) VALUES
(101, 'Individual', 'Disponible'),
(102, 'Compartida', 'Disponible'),
(201, 'Urgencias', 'Disponible'),
(301, 'Individual', 'Disponible'),
(302, 'Individual', 'Disponible'),
(303, 'Individual', 'Disponible'),
(304, 'Individual', 'Disponible'),
(305, 'Individual', 'Disponible'),
(306, 'Individual', 'Disponible'),
(307, 'Individual', 'Disponible'),
(308, 'Individual', 'Disponible'),
(309, 'Individual', 'Disponible'),
(310, 'Individual', 'Disponible'),
(311, 'Individual', 'Disponible'),
(312, 'Individual', 'Disponible'),
(313, 'Individual', 'Disponible'),
(314, 'Individual', 'Disponible'),
(315, 'Individual', 'Disponible'),
(316, 'Individual', 'Disponible'),
(317, 'Individual', 'Disponible'),
(318, 'Individual', 'Disponible'),
(319, 'Individual', 'Disponible'),
(320, 'Individual', 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id_paciente` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido_paterno` varchar(50) NOT NULL,
  `apellido_materno` varchar(50) DEFAULT NULL,
  `fecha_nacimiento` date NOT NULL,
  `genero` enum('Masculino','Femenino','Otro') NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id_paciente`, `nombre`, `apellido_paterno`, `apellido_materno`, `fecha_nacimiento`, `genero`, `telefono`, `email`) VALUES
(3, 'Paciente 2', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente2@samy.com'),
(4, 'Paciente 3', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente3@samy.com'),
(5, 'Paciente 4', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente4@samy.com'),
(6, 'Paciente 5', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente5@samy.com'),
(7, 'Paciente 6', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente6@samy.com'),
(8, 'Paciente 7', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente7@samy.com'),
(9, 'Paciente 8', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente8@samy.com'),
(10, 'Paciente 9', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente9@samy.com'),
(11, 'Paciente 10', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente10@samy.com'),
(12, 'Paciente 11', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente11@samy.com'),
(13, 'Paciente 12', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente12@samy.com'),
(14, 'Paciente 13', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente13@samy.com'),
(15, 'Paciente 14', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente14@samy.com'),
(16, 'Paciente 15', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente15@samy.com'),
(17, 'Paciente 16', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente16@samy.com'),
(18, 'Paciente 17', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente17@samy.com'),
(19, 'Paciente 18', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente18@samy.com'),
(20, 'Paciente 19', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente19@samy.com'),
(21, 'Paciente 20', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente20@samy.com'),
(22, 'Paciente 21', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente21@samy.com'),
(23, 'Paciente 22', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente22@samy.com'),
(24, 'Paciente 23', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente23@samy.com'),
(25, 'Paciente 24', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente24@samy.com'),
(26, 'Paciente 25', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente25@samy.com'),
(27, 'Paciente 26', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente26@samy.com'),
(28, 'Paciente 27', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente27@samy.com'),
(29, 'Paciente 28', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente28@samy.com'),
(30, 'Paciente 29', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente29@samy.com'),
(31, 'Paciente 30', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente30@samy.com'),
(32, 'Paciente 31', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente31@samy.com'),
(33, 'Paciente 32', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente32@samy.com'),
(34, 'Paciente 33', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente33@samy.com'),
(35, 'Paciente 34', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente34@samy.com'),
(36, 'Paciente 35', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente35@samy.com'),
(37, 'Paciente 36', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente36@samy.com'),
(38, 'Paciente 37', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente37@samy.com'),
(39, 'Paciente 38', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente38@samy.com'),
(40, 'Paciente 39', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente39@samy.com'),
(41, 'Paciente 40', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente40@samy.com'),
(42, 'Paciente 41', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente41@samy.com'),
(43, 'Paciente 42', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente42@samy.com'),
(44, 'Paciente 43', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente43@samy.com'),
(45, 'Paciente 44', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente44@samy.com'),
(46, 'Paciente 45', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente45@samy.com'),
(47, 'Paciente 46', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente46@samy.com'),
(48, 'Paciente 47', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente47@samy.com'),
(49, 'Paciente 48', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente48@samy.com'),
(50, 'Paciente 49', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente49@samy.com'),
(51, 'Paciente 50', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente50@samy.com'),
(52, 'Paciente 51', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente51@samy.com'),
(53, 'Paciente 52', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente52@samy.com'),
(54, 'Paciente 53', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente53@samy.com'),
(55, 'Paciente 54', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente54@samy.com'),
(56, 'Paciente 55', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente55@samy.com'),
(57, 'Paciente 56', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente56@samy.com'),
(58, 'Paciente 57', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente57@samy.com'),
(59, 'Paciente 58', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente58@samy.com'),
(60, 'Paciente 59', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente59@samy.com'),
(61, 'Paciente 60', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente60@samy.com'),
(62, 'Paciente 61', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente61@samy.com'),
(63, 'Paciente 62', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente62@samy.com'),
(64, 'Paciente 63', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente63@samy.com'),
(65, 'Paciente 64', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente64@samy.com'),
(66, 'Paciente 65', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente65@samy.com'),
(67, 'Paciente 66', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente66@samy.com'),
(68, 'Paciente 67', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente67@samy.com'),
(69, 'Paciente 68', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente68@samy.com'),
(70, 'Paciente 69', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente69@samy.com'),
(71, 'Paciente 70', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente70@samy.com'),
(72, 'Paciente 71', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente71@samy.com'),
(73, 'Paciente 72', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente72@samy.com'),
(74, 'Paciente 73', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente73@samy.com'),
(75, 'Paciente 74', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente74@samy.com'),
(76, 'Paciente 75', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente75@samy.com'),
(77, 'Paciente 76', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente76@samy.com'),
(78, 'Paciente 77', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente77@samy.com'),
(79, 'Paciente 78', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente78@samy.com'),
(80, 'Paciente 79', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente79@samy.com'),
(81, 'Paciente 80', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente80@samy.com'),
(82, 'Paciente 81', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente81@samy.com'),
(83, 'Paciente 82', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente82@samy.com'),
(84, 'Paciente 83', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente83@samy.com'),
(85, 'Paciente 84', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente84@samy.com'),
(86, 'Paciente 85', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente85@samy.com'),
(87, 'Paciente 86', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente86@samy.com'),
(88, 'Paciente 87', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente87@samy.com'),
(89, 'Paciente 88', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente88@samy.com'),
(90, 'Paciente 89', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente89@samy.com'),
(91, 'Paciente 90', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente90@samy.com'),
(92, 'Paciente 91', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente91@samy.com'),
(93, 'Paciente 92', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente92@samy.com'),
(94, 'Paciente 93', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente93@samy.com'),
(95, 'Paciente 94', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente94@samy.com'),
(96, 'Paciente 95', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente95@samy.com'),
(97, 'Paciente 96', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente96@samy.com'),
(98, 'Paciente 97', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente97@samy.com'),
(99, 'Paciente 98', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente98@samy.com'),
(100, 'Paciente 99', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente99@samy.com'),
(101, 'Paciente 100', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente100@samy.com'),
(102, 'Paciente 101', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente101@samy.com'),
(103, 'Paciente 102', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente102@samy.com'),
(104, 'Paciente 103', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente103@samy.com'),
(105, 'Paciente 104', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente104@samy.com'),
(106, 'Paciente 105', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente105@samy.com'),
(107, 'Paciente 106', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente106@samy.com'),
(108, 'Paciente 107', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente107@samy.com'),
(109, 'Paciente 108', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente108@samy.com'),
(110, 'Paciente 109', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente109@samy.com'),
(111, 'Paciente 110', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente110@samy.com'),
(112, 'Paciente 111', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente111@samy.com'),
(113, 'Paciente 112', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente112@samy.com'),
(114, 'Paciente 113', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente113@samy.com'),
(115, 'Paciente 114', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente114@samy.com'),
(116, 'Paciente 115', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente115@samy.com'),
(117, 'Paciente 116', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente116@samy.com'),
(118, 'Paciente 117', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente117@samy.com'),
(119, 'Paciente 118', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente118@samy.com'),
(120, 'Paciente 119', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente119@samy.com'),
(121, 'Paciente 120', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente120@samy.com'),
(122, 'Paciente 121', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente121@samy.com'),
(123, 'Paciente 122', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente122@samy.com'),
(124, 'Paciente 123', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente123@samy.com'),
(125, 'Paciente 124', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente124@samy.com'),
(126, 'Paciente 125', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente125@samy.com'),
(127, 'Paciente 126', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente126@samy.com'),
(128, 'Paciente 127', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente127@samy.com'),
(129, 'Paciente 128', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente128@samy.com'),
(130, 'Paciente 129', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente129@samy.com'),
(131, 'Paciente 130', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente130@samy.com'),
(132, 'Paciente 131', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente131@samy.com'),
(133, 'Paciente 132', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente132@samy.com'),
(134, 'Paciente 133', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente133@samy.com'),
(135, 'Paciente 134', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente134@samy.com'),
(136, 'Paciente 135', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente135@samy.com'),
(137, 'Paciente 136', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente136@samy.com'),
(138, 'Paciente 137', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente137@samy.com'),
(139, 'Paciente 138', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente138@samy.com'),
(140, 'Paciente 139', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente139@samy.com'),
(141, 'Paciente 140', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente140@samy.com'),
(142, 'Paciente 141', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente141@samy.com'),
(143, 'Paciente 142', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente142@samy.com'),
(144, 'Paciente 143', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente143@samy.com'),
(145, 'Paciente 144', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente144@samy.com'),
(146, 'Paciente 145', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente145@samy.com'),
(147, 'Paciente 146', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente146@samy.com'),
(148, 'Paciente 147', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente147@samy.com'),
(149, 'Paciente 148', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente148@samy.com'),
(150, 'Paciente 149', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente149@samy.com'),
(151, 'Paciente 150', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente150@samy.com'),
(152, 'Paciente 151', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente151@samy.com'),
(153, 'Paciente 152', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente152@samy.com'),
(154, 'Paciente 153', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente153@samy.com'),
(155, 'Paciente 154', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente154@samy.com'),
(156, 'Paciente 155', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente155@samy.com'),
(157, 'Paciente 156', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente156@samy.com'),
(158, 'Paciente 157', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente157@samy.com'),
(159, 'Paciente 158', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente158@samy.com'),
(160, 'Paciente 159', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente159@samy.com'),
(161, 'Paciente 160', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente160@samy.com'),
(162, 'Paciente 161', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente161@samy.com'),
(163, 'Paciente 162', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente162@samy.com'),
(164, 'Paciente 163', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente163@samy.com'),
(165, 'Paciente 164', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente164@samy.com'),
(166, 'Paciente 165', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente165@samy.com'),
(167, 'Paciente 166', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente166@samy.com'),
(168, 'Paciente 167', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente167@samy.com'),
(169, 'Paciente 168', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente168@samy.com'),
(170, 'Paciente 169', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente169@samy.com'),
(171, 'Paciente 170', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente170@samy.com'),
(172, 'Paciente 171', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente171@samy.com'),
(173, 'Paciente 172', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente172@samy.com'),
(174, 'Paciente 173', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente173@samy.com'),
(175, 'Paciente 174', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente174@samy.com'),
(176, 'Paciente 175', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente175@samy.com'),
(177, 'Paciente 176', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente176@samy.com'),
(178, 'Paciente 177', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente177@samy.com'),
(179, 'Paciente 178', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente178@samy.com'),
(180, 'Paciente 179', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente179@samy.com'),
(181, 'Paciente 180', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente180@samy.com'),
(182, 'Paciente 181', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente181@samy.com'),
(183, 'Paciente 182', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente182@samy.com'),
(184, 'Paciente 183', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente183@samy.com'),
(185, 'Paciente 184', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente184@samy.com'),
(186, 'Paciente 185', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente185@samy.com'),
(187, 'Paciente 186', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente186@samy.com'),
(188, 'Paciente 187', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente187@samy.com'),
(189, 'Paciente 188', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente188@samy.com'),
(190, 'Paciente 189', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente189@samy.com'),
(191, 'Paciente 190', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente190@samy.com'),
(192, 'Paciente 191', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente191@samy.com'),
(193, 'Paciente 192', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente192@samy.com'),
(194, 'Paciente 193', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente193@samy.com'),
(195, 'Paciente 194', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente194@samy.com'),
(196, 'Paciente 195', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente195@samy.com'),
(197, 'Paciente 196', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente196@samy.com'),
(198, 'Paciente 197', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente197@samy.com'),
(199, 'Paciente 198', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente198@samy.com'),
(200, 'Paciente 199', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente199@samy.com'),
(201, 'Paciente 200', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente200@samy.com'),
(202, 'Paciente 201', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente201@samy.com'),
(203, 'Paciente 202', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente202@samy.com'),
(204, 'Paciente 203', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente203@samy.com'),
(205, 'Paciente 204', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente204@samy.com'),
(206, 'Paciente 205', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente205@samy.com'),
(207, 'Paciente 206', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente206@samy.com'),
(208, 'Paciente 207', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente207@samy.com'),
(209, 'Paciente 208', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente208@samy.com'),
(210, 'Paciente 209', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente209@samy.com'),
(211, 'Paciente 210', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente210@samy.com'),
(212, 'Paciente 211', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente211@samy.com'),
(213, 'Paciente 212', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente212@samy.com'),
(214, 'Paciente 213', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente213@samy.com'),
(215, 'Paciente 214', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente214@samy.com'),
(216, 'Paciente 215', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente215@samy.com'),
(217, 'Paciente 216', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente216@samy.com'),
(218, 'Paciente 217', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente217@samy.com'),
(219, 'Paciente 218', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente218@samy.com'),
(220, 'Paciente 219', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente219@samy.com'),
(221, 'Paciente 220', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente220@samy.com'),
(222, 'Paciente 221', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente221@samy.com'),
(223, 'Paciente 222', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente222@samy.com'),
(224, 'Paciente 223', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente223@samy.com'),
(225, 'Paciente 224', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente224@samy.com'),
(226, 'Paciente 225', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente225@samy.com'),
(227, 'Paciente 226', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente226@samy.com'),
(228, 'Paciente 227', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente227@samy.com'),
(229, 'Paciente 228', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente228@samy.com'),
(230, 'Paciente 229', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente229@samy.com'),
(231, 'Paciente 230', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente230@samy.com'),
(232, 'Paciente 231', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente231@samy.com'),
(233, 'Paciente 232', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente232@samy.com'),
(234, 'Paciente 233', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente233@samy.com'),
(235, 'Paciente 234', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente234@samy.com'),
(236, 'Paciente 235', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente235@samy.com'),
(237, 'Paciente 236', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente236@samy.com'),
(238, 'Paciente 237', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente237@samy.com'),
(239, 'Paciente 238', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente238@samy.com'),
(240, 'Paciente 239', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente239@samy.com'),
(241, 'Paciente 240', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente240@samy.com'),
(242, 'Paciente 241', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente241@samy.com'),
(243, 'Paciente 242', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente242@samy.com'),
(244, 'Paciente 243', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente243@samy.com'),
(245, 'Paciente 244', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente244@samy.com'),
(246, 'Paciente 245', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente245@samy.com'),
(247, 'Paciente 246', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente246@samy.com'),
(248, 'Paciente 247', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente247@samy.com'),
(249, 'Paciente 248', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente248@samy.com'),
(250, 'Paciente 249', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente249@samy.com'),
(251, 'Paciente 250', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente250@samy.com'),
(252, 'Andrea', 'Leon', 'Guzman', '2002-06-22', 'Femenino', '7773368830', 'josegusman649@gmail.com'),
(253, 'juan ', 'gomez', 'perez', '1998-05-26', 'Masculino', '7363838', 'josegusman648@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `usuario` varchar(40) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('Administrador','Medico') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `usuario`, `password`, `rol`) VALUES
(1, 'admin_general', 'AdminHospital2026', 'Administrador'),
(2, 'medico_guardia', 'MedicoClave2026', 'Medico');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_paciente` (`id_paciente`),
  ADD KEY `id_doctor` (`id_doctor`),
  ADD KEY `id_habitacion` (`id_habitacion`);

--
-- Indices de la tabla `doctores`
--
ALTER TABLE `doctores`
  ADD PRIMARY KEY (`id_doctor`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id_habitacion`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id_paciente`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `doctores`
--
ALTER TABLE `doctores`
  MODIFY `id_doctor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id_paciente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_paciente`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_doctor`) REFERENCES `doctores` (`id_doctor`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `citas_ibfk_3` FOREIGN KEY (`id_habitacion`) REFERENCES `habitaciones` (`id_habitacion`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
