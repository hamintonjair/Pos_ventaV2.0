-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-05-2024 a las 23:17:46
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja`
--

CREATE TABLE `caja` (
  `id` int(11) NOT NULL,
  `caja` varchar(50) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `caja`
--

INSERT INTO `caja` (`id`, `caja`, `estado`) VALUES
(1, 'General', 1),
(2, 'Secundario', 1),
(3, 'Basica', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `estado`) VALUES
(1, 'Cuadernos', 1),
(2, 'Tecnología', 1),
(3, 'Carpetas', 1),
(4, 'Cartulina', 1),
(6, 'prueba', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cierre_caja`
--

CREATE TABLE `cierre_caja` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_caja` int(11) NOT NULL,
  `monto_inicial` decimal(10,2) NOT NULL,
  `monto_final` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fecha_apertura` datetime NOT NULL,
  `fecha_cierre` datetime NOT NULL,
  `total_ventas` int(11) NOT NULL DEFAULT 0,
  `monto_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `cierre_caja`
--

INSERT INTO `cierre_caja` (`id`, `id_usuario`, `id_caja`, `monto_inicial`, `monto_final`, `fecha_apertura`, `fecha_cierre`, `total_ventas`, `monto_total`, `estado`) VALUES
(1, 1, 2, 1000.00, 0.00, '2023-06-26 19:50:46', '2023-06-26 20:02:51', 0, 1000.00, 0),
(2, 1, 1, 1000.00, 431200.00, '2023-06-26 22:44:14', '2023-06-27 09:50:17', 1, 432200.00, 0),
(3, 1, 1, 1000.00, 1250000.00, '2023-07-03 14:55:56', '2023-07-03 19:36:54', 3, 1251000.00, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `dni` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `direccion` text NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `dni`, `nombre`, `telefono`, `direccion`, `estado`) VALUES
(1, '999999999', 'GENERICO', '5555555', 'Quibdo - Choco', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` int(11) NOT NULL DEFAULT 1,
  `id_proveedor` int(11) NOT NULL,
  `tipoPago` int(11) NOT NULL,
  `entrada` varchar(10) NOT NULL DEFAULT 'Entrada',
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `total`, `fecha`, `estado`, `id_proveedor`, `tipoPago`, `entrada`, `id_usuario`) VALUES
(1, 15700.00, '2023-06-27 13:21:05', 1, 1, 1, 'Entrada', 1),
(2, 15700.00, '2023-06-27 13:24:11', 1, 1, 1, 'Entrada', 1),
(3, 80000.00, '2023-06-27 14:46:53', 0, 1, 2, 'Entrada', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `nit` varchar(20) NOT NULL,
  `regimen` varchar(100) NOT NULL,
  `resolucion` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `ciudad` varchar(50) NOT NULL,
  `mensaje` varchar(200) NOT NULL,
  `tipo_Impresora` varchar(10) NOT NULL,
  `logo` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `nit`, `regimen`, `resolucion`, `nombre`, `telefono`, `direccion`, `ciudad`, `mensaje`, `tipo_Impresora`) VALUES
(1, '99999999-1', 'Comun', 0, 'Jojama', '3125555555', 'carrera 112 # 46 - 136', 'Quibdo - Choco - Colombia', 'Gracias por preferirnos, somos  papeleria y multiservicios en general. ', '80mm');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datella_compras`
--

CREATE TABLE `datella_compras` (
  `id` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `datella_compras`
--

INSERT INTO `datella_compras` (`id`, `id_compra`, `id_producto`, `cantidad`, `precio`, `sub_total`) VALUES
(1, 2, 2, 5, 2500.00, 12500.00),
(2, 2, 3, 4, 800.00, 3200.00),
(3, 3, 8, 5, 16000.00, 80000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle`
--

CREATE TABLE `detalle` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `detalle`
--

