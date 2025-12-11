-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 04:58 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `login`
--

-- --------------------------------------------------------

--
-- Table structure for table `prestamos`
--

CREATE TABLE `prestamos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombre_libro` varchar(200) NOT NULL,
  `nombre_persona` varchar(150) NOT NULL,
  `fecha_prestamo` date NOT NULL,
  `fecha_devolucion_esperada` date DEFAULT NULL,
  `fecha_devolucion` date DEFAULT NULL,
  `estado` enum('prestado','devuelto') DEFAULT 'prestado',
  `notificado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prestamos`
--

INSERT INTO `prestamos` (`id`, `usuario_id`, `nombre_libro`, `nombre_persona`, `fecha_prestamo`, `fecha_devolucion_esperada`, `fecha_devolucion`, `estado`, `notificado`) VALUES
(1, 1, 'El principito', 'Jorge', '2025-12-11', '2025-12-12', NULL, 'prestado', 0),
(2, 2, 'El principito', 'Erik', '2025-12-11', '2025-12-12', NULL, 'prestado', 0),
(3, 2, 'El principito', 'Erik', '2025-12-11', '2025-12-12', NULL, 'prestado', 0),
(4, 2, 'El Castillo de los Carpatos', 'Jose', '2025-12-11', '2025-12-12', NULL, 'prestado', 0);

-- --------------------------------------------------------

--
-- Table structure for table `recuperacion_tokens`
--

CREATE TABLE `recuperacion_tokens` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `fecha_expiracion` datetime NOT NULL,
  `usado` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recuperacion_tokens`
--

INSERT INTO `recuperacion_tokens` (`id`, `usuario_id`, `token`, `fecha_expiracion`, `usado`, `fecha_creacion`) VALUES
(1, 2, '11e2a57359aa906ac609cf7e749e0254c6996b33a653830be8e1cc15de589df4', '2025-12-11 05:47:09', 0, '2025-12-11 03:47:09');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `gmail` varchar(150) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `gmail`, `clave`, `fecha_registro`) VALUES
(1, 'Erik', 'Mendez', 'alex@gmail.com', '$2y$10$mo.J0JIROracKvia.cO6pOYI4CgNScNuUrvO1x0N9vGtBjEqkDbCS', '2025-12-11 00:07:08'),
(2, 'Alex', 'Velasquez', 'alex2341.erik@gmail.com', '$2y$10$2YSFn5xlsZO3fk8Iv.wqq.wCZqhL9cFwmkEb8hadtlvc6gyT4jhP6', '2025-12-11 01:52:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `recuperacion_tokens`
--
ALTER TABLE `recuperacion_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gmail` (`gmail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `recuperacion_tokens`
--
ALTER TABLE `recuperacion_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recuperacion_tokens`
--
ALTER TABLE `recuperacion_tokens`
  ADD CONSTRAINT `recuperacion_tokens_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
