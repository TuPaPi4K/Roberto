-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2025 a las 16:55:31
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
-- Base de datos: `marna_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `config`
--

CREATE TABLE `config` (
  `id` int(11) NOT NULL,
  `config_key` varchar(50) NOT NULL,
  `config_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `config`
--

INSERT INTO `config` (`id`, `config_key`, `config_value`, `description`, `updated_at`) VALUES
(1, 'site_name', 'Marna', 'Nombre del sitio', '2025-12-10 04:04:29'),
(2, 'site_email', 'contacto@marna.com', 'Email de contacto principal', '2025-12-10 04:04:29'),
(3, 'maintenance_mode', '0', 'Modo mantenimiento (0=desactivado, 1=activado)', '2025-12-10 04:04:29'),
(4, 'max_upload_size', '5242880', 'Tamaño máximo de subida en bytes (5MB)', '2025-12-10 04:04:29'),
(5, 'items_per_page', '10', 'Elementos por página en listados', '2025-12-10 04:04:29'),
(6, 'session_timeout', '3600', 'Tiempo de sesión en segundos (1 hora)', '2025-12-10 04:04:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('pending','read','replied','archived') DEFAULT 'pending',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `developers`
--

CREATE TABLE `developers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `bio` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `developers`
--

INSERT INTO `developers` (`id`, `name`, `role`, `bio`, `image_url`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Roberto Arrieche', 'Encargado del diseño de la página', 'Email: roberto@cognichat.example', NULL, '2025-11-30 00:31:01', '2025-12-10 04:04:29', 1),
(2, 'Diego Espinoza', 'Fundador', 'Email: die13.aeg@gmail.com', NULL, '2025-11-30 00:31:01', '2025-12-10 04:04:29', 1),
(3, 'Juan Alvarez', 'Área comercial y estrategia', 'Email: JuanAlvarez@gmail.com', NULL, '2025-11-30 00:31:01', '2025-12-10 04:04:29', 1),
(4, 'Santiago Salazar', 'Desarrollo frontend y maquetación', 'Email: SantiagoSalazar@gmail.com', NULL, '2025-11-30 00:31:01', '2025-12-10 04:04:29', 1),
(5, 'Edward Perez', 'Fundador', 'Email: EdwardPerez@gmail.com', NULL, '2025-11-30 00:31:01', '2025-12-10 04:04:29', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `created_at`, `updated_at`, `is_active`) VALUES
(2, '¿Cómo puedo integrarlo con mi web?', 'Proveemos una API REST y ejemplos de integración en JavaScript; la instalación básica consiste en añadir el SDK y configurar una clave de API.', '2025-11-30 00:30:37', '2025-12-10 04:04:29', 1),
(3, '¿Se puede personalizar el comportamiento?', 'Sí. Ofrecemos ajustes de tono, respuestas guardadas y reglas específicas por dominio para adaptar el agente a tu producto.', '2025-11-30 00:30:37', '2025-12-10 04:04:29', 1),
(4, '¿Qué medidas de privacidad existen?', 'Cognichat incluye opciones para anonimizar datos, políticas de retención configurables y controles de acceso para proteger la información del usuario.', '2025-11-30 00:30:37', '2025-12-10 04:04:29', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `general_content`
--

CREATE TABLE `general_content` (
  `id` int(11) NOT NULL,
  `section_key` varchar(50) NOT NULL,
  `content` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `general_content`
--

INSERT INTO `general_content` (`id`, `section_key`, `content`, `updated_at`) VALUES
(1, 'mission_text', 'Ser proveedores de SOLUCIONES Tecnológicas y Sistemas de Gestión basados en la normas ISO. Orientadas a incrementar la competitividad y rentabilidad de sus clientes así como aumentar el patrimonio de nuestros accionistas y garantizar el bienestar de nuestra gente. Nuestra visión comienza después de 28 años consecutivos de labor en la región Centroccidental, realizar un proceso de transformación en su visión de negocios con miras a posicionarse como una empresa de prestigio en Integración de Negocios a nivel Nacional.', '2025-11-30 02:16:20'),
(2, 'hero_title', 'Solución Empresarial Innovadora', '2025-11-30 03:49:27'),
(3, 'hero_subtitle', 'Transformamos tu negocio con nuestra plataforma integral', '2025-11-30 03:49:27'),
(4, 'hero_cta', 'Conversar', '2025-11-30 03:49:27'),
(5, 'func_step1_title', 'Captura de datos', '2025-11-30 03:49:27'),
(6, 'func_step1_desc', 'Inicialmente, el cliente inicia una interacción comunicativa con el agente de inteligencia artificial. Posteriormente, dicho agente solicita al cliente la provisión de sus datos personales, con el objetivo de almacenarlos en el sistema de gestión de base de datos.', '2025-11-30 03:49:27'),
(7, 'func_step2_title', 'Procesamiento de la IA', '2025-12-10 04:50:14'),
(8, 'func_step2_desc', 'El proceso comienza con la interacción del cliente con el agente de inteligencia artificial. A medida que la conversación avanza, el agente recopila datos del usuario, los cuales posteriormente son procesados para generar un resultado.', '2025-11-30 03:49:27'),
(9, 'func_step3_title', 'Resultados', '2025-11-30 03:49:27'),
(10, 'func_step3_desc', 'Por ultimo el resultado final consiste en la generación y envío, por medio de correo electrónico, de una propuesta personalizada por parte del agente de inteligencia artificial. Dicha propuesta incluye un resumen de los objetivos principales alcanzados durante la conversación, así como un informe detallado con el contenido completo de la misma.', '2025-11-30 03:49:27'),
(12, 'footer_text', '© 2025 Marna. Todos los derechos reservados.', '2025-12-10 03:42:50'),
(13, 'hero_image', 'imagenes/Imagen 1.png', '2025-12-10 04:04:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `user_name`, `user_email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 2, 'roberto', '', 'Diseño pagina web', 'necesito una appweb para mi restaurat que muestre el menu', 0, '2025-12-10 05:18:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `image_url`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Consultoría', 'Asesoramiento experto para optimizar tus procesos tecnológicos y estrategias digitales.', NULL, 1, '2025-11-29 23:14:45', '2025-12-10 04:04:29'),
(2, 'Desarrollo Web', 'Creación de sitios y aplicaciones web modernas, rápidas y adaptadas a tus necesidades.', NULL, 1, '2025-11-29 23:14:45', '2025-12-10 04:04:29'),
(3, 'Automatizaciones', 'Implementación de flujos de trabajo inteligentes para ahorrar tiempo y reducir errores.', NULL, 1, '2025-11-29 23:14:45', '2025-12-10 04:04:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Admin', 'admin@marna.com', '$2y$10$8WkQ.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0', 'admin', '2025-11-29 23:14:45', '2025-12-10 04:04:29', 1),
(2, 'roberto', 'admin2@marna.com', '$2y$10$mHJxWYXYmajIXuIg6yVDIu3nGJ00K6M39V1hjMcoyGFZYZ4CFRxje', 'admin', '2025-11-29 23:57:04', '2025-12-10 04:04:29', 1),
(3, 'Zarita', 'titin@gmail.com', '$2y$10$NbyANmjLckD.xrWlPUtEiumUrT6SyVS4HmwFWu/Dn5ub8vtB1e8vi', 'admin', '2025-11-30 03:25:11', '2025-12-10 04:04:29', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visits`
--

CREATE TABLE `visits` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `visit_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `visits`
--

INSERT INTO `visits` (`id`, `ip_address`, `visit_date`, `created_at`) VALUES
(1, '', '2025-12-03', '2025-12-04 02:07:34');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `config_key` (`config_key`);

--
-- Indices de la tabla `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_email` (`email`);

--
-- Indices de la tabla `developers`
--
ALTER TABLE `developers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indices de la tabla `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indices de la tabla `general_content`
--
ALTER TABLE `general_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_key` (`section_key`);

--
-- Indices de la tabla `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`);

--
-- Indices de la tabla `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_visit` (`ip_address`,`visit_date`),
  ADD KEY `idx_visit_date` (`visit_date`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `config`
--
ALTER TABLE `config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `developers`
--
ALTER TABLE `developers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `general_content`
--
ALTER TABLE `general_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