INSERT INTO `detalle` (`id`, `id_producto`, `id_usuario`, `precio`, `cantidad`, `sub_total`) VALUES
(11, 2, 1, 2000.00, 2, 4000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_lavado`
--

CREATE TABLE `detalle_lavado` (
  `id` int(11) NOT NULL,
  `empleado` int(11) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `vehiculo` varchar(100) NOT NULL,
  `placa` varchar(15) NOT NULL,
  `tipo_lavado` varchar(20) NOT NULL,
  `costo` decimal(10,2) NOT NULL,
  `pago` decimal(10,2) DEFAULT 0.00,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `tabla` varchar(10) NOT NULL DEFAULT 'lavadero',
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_lavado`
--

INSERT INTO `detalle_lavado` (`id`, `empleado`, `cliente`, `vehiculo`, `placa`, `tipo_lavado`, `costo`, `pago`, `fecha`, `tabla`, `estado`) VALUES
(1, 1, 'Johan Mena', 'Motocicleta', 'BYE 36D', 'lavado con brillo', 12000.00, 12000.00, '2023-07-03 22:46:15', 'lavadero', 3),
(2, 1, 'Luz Asprilla', 'Motocicleta', 'BYE-36D', 'LAVADA CON BRILLO', 8000.00, 8000.00, '2023-07-04 13:30:06', 'lavadero', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_montallanta`
--

CREATE TABLE `detalle_montallanta` (
  `id` int(11) NOT NULL,
  `empleado` int(11) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `vehiculo` varchar(50) NOT NULL,
  `placa` varchar(15) NOT NULL,
  `tipo` varchar(200) NOT NULL,
  `costo` decimal(10,2) NOT NULL,
  `pago` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `tabla` varchar(50) NOT NULL DEFAULT 'montallanta',
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_montallanta`
--

INSERT INTO `detalle_montallanta` (`id`, `empleado`, `cliente`, `vehiculo`, `placa`, `tipo`, `costo`, `pago`, `fecha`, `tabla`, `estado`) VALUES
(1, 2, 'CLIENTE GENERICO', 'Motocicleta', 'BYE 36D', 'Cambio de nehumático', 8000.00, 8000.00, '2023-07-03 22:47:04', 'montallanta', 3),
(2, 2, 'CLIENTE GENERICO', 'Carro', 'PLACA GENERICO', 'cambio de neumático', 6000.00, 6000.00, '2023-07-04 13:32:39', 'montallanta', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_permisos`
--

CREATE TABLE `detalle_permisos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `detalle_permisos`
--

INSERT INTO `detalle_permisos` (`id`, `id_usuario`, `id_permiso`) VALUES
(7, 2, 1),
(8, 2, 4),
(9, 2, 9),
(10, 2, 10),
(11, 2, 15),
(12, 2, 16),
(13, 2, 17),
(14, 2, 18),
(15, 2, 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_temp`
--

CREATE TABLE `detalle_temp` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `iva` int(11) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `iva` int(11) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio` decimal(10,2) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `id_venta`, `id_producto`, `cantidad`, `iva`, `descuento`, `precio`, `sub_total`) VALUES
(1, 1, 3, 1, 0, 0.00, 1200.00, 1200.00),
(2, 1, 4, 1, 0, 0.00, 430000.00, 430000.00),
(3, 2, 8, 2, 0, 0.00, 18000.00, 36000.00),
(4, 2, 1, 3, 0, 0.00, 12500.00, 37500.00),
(5, 3, 3, 5, 0, 0.00, 1200.00, 6000.00),
(6, 3, 4, 2, 0, 5.00, 430000.00, 860000.00),
(7, 3, 5, 1, 0, 0.00, 1200.00, 1200.00),
(8, 3, 1, 1, 0, 0.00, 12500.00, 12500.00),
(9, 4, 5, 2, 0, 0.00, 1200.00, 2400.00),
(10, 4, 4, 1, 0, 5.00, 430000.00, 430000.00),
(11, 5, 5, 2, 0, 0.00, 1200.00, 2400.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id` int(11) NOT NULL,
  `cedula` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(11) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id`, `cedula`, `nombre`, `apellidos`, `telefono`, `direccion`, `fecha`, `estado`) VALUES
(1, 1076326006, 'Haminton Jair', 'Mena Mena', '3124943527', 'Carrera 12 #46-136', '2023-07-03 17:42:41', 1),
(2, 1234567, 'Duvan', 'Mena', '3133344554', 'Carrera 12 #46-136 barrio Buenos Aires', '2023-07-03 17:44:33', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medidas`
--

CREATE TABLE `medidas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `nombre_corto` varchar(5) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `medidas`
--

INSERT INTO `medidas` (`id`, `nombre`, `nombre_corto`, `estado`) VALUES
(1, 'g', '', 1),
(2, 'kg', '', 1),
(3, 'uds', '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `meses`
--

CREATE TABLE `meses` (
  `mes_numero` int(11) DEFAULT NULL,
  `mes_nombre` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `meses`
--

INSERT INTO `meses` (`mes_numero`, `mes_nombre`) VALUES
(1, 'enero'),
(2, 'febrero'),
(3, 'marzo'),
(4, 'abril'),
(5, 'mayo'),
(6, 'junio'),
(7, 'julio'),
(8, 'agosto'),
(9, 'septiembre'),
(10, 'octubre'),
(11, 'noviembre'),
(12, 'diciembre');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `pago` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id_pago`, `pago`) VALUES
(1, 'Debito'),
(2, 'Credito');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago_lavadero`
--

CREATE TABLE `pago_lavadero` (
  `id` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `motivo` varchar(200) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pago_lavadero`
--

INSERT INTO `pago_lavadero` (`id`, `id_empleado`, `valor`, `motivo`, `fecha`) VALUES
(1, 1, 6000.00, 'lavada de moto', '2023-07-03 23:15:08'),
(2, 2, 3200.00, 'cambio de nehumático', '2023-07-03 23:15:42'),
(3, 1, 4000.00, 'lavado de vehiculo', '2023-07-04 15:31:49'),
(4, 2, 3000.00, 'cambio de neumático', '2023-07-04 15:32:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parqueadero`
--

CREATE TABLE `parqueadero` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `cedula` varchar(15) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `tipo_vehiculo` varchar(15) NOT NULL,
  `vehiculo` varchar(30) NOT NULL,
  `placa` varchar(15) NOT NULL,
  `estado` varchar(15) NOT NULL,
  `tiempo_parqueo` varchar(15) NOT NULL,
  `costo` decimal(10,2) NOT NULL,
  `pago` decimal(10,2) NOT NULL DEFAULT 0.00,
  `detalles` varchar(200) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `motivo` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parqueadero`
--

INSERT INTO `parqueadero` (`id`, `nombre`, `cedula`, `telefono`, `tipo_vehiculo`, `vehiculo`, `placa`, `estado`, `tiempo_parqueo`, `costo`, `pago`, `detalles`, `fecha`, `motivo`) VALUES
(1, 'Luz Asprilla', '343545', '3123334345', 'Carro', 'taxi', 'BYE 36D', 'No Aplica', 'Tres Dias', 30000.00, 30000.00, '', '2023-07-03 22:57:21', 'Ingreso'),
(2, 'Divan Mena', '68689773', '3125656778', 'Carro', 'taxi', 'byd d89', 'No Aplica', '24 Horas', 3000.00, 3000.00, '', '2023-07-03 23:09:48', 'Salida'),
(4, 'Johan Mena', '7392388', '3123483878', 'Carro', 'toyota', 'fg9-f89d', 'No Aplica', 'Tres Dias', 5000.00, 5000.00, '', '2023-07-03 23:11:24', 'Salida'),
(5, 'Haminton Jair', '57567889', '3235678990', 'Carro', 'particular', 'g89-jg9', 'Bueno', 'Una Semana', 150000.00, 150000.00, '', '2023-07-03 23:13:59', 'Salida'),
(6, 'gggg', '5555', '5555', 'Carro', 'ffff', 'BYE 36D', 'Bueno', '24 Horas', 1555.00, 0.00, '', '2023-07-04 14:18:21', 'Ingreso'),
(7, 'Fernando Cuesta', '3445443', '313454', 'Carro', 'taxi', 'bye 36d', 'No Aplica', '24 Horas', 3000.00, 0.00, '', '2023-07-04 14:31:29', 'Ingreso'),
(8, 'prueba', '1234', '1234', 'Motocicleta', 'taxi', 'bye 36d', 'Bueno', 'Dos Horas', 1111.00, 0.00, '', '2023-07-04 15:04:20', 'Ingreso'),
(9, 'fff', '444', '444', 'Motocicleta', 'ddddd', 'bye 36d', 'Bueno', '24 Horas', 444.00, 0.00, '', '2023-07-04 15:05:59', 'Ingreso');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id` int(11) NOT NULL,
  `permiso` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id`, `permiso`) VALUES
(1, 'usuarios'),
(2, 'configuracion'),
(3, 'proveedor'),
(4, 'productos'),
(5, 'cajas'),
(6, 'categorias'),
(7, 'medidas'),
(8, 'clientes'),
(9, 'nueva_venta'),
(10, 'historial_venta'),
(11, 'nueva_compra'),
(12, 'historial_compra'),
(13, 'reportes'),
(14, 'inventario'),
(15, 'empleados'),
(16, 'lavadero'),
(17, 'montallantas'),
(18, 'parqueadero'),
(19, 'pagos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `iva` int(11) NOT NULL,
  `id_medida` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `foto` varchar(50) NOT NULL,
  `vencimiento` varchar(10) NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `descripcion`, `precio_compra`, `precio_venta`, `cantidad`, `iva`, `id_medida`, `id_categoria`, `id_proveedor`, `foto`, `vencimiento`, `fecha_vencimiento`, `estado`) VALUES
(1, '46792', 'Cuaderno argollado pastadura', 8000.00, 12500.00, 11, 0, 3, 1, 1, '20230625163102.jpg', 'No', '0000-00-00', 1),
(2, '638293', 'Carpeta legajadora plastica', 2000.00, 2500.00, 5, 0, 3, 3, 1, '20230625162938.jpg', 'No', '0000-00-00', 1),
(3, '361947', 'cuaderno x cuarto', 800.00, 1200.00, 6, 0, 3, 4, 1, '20230625162850.jpg', 'No', '0000-00-00', 1),
(4, '634938', 'Diadema H340 USB', 380000.00, 430000.00, 7, 0, 3, 2, 1, '20230625162817.jpg', 'No', '0000-00-00', 1),
(5, '7709163798771', 'carpeta', 1000.00, 1200.00, 45, 0, 3, 3, 1, '20230625051037.jpg', 'No', '0000-00-00', 1),
(6, '270002', 'prueba editada', 1000.00, 1500.00, 0, 0, 1, 1, 1, '20230625155940.jpg', 'No', '0000-00-00', 3),
(7, '4354354', 'prueba', 1000.00, 1500.00, 5, 0, 3, 4, 1, '20230627022219.jpg', 'No', '0000-00-00', 3),
(8, '747788', 'banda boxer, platino', 18000.00, 21000.00, 8, 0, 3, 4, 1, '20230627162445.jpg', 'No', '0000-00-00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id` int(11) NOT NULL,
  `nit` varchar(15) NOT NULL,
  `razon_social` varchar(100) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id`, `nit`, `razon_social`, `nombre`, `telefono`, `direccion`, `estado`) VALUES
(1, '999999999', 'GENERICO', 'GENÉRICO', '5555555', 'Quibdo-Choco', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `id_caja` int(11) NOT NULL,
  `rol` varchar(15) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `nombre`, `clave`, `id_caja`, `rol`, `estado`) VALUES
(1, 'admin', 'Administrador', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 1, 'Administrador', 1),
(2, 'jair', 'Haminton jair', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2, 'Vendedor', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` int(11) NOT NULL DEFAULT 1,
  `id_cliente` int(11) NOT NULL,
  `apertura` int(11) NOT NULL DEFAULT 1,
  `pagado` decimal(10,2) NOT NULL,
  `cambio` decimal(10,2) NOT NULL,
  `salida` varchar(10) NOT NULL DEFAULT 'Salida'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `id_usuario`, `total`, `fecha`, `estado`, `id_cliente`, `apertura`, `pagado`, `cambio`, `salida`) VALUES
(1, 1, 431200.00, '2023-06-27 03:44:18', 1, 1, 0, 450000.00, 18800.00, 'Salida'),
(2, 1, 73500.00, '2023-06-27 14:39:51', 0, 1, 1, 75000.00, 1500.00, 'Salida'),
(3, 1, 836700.00, '2023-07-03 19:56:02', 1, 1, 1, 836700.00, 0.00, 'Salida'),
(4, 1, 410900.00, '2023-07-03 20:04:52', 1, 1, 1, 411000.00, 100.00, 'Salida'),
(5, 1, 2400.00, '2023-07-04 00:36:38', 1, 1, 1, 3000.00, 600.00, 'Salida');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caja`
--
ALTER TABLE `caja`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cierre_caja`
--
ALTER TABLE `cierre_caja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_caja` (`id_caja`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `tipoPago` (`tipoPago`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `datella_compras`
--
ALTER TABLE `datella_compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_compra` (`id_compra`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `detalle_lavado`
--
ALTER TABLE `detalle_lavado`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_montallanta`
--
ALTER TABLE `detalle_montallanta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_permisos`
--
ALTER TABLE `detalle_permisos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_permiso` (`id_permiso`);

--
-- Indices de la tabla `detalle_temp`
--
ALTER TABLE `detalle_temp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `medidas`
--
ALTER TABLE `medidas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`);

--
-- Indices de la tabla `pago_lavadero`
--
ALTER TABLE `pago_lavadero`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `parqueadero`
--
ALTER TABLE `parqueadero`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_medida` (`id_medida`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_caja` (`id_caja`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caja`
--
ALTER TABLE `caja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `cierre_caja`
--
ALTER TABLE `cierre_caja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `datella_compras`
--
ALTER TABLE `datella_compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle`
--
ALTER TABLE `detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `detalle_lavado`
--
ALTER TABLE `detalle_lavado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_montallanta`
--
ALTER TABLE `detalle_montallanta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_permisos`
--
ALTER TABLE `detalle_permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `detalle_temp`
--
ALTER TABLE `detalle_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `medidas`
--
ALTER TABLE `medidas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pago_lavadero`
--
ALTER TABLE `pago_lavadero`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `parqueadero`
--
ALTER TABLE `parqueadero`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cierre_caja`
--
ALTER TABLE `cierre_caja`
  ADD CONSTRAINT `cierre_caja_ibfk_1` FOREIGN KEY (`id_caja`) REFERENCES `caja` (`id`),
  ADD CONSTRAINT `cierre_caja_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id`),
  ADD CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`tipoPago`) REFERENCES `pagos` (`id_pago`);

--
-- Filtros para la tabla `datella_compras`
--
ALTER TABLE `datella_compras`
  ADD CONSTRAINT `datella_compras_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `datella_compras_ibfk_2` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id`);

--
-- Filtros para la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD CONSTRAINT `detalle_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `detalle_permisos`
--
ALTER TABLE `detalle_permisos`
  ADD CONSTRAINT `detalle_permisos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `detalle_permisos_ibfk_2` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id`);

--
-- Filtros para la tabla `detalle_temp`
--
ALTER TABLE `detalle_temp`
  ADD CONSTRAINT `detalle_temp_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_temp_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`),
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_medida`) REFERENCES `medidas` (`id`),
  ADD CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_caja`) REFERENCES `caja` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
