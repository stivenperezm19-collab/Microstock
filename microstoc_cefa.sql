-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.30 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para microstoc_cefa
CREATE DATABASE IF NOT EXISTS `microstoc_cefa` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `microstoc_cefa`;

-- Volcando estructura para tabla microstoc_cefa.elementos_inventario
CREATE TABLE IF NOT EXISTS `elementos_inventario` (
  `id_elemento` int NOT NULL AUTO_INCREMENT,
  `id_laboratorio` int NOT NULL,
  `codigo_placa_sena` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_qr` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_elemento` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria_elemento` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_total` int NOT NULL DEFAULT '1',
  `cantidad_disponible` int NOT NULL DEFAULT '1',
  `estado_fisico_actual` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BUENO',
  `estado_operativo` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DISPONIBLE',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_elemento`),
  UNIQUE KEY `uq_elementos_qr` (`codigo_qr`),
  UNIQUE KEY `uq_elementos_placa_sena` (`codigo_placa_sena`),
  KEY `idx_elementos_lab_estado` (`id_laboratorio`,`estado_operativo`,`activo`),
  CONSTRAINT `fk_elementos_laboratorio` FOREIGN KEY (`id_laboratorio`) REFERENCES `laboratorios` (`id_laboratorio`) ON DELETE RESTRICT,
  CONSTRAINT `chk_elementos_baja_consistente` CHECK (((`estado_operativo` <> _utf8mb4'DADO_DE_BAJA') or ((`activo` = false) and (`cantidad_disponible` = 0)))),
  CONSTRAINT `chk_elementos_cantidades` CHECK (((`cantidad_total` >= 0) and (`cantidad_disponible` >= 0) and (`cantidad_disponible` <= `cantidad_total`))),
  CONSTRAINT `chk_elementos_categoria` CHECK ((`categoria_elemento` in (_utf8mb4'EQUIPO_DEVOLUTIVO',_utf8mb4'MOBILIARIO',_utf8mb4'VIDRIERIA',_utf8mb4'CAJA_PETRI',_utf8mb4'RECIPIENTE_ENVASE'))),
  CONSTRAINT `chk_elementos_estado_fisico` CHECK ((`estado_fisico_actual` in (_utf8mb4'BUENO',_utf8mb4'REGULAR',_utf8mb4'MALO'))),
  CONSTRAINT `chk_elementos_estado_operativo` CHECK ((`estado_operativo` in (_utf8mb4'DISPONIBLE',_utf8mb4'PRESTADO',_utf8mb4'EN_MANTENIMIENTO',_utf8mb4'DADO_DE_BAJA')))
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.elementos_inventario: ~7 rows (aproximadamente)
INSERT INTO `elementos_inventario` (`id_elemento`, `id_laboratorio`, `codigo_placa_sena`, `codigo_qr`, `nombre_elemento`, `categoria_elemento`, `cantidad_total`, `cantidad_disponible`, `estado_fisico_actual`, `estado_operativo`, `activo`, `observaciones`, `creado_en`) VALUES
	(2, 1, NULL, 'CEFA-L1-VD-D26E90CE', 'Matraz Erlenmeyer 250 mL', 'VIDRIERIA', 20, 15, 'BUENO', 'DISPONIBLE', 1, 'Lote de vidriería Pyrex', '2026-11-21 16:12:20'),
	(3, 1, '9210-TEST-001', 'CEFA-L1-EQ-52FCECF9', 'Autoclave Digital de Prueba', 'EQUIPO_DEVOLUTIVO', 1, 0, 'BUENO', 'DADO_DE_BAJA', 0, 'Equipo de prueba unitaria\n[BAJA]: Equipo destinado a prácticas de desarme por actualización tecnológica', '2026-11-21 16:14:32'),
	(4, 1, NULL, 'CEFA-L1-VD-20445A80', 'Matraz Erlenmeyer 250 mL', 'VIDRIERIA', 20, 15, 'BUENO', 'DISPONIBLE', 1, 'Lote de vidriería Pyrex', '2026-11-21 16:14:32'),
	(5, 1, 'SENA-TEST-7252', 'CEFA-L1-EQ-37A87284', 'Espectrofotómetro UV-VIS Test', 'EQUIPO_DEVOLUTIVO', 1, 1, 'BUENO', 'DISPONIBLE', 1, NULL, '2026-11-21 16:40:52'),
	(6, 1, 'SENA-TEST-7333', 'CEFA-L1-EQ-5A0CC6AF', 'Espectrofotómetro UV-VIS Test', 'EQUIPO_DEVOLUTIVO', 1, 1, 'BUENO', 'DISPONIBLE', 1, NULL, '2026-11-21 16:42:13'),
	(7, 1, 'SENA-TEST-7376', 'CEFA-L1-EQ-D5036C00', 'Espectrofotómetro UV-VIS Test', 'EQUIPO_DEVOLUTIVO', 1, 1, 'BUENO', 'DISPONIBLE', 1, NULL, '2026-11-21 16:42:56'),
	(8, 1, 'SENA-TEST-7463', 'CEFA-L1-EQ-528FB88C', 'Espectrofotómetro UV-VIS Test', 'EQUIPO_DEVOLUTIVO', 1, 0, 'BUENO', 'PRESTADO', 1, NULL, '2026-11-21 16:44:23');

-- Volcando estructura para tabla microstoc_cefa.empresas_clientes
CREATE TABLE IF NOT EXISTS `empresas_clientes` (
  `id_empresa` int NOT NULL AUTO_INCREMENT,
  `nombre_empresa` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nit` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `municipio` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_interno_cefa` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_empresa`),
  UNIQUE KEY `uq_empresas_nit` (`nit`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.empresas_clientes: ~0 rows (aproximadamente)
INSERT INTO `empresas_clientes` (`id_empresa`, `nombre_empresa`, `nit`, `municipio`, `direccion`, `es_interno_cefa`, `activo`) VALUES
	(1, 'SENA — Centro de Formación Agroindustrial La Angostura (CEFA)', '899999034-1', 'Campoalegre', 'Km 38 Vía Neiva - Campoalegre', 1, 1);

-- Volcando estructura para tabla microstoc_cefa.fichas_formacion
CREATE TABLE IF NOT EXISTS `fichas_formacion` (
  `id_ficha` int NOT NULL AUTO_INCREMENT,
  `id_programa` int NOT NULL,
  `numero_ficha` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_ficha`),
  UNIQUE KEY `uq_fichas_numero` (`numero_ficha`),
  KEY `idx_fichas_programa` (`id_programa`),
  CONSTRAINT `fk_fichas_programa` FOREIGN KEY (`id_programa`) REFERENCES `programas_formacion` (`id_programa`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.fichas_formacion: ~2 rows (aproximadamente)
INSERT INTO `fichas_formacion` (`id_ficha`, `id_programa`, `numero_ficha`, `activo`) VALUES
	(1, 1, '2693529', 1),
	(2, 1, '2714580', 1);

-- Volcando estructura para tabla microstoc_cefa.fichas_tecnicas_equipos
CREATE TABLE IF NOT EXISTS `fichas_tecnicas_equipos` (
  `id_elemento` int NOT NULL,
  `marca` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_serie` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_adquisicion` date DEFAULT NULL,
  `especificaciones_operacion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `condiciones_conservacion` text COLLATE utf8mb4_unicode_ci,
  `actualizado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_elemento`),
  UNIQUE KEY `uq_fichas_tecnicas_serie` (`numero_serie`),
  CONSTRAINT `fk_fichas_tecnicas_elemento` FOREIGN KEY (`id_elemento`) REFERENCES `elementos_inventario` (`id_elemento`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.fichas_tecnicas_equipos: ~5 rows (aproximadamente)
INSERT INTO `fichas_tecnicas_equipos` (`id_elemento`, `marca`, `modelo`, `numero_serie`, `fecha_adquisicion`, `especificaciones_operacion`, `condiciones_conservacion`, `actualizado_en`) VALUES
	(3, 'Boeco', 'BK-24', 'SN-998877', '2026-01-15', '121°C a 15 psi durante 15 minutos', 'Drenar agua desionizada tras cada ciclo', '2026-11-21 16:14:32'),
	(5, 'Thermo Scientific', 'Evolution 201', 'SN-1795297252', '2026-11-21', 'Rango 190-1100 nm, celda de cuarzo', 'Ambiente con aire acondicionado 20°C', '2026-11-21 16:40:52'),
	(6, 'Thermo Scientific', 'Evolution 201', 'SN-1795297333', '2026-11-21', 'Rango 190-1100 nm, celda de cuarzo', 'Ambiente con aire acondicionado 20°C', '2026-11-21 16:42:13'),
	(7, 'Thermo Scientific', 'Evolution 201', 'SN-1795297376', '2026-11-21', 'Rango 190-1100 nm, celda de cuarzo', 'Ambiente con aire acondicionado 20°C', '2026-11-21 16:42:56'),
	(8, 'Thermo Scientific', 'Evolution 201', 'SN-1795297463', '2026-11-21', 'Rango 190-1100 nm, celda de cuarzo', 'Ambiente con aire acondicionado 20°C', '2026-11-21 16:44:23');

-- Volcando estructura para tabla microstoc_cefa.fuentes_toma
CREATE TABLE IF NOT EXISTS `fuentes_toma` (
  `id_fuente_toma` int NOT NULL AUTO_INCREMENT,
  `nombre_fuente` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_fuente_toma`),
  UNIQUE KEY `uq_fuentes_nombre` (`nombre_fuente`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.fuentes_toma: ~2 rows (aproximadamente)
INSERT INTO `fuentes_toma` (`id_fuente_toma`, `nombre_fuente`, `descripcion`, `activo`) VALUES
	(1, 'Aljibe', 'Fuente principal de captación de agua subterránea CEFA', 1),
	(2, 'Red Municipal Campoalegre', 'Suministro de acueducto municipal', 1);

-- Volcando estructura para tabla microstoc_cefa.laboratorios
CREATE TABLE IF NOT EXISTS `laboratorios` (
  `id_laboratorio` int NOT NULL AUTO_INCREMENT,
  `nombre_laboratorio` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion_ambiente` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_usuario_responsable` int NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_laboratorio`),
  UNIQUE KEY `uq_laboratorios_nombre` (`nombre_laboratorio`),
  KEY `fk_laboratorios_responsable` (`id_usuario_responsable`),
  CONSTRAINT `fk_laboratorios_responsable` FOREIGN KEY (`id_usuario_responsable`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.laboratorios: ~3 rows (aproximadamente)
INSERT INTO `laboratorios` (`id_laboratorio`, `nombre_laboratorio`, `descripcion_ambiente`, `id_usuario_responsable`, `activo`) VALUES
	(1, 'Laboratorio de Microbiología', 'Ambiente para análisis microbiológico de aguas y alimentos, siembra e incubación', 1, 1),
	(2, 'Laboratorio de Físico-Química', 'Ambiente para mediciones de pH, conductividad, cloro residual y análisis instrumental', 1, 1),
	(3, 'Laboratorio de Biotecnología y Agroindustria', 'Ambiente de desarrollo y control de calidad de derivados agropecuarios', 1, 1);

-- Volcando estructura para tabla microstoc_cefa.mantenimientos_equipos
CREATE TABLE IF NOT EXISTS `mantenimientos_equipos` (
  `id_mantenimiento` bigint NOT NULL AUTO_INCREMENT,
  `id_elemento` int NOT NULL,
  `id_usuario_programa` int NOT NULL,
  `tipo_mantenimiento` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_programada` date NOT NULL,
  `fecha_realizacion` date DEFAULT NULL,
  `estado_mantenimiento` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADO',
  `alerta_activa` tinyint(1) NOT NULL DEFAULT '0',
  `descripcion_mantenimiento` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `responsable_tecnico` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones_cierre` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_mantenimiento`),
  KEY `fk_mantenimientos_usuario` (`id_usuario_programa`),
  KEY `idx_mantenimientos_alertas` (`alerta_activa`,`fecha_programada`),
  KEY `idx_mantenimientos_elemento` (`id_elemento`,`estado_mantenimiento`),
  CONSTRAINT `fk_mantenimientos_elemento` FOREIGN KEY (`id_elemento`) REFERENCES `elementos_inventario` (`id_elemento`) ON DELETE RESTRICT,
  CONSTRAINT `fk_mantenimientos_usuario` FOREIGN KEY (`id_usuario_programa`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_mantenimientos_cierre` CHECK (((`estado_mantenimiento` <> _utf8mb4'REALIZADO') or ((`fecha_realizacion` is not null) and (`alerta_activa` = false)))),
  CONSTRAINT `chk_mantenimientos_estado` CHECK ((`estado_mantenimiento` in (_utf8mb4'PROGRAMADO',_utf8mb4'PROXIMO_A_VENCER',_utf8mb4'VENCIDO',_utf8mb4'EN_MANTENIMIENTO',_utf8mb4'REALIZADO',_utf8mb4'CANCELADO'))),
  CONSTRAINT `chk_mantenimientos_tipo` CHECK ((`tipo_mantenimiento` in (_utf8mb4'PREVENTIVO',_utf8mb4'CORRECTIVO',_utf8mb4'CALIBRACION')))
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.mantenimientos_equipos: ~1 rows (aproximadamente)
INSERT INTO `mantenimientos_equipos` (`id_mantenimiento`, `id_elemento`, `id_usuario_programa`, `tipo_mantenimiento`, `fecha_programada`, `fecha_realizacion`, `estado_mantenimiento`, `alerta_activa`, `descripcion_mantenimiento`, `responsable_tecnico`, `observaciones_cierre`) VALUES
	(1, 3, 1, 'CALIBRACION', '2026-11-20', '2026-11-21', 'REALIZADO', 0, 'Calibración metrológica anual de manómetros', 'Metrología del Huila S.A.S.', 'Calibración completada satisfactoriamente con certificado No. 2026-CAL-089');

-- Volcando estructura para tabla microstoc_cefa.metodos_analisis
CREATE TABLE IF NOT EXISTS `metodos_analisis` (
  `id_metodo` int NOT NULL AUTO_INCREMENT,
  `nombre_metodo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_metodo`),
  UNIQUE KEY `uq_metodos_nombre` (`nombre_metodo`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.metodos_analisis: ~8 rows (aproximadamente)
INSERT INTO `metodos_analisis` (`id_metodo`, `nombre_metodo`, `activo`) VALUES
	(1, 'Electrométrico', 1),
	(2, 'DPD / Colorimétrico', 1),
	(3, 'Filtración por Membrana', 1),
	(4, 'Número Más Probable (NMP)', 1),
	(5, 'Conductimétrico', 1),
	(6, 'Termométrico', 1),
	(13, 'Recuento en Placa', 1),
	(14, 'Detección de Patógenos', 1);

-- Volcando estructura para tabla microstoc_cefa.muestras_alimentos
CREATE TABLE IF NOT EXISTS `muestras_alimentos` (
  `id_muestra_alimento` bigint NOT NULL AUTO_INCREMENT,
  `id_ficha` int DEFAULT NULL,
  `id_producto` int NOT NULL,
  `id_empresa` int NOT NULL,
  `id_usuario_analista` int NOT NULL,
  `id_usuario_instructor` int DEFAULT NULL,
  `marca` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lote` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_produccion` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `fecha_recepcion` date NOT NULL DEFAULT (curdate()),
  `fecha_analisis` date NOT NULL DEFAULT (curdate()),
  `analisis_solicitados` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `concepto_aptitud` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_muestra_alimento`),
  KEY `fk_alimentos_ficha` (`id_ficha`),
  KEY `fk_alimentos_producto` (`id_producto`),
  KEY `fk_alimentos_empresa` (`id_empresa`),
  KEY `fk_alimentos_analista` (`id_usuario_analista`),
  KEY `fk_alimentos_instructor` (`id_usuario_instructor`),
  KEY `idx_muestras_alimentos_fecha_producto` (`fecha_analisis` DESC,`id_producto`,`concepto_aptitud`),
  CONSTRAINT `fk_alimentos_analista` FOREIGN KEY (`id_usuario_analista`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_alimentos_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas_clientes` (`id_empresa`) ON DELETE RESTRICT,
  CONSTRAINT `fk_alimentos_ficha` FOREIGN KEY (`id_ficha`) REFERENCES `fichas_formacion` (`id_ficha`) ON DELETE RESTRICT,
  CONSTRAINT `fk_alimentos_instructor` FOREIGN KEY (`id_usuario_instructor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_alimentos_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE RESTRICT,
  CONSTRAINT `chk_alimentos_concepto` CHECK ((`concepto_aptitud` in (_utf8mb4'PENDIENTE',_utf8mb4'APTA',_utf8mb4'NO_APTA'))),
  CONSTRAINT `chk_alimentos_produccion_vencimiento` CHECK (((`fecha_vencimiento` is null) or (`fecha_produccion` is null) or (`fecha_vencimiento` >= `fecha_produccion`))),
  CONSTRAINT `chk_alimentos_recepcion_analisis` CHECK ((`fecha_recepcion` <= `fecha_analisis`))
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.muestras_alimentos: ~1 rows (aproximadamente)
INSERT INTO `muestras_alimentos` (`id_muestra_alimento`, `id_ficha`, `id_producto`, `id_empresa`, `id_usuario_analista`, `id_usuario_instructor`, `marca`, `lote`, `fecha_produccion`, `fecha_vencimiento`, `fecha_recepcion`, `fecha_analisis`, `analisis_solicitados`, `concepto_aptitud`, `observaciones`) VALUES
	(1, 1, 1, 1, 3, 3, 'CEFA', 'LOT-TEST-F3', '2026-11-19', '2026-12-21', '2026-11-21', '2026-11-21', 'Microbiología completa de queso', 'NO_APTA', 'Muestra en cadena de frío a 4°C');

-- Volcando estructura para tabla microstoc_cefa.muestreos_cadena_custodia
CREATE TABLE IF NOT EXISTS `muestreos_cadena_custodia` (
  `id_muestreo` bigint NOT NULL AUTO_INCREMENT,
  `numero_radicacion` bigint NOT NULL DEFAULT '0',
  `id_punto_toma` int NOT NULL,
  `id_usuario_muestreador` int NOT NULL,
  `id_usuario_supervisor` int DEFAULT NULL,
  `id_usuario_aprobador` int DEFAULT NULL,
  `fecha_muestreo` date NOT NULL DEFAULT (curdate()),
  `hora_muestreo` time NOT NULL DEFAULT (curtime()),
  `tipo_muestra` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PUNTUAL',
  `metodo_muestreo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MANUAL',
  `temperatura_ambiente_c` decimal(5,2) NOT NULL,
  `olor_detectado` tinyint(1) NOT NULL DEFAULT '0',
  `aplica_fq` tinyint(1) NOT NULL DEFAULT '1',
  `aplica_mb` tinyint(1) NOT NULL DEFAULT '1',
  `observaciones_campo` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_muestreo`),
  UNIQUE KEY `uq_muestreos_radicacion` (`numero_radicacion`),
  KEY `fk_muestreos_punto` (`id_punto_toma`),
  KEY `fk_muestreos_muestreador` (`id_usuario_muestreador`),
  KEY `fk_muestreos_supervisor` (`id_usuario_supervisor`),
  KEY `fk_muestreos_aprobador` (`id_usuario_aprobador`),
  KEY `idx_muestreos_fecha_punto` (`fecha_muestreo` DESC,`id_punto_toma`),
  CONSTRAINT `fk_muestreos_aprobador` FOREIGN KEY (`id_usuario_aprobador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_muestreos_muestreador` FOREIGN KEY (`id_usuario_muestreador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_muestreos_punto` FOREIGN KEY (`id_punto_toma`) REFERENCES `puntos_toma` (`id_punto_toma`) ON DELETE RESTRICT,
  CONSTRAINT `fk_muestreos_supervisor` FOREIGN KEY (`id_usuario_supervisor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_muestreos_radicacion_pos` CHECK ((`numero_radicacion` > 0)),
  CONSTRAINT `chk_muestreos_recipientes` CHECK (((`aplica_fq` = true) or (`aplica_mb` = true))),
  CONSTRAINT `chk_muestreos_temp_ambiente` CHECK ((`temperatura_ambiente_c` between -(10.00) and 60.00))
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.muestreos_cadena_custodia: ~3 rows (aproximadamente)
INSERT INTO `muestreos_cadena_custodia` (`id_muestreo`, `numero_radicacion`, `id_punto_toma`, `id_usuario_muestreador`, `id_usuario_supervisor`, `id_usuario_aprobador`, `fecha_muestreo`, `hora_muestreo`, `tipo_muestra`, `metodo_muestreo`, `temperatura_ambiente_c`, `olor_detectado`, `aplica_fq`, `aplica_mb`, `observaciones_campo`) VALUES
	(1, 1, 1, 3, NULL, NULL, '2026-11-21', '16:28:50', 'PUNTUAL', 'MANUAL', 26.50, 0, 1, 1, 'Toma matutina en punto de red interna CEFA'),
	(2, 2, 1, 3, NULL, NULL, '2026-11-21', '16:29:47', 'PUNTUAL', 'MANUAL', 26.50, 0, 1, 1, 'Toma matutina en punto de red interna CEFA'),
	(6, 3, 1, 3, NULL, NULL, '2026-11-21', '16:36:41', 'PUNTUAL', 'MANUAL', 25.00, 0, 1, 0, NULL);

-- Volcando estructura para tabla microstoc_cefa.normas_resoluciones
CREATE TABLE IF NOT EXISTS `normas_resoluciones` (
  `id_norma` int NOT NULL AUTO_INCREMENT,
  `numero_nombre_norma` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anio_emision` smallint NOT NULL,
  `vigente` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_norma`),
  UNIQUE KEY `uq_normas_nombre` (`numero_nombre_norma`),
  CONSTRAINT `chk_normas_anio` CHECK ((`anio_emision` between 1900 and 2100))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.normas_resoluciones: ~3 rows (aproximadamente)
INSERT INTO `normas_resoluciones` (`id_norma`, `numero_nombre_norma`, `anio_emision`, `vigente`) VALUES
	(1, 'Resolución 2115 de 2007', 2007, 1),
	(2, 'Resolución 1804 de 1986', 1986, 1),
	(3, 'Resolución 12186 de 1991', 1991, 1);

-- Volcando estructura para tabla microstoc_cefa.parametros_normativos
CREATE TABLE IF NOT EXISTS `parametros_normativos` (
  `id_parametro_normativo` int NOT NULL AUTO_INCREMENT,
  `id_norma` int NOT NULL,
  `id_unidad` int NOT NULL,
  `id_metodo_defecto` int NOT NULL,
  `id_tipo_producto` int DEFAULT NULL,
  `ambito_aplicacion` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_parametro` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_analisis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor_minimo` decimal(12,4) DEFAULT NULL,
  `valor_maximo` decimal(12,4) DEFAULT NULL,
  `valor_referencia_texto` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requiere_evaluacion` tinyint(1) NOT NULL DEFAULT '1',
  `vigente` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_inicio_vigencia` date NOT NULL DEFAULT (curdate()),
  `fecha_fin_vigencia` date DEFAULT NULL,
  `clave_vigente_agua` varchar(160) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if(((`vigente` = 1) and (`ambito_aplicacion` = _utf8mb4'AGUA')),concat(`id_norma`,_utf8mb4'#',`nombre_parametro`),NULL)) VIRTUAL,
  `clave_vigente_alimento` varchar(190) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if(((`vigente` = 1) and (`ambito_aplicacion` = _utf8mb4'ALIMENTO')),concat(`id_norma`,_utf8mb4'#',`id_tipo_producto`,_utf8mb4'#',`nombre_parametro`),NULL)) VIRTUAL,
  PRIMARY KEY (`id_parametro_normativo`),
  UNIQUE KEY `uq_param_normativos_activos_agua` (`clave_vigente_agua`),
  UNIQUE KEY `uq_param_normativos_activos_alimento` (`clave_vigente_alimento`),
  KEY `fk_param_norma` (`id_norma`),
  KEY `fk_param_unidad` (`id_unidad`),
  KEY `fk_param_metodo` (`id_metodo_defecto`),
  KEY `fk_param_tipo_producto` (`id_tipo_producto`),
  KEY `idx_param_normativos_busqueda` (`ambito_aplicacion`,`id_tipo_producto`,`vigente`),
  CONSTRAINT `fk_param_metodo` FOREIGN KEY (`id_metodo_defecto`) REFERENCES `metodos_analisis` (`id_metodo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_param_norma` FOREIGN KEY (`id_norma`) REFERENCES `normas_resoluciones` (`id_norma`) ON DELETE RESTRICT,
  CONSTRAINT `fk_param_tipo_producto` FOREIGN KEY (`id_tipo_producto`) REFERENCES `tipos_producto` (`id_tipo_producto`) ON DELETE RESTRICT,
  CONSTRAINT `fk_param_unidad` FOREIGN KEY (`id_unidad`) REFERENCES `unidades_medida` (`id_unidad`) ON DELETE RESTRICT,
  CONSTRAINT `chk_param_ambito` CHECK ((`ambito_aplicacion` in (_utf8mb4'AGUA',_utf8mb4'ALIMENTO'))),
  CONSTRAINT `chk_param_ambito_tipo_producto` CHECK ((((`ambito_aplicacion` = _utf8mb4'AGUA') and (`id_tipo_producto` is null)) or ((`ambito_aplicacion` = _utf8mb4'ALIMENTO') and (`id_tipo_producto` is not null)))),
  CONSTRAINT `chk_param_limites` CHECK (((`valor_minimo` is null) or (`valor_maximo` is null) or (`valor_minimo` <= `valor_maximo`))),
  CONSTRAINT `chk_param_tipo_analisis` CHECK ((`tipo_analisis` in (_utf8mb4'FISICOQUIMICO',_utf8mb4'MICROBIOLOGICO'))),
  CONSTRAINT `chk_param_vigencia_fechas` CHECK (((`fecha_fin_vigencia` is null) or (`fecha_fin_vigencia` >= `fecha_inicio_vigencia`)))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.parametros_normativos: ~12 rows (aproximadamente)
INSERT INTO `parametros_normativos` (`id_parametro_normativo`, `id_norma`, `id_unidad`, `id_metodo_defecto`, `id_tipo_producto`, `ambito_aplicacion`, `nombre_parametro`, `tipo_analisis`, `valor_minimo`, `valor_maximo`, `valor_referencia_texto`, `requiere_evaluacion`, `vigente`, `fecha_inicio_vigencia`, `fecha_fin_vigencia`) VALUES
	(1, 1, 8, 1, NULL, 'AGUA', 'pH', 'FISICOQUIMICO', 6.5000, 9.0000, '6.5 - 9.0 Unidades de pH', 1, 1, '2026-11-21', NULL),
	(2, 1, 1, 2, NULL, 'AGUA', 'Cloro Residual Libre', 'FISICOQUIMICO', 0.3000, 2.0000, '0.3 - 2.0 mg/L', 1, 1, '2026-11-21', NULL),
	(3, 1, 3, 1, NULL, 'AGUA', 'Color Aparente', 'FISICOQUIMICO', 0.0000, 15.0000, 'Menor o igual a 15 UPC', 1, 1, '2026-11-21', NULL),
	(4, 1, 2, 6, NULL, 'AGUA', 'Temperatura de Muestra', 'FISICOQUIMICO', NULL, NULL, 'Referencia in situ', 1, 1, '2026-11-21', NULL),
	(5, 1, 4, 3, NULL, 'AGUA', 'Coliformes Totales', 'MICROBIOLOGICO', 0.0000, 0.0000, '0 UFC/100 mL', 1, 1, '2026-11-21', NULL),
	(6, 1, 4, 3, NULL, 'AGUA', 'Escherichia coli', 'MICROBIOLOGICO', 0.0000, 0.0000, '0 UFC/100 mL', 1, 1, '2026-11-21', NULL),
	(13, 2, 15, 13, 1, 'ALIMENTO', 'Recuento de Mesófilos Aerobios', 'MICROBIOLOGICO', 0.0000, 100000.0000, '< 100.000 UFC/g', 1, 1, '2026-11-21', NULL),
	(14, 2, 6, 4, 1, 'ALIMENTO', 'Coliformes Totales en Alimentos', 'MICROBIOLOGICO', 0.0000, 100.0000, '< 100 NMP/g', 1, 1, '2026-11-21', NULL),
	(15, 2, 6, 4, 1, 'ALIMENTO', 'Coliformes Fecales en Alimentos', 'MICROBIOLOGICO', 0.0000, 10.0000, '< 10 NMP/g', 1, 1, '2026-11-21', NULL),
	(16, 2, 15, 13, 1, 'ALIMENTO', 'Staphylococcus aureus coagulasa (+)', 'MICROBIOLOGICO', 0.0000, 100.0000, '< 100 UFC/g', 1, 1, '2026-11-21', NULL),
	(17, 2, 16, 14, 1, 'ALIMENTO', 'Salmonella sp.', 'MICROBIOLOGICO', 0.0000, 0.0000, 'Ausencia en 25g', 1, 1, '2026-11-21', NULL),
	(18, 2, 15, 13, 1, 'ALIMENTO', 'Mohos y Levaduras', 'MICROBIOLOGICO', 0.0000, 500.0000, '< 500 UFC/g', 1, 1, '2026-11-21', NULL);

-- Volcando estructura para tabla microstoc_cefa.permisos_rol
CREATE TABLE IF NOT EXISTS `permisos_rol` (
  `id_permiso_rol` int NOT NULL AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `modulo_funcional` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `puede_ver` tinyint(1) NOT NULL DEFAULT '0',
  `puede_crear` tinyint(1) NOT NULL DEFAULT '0',
  `puede_editar` tinyint(1) NOT NULL DEFAULT '0',
  `puede_eliminar` tinyint(1) NOT NULL DEFAULT '0',
  `puede_aprobar_firmar` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_permiso_rol`),
  UNIQUE KEY `uq_permisos_rol_modulo` (`id_rol`,`modulo_funcional`),
  CONSTRAINT `fk_permisos_rol_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON DELETE CASCADE,
  CONSTRAINT `chk_permisos_modulo` CHECK ((`modulo_funcional` in (_utf8mb4'SEGURIDAD',_utf8mb4'INVENTARIO',_utf8mb4'PRESTAMOS',_utf8mb4'MANTENIMIENTOS',_utf8mb4'PARAMETRIZACION',_utf8mb4'CADENA_CUSTODIA',_utf8mb4'REPORTES_AGUA',_utf8mb4'ALIMENTOS',_utf8mb4'SOLICITUDES_EDICION',_utf8mb4'DASHBOARD_DOCUMENTAL')))
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.permisos_rol: ~50 rows (aproximadamente)
INSERT INTO `permisos_rol` (`id_permiso_rol`, `id_rol`, `modulo_funcional`, `puede_ver`, `puede_crear`, `puede_editar`, `puede_eliminar`, `puede_aprobar_firmar`) VALUES
	(1, 1, 'SEGURIDAD', 1, 1, 1, 1, 1),
	(2, 1, 'INVENTARIO', 1, 1, 1, 1, 1),
	(3, 1, 'PRESTAMOS', 1, 1, 1, 1, 1),
	(4, 1, 'MANTENIMIENTOS', 1, 1, 1, 1, 1),
	(5, 1, 'PARAMETRIZACION', 1, 1, 1, 1, 1),
	(6, 1, 'CADENA_CUSTODIA', 1, 1, 1, 1, 1),
	(7, 1, 'REPORTES_AGUA', 1, 1, 1, 1, 1),
	(8, 1, 'ALIMENTOS', 1, 1, 1, 1, 1),
	(9, 1, 'SOLICITUDES_EDICION', 1, 1, 1, 1, 1),
	(10, 1, 'DASHBOARD_DOCUMENTAL', 1, 1, 1, 1, 1),
	(11, 2, 'SEGURIDAD', 0, 0, 0, 0, 0),
	(12, 2, 'INVENTARIO', 1, 0, 0, 0, 0),
	(13, 2, 'PRESTAMOS', 0, 0, 0, 0, 0),
	(14, 2, 'MANTENIMIENTOS', 1, 0, 0, 0, 0),
	(15, 2, 'PARAMETRIZACION', 1, 0, 0, 0, 0),
	(16, 2, 'CADENA_CUSTODIA', 1, 1, 1, 0, 1),
	(17, 2, 'REPORTES_AGUA', 1, 1, 1, 0, 1),
	(18, 2, 'ALIMENTOS', 1, 1, 1, 0, 1),
	(19, 2, 'SOLICITUDES_EDICION', 1, 1, 0, 0, 0),
	(20, 2, 'DASHBOARD_DOCUMENTAL', 1, 1, 0, 0, 0),
	(21, 3, 'SEGURIDAD', 0, 0, 0, 0, 0),
	(22, 3, 'INVENTARIO', 0, 0, 0, 0, 0),
	(23, 3, 'PRESTAMOS', 0, 0, 0, 0, 0),
	(24, 3, 'MANTENIMIENTOS', 0, 0, 0, 0, 0),
	(25, 3, 'PARAMETRIZACION', 1, 0, 0, 0, 0),
	(26, 3, 'CADENA_CUSTODIA', 1, 1, 0, 0, 0),
	(27, 3, 'REPORTES_AGUA', 1, 1, 0, 0, 0),
	(28, 3, 'ALIMENTOS', 1, 1, 0, 0, 0),
	(29, 3, 'SOLICITUDES_EDICION', 1, 1, 0, 0, 0),
	(30, 3, 'DASHBOARD_DOCUMENTAL', 0, 0, 0, 0, 0),
	(31, 4, 'SEGURIDAD', 0, 0, 0, 0, 0),
	(32, 4, 'INVENTARIO', 1, 1, 1, 0, 1),
	(33, 4, 'PRESTAMOS', 1, 1, 1, 0, 1),
	(34, 4, 'MANTENIMIENTOS', 1, 1, 1, 0, 1),
	(35, 4, 'PARAMETRIZACION', 0, 0, 0, 0, 0),
	(36, 4, 'CADENA_CUSTODIA', 0, 0, 0, 0, 0),
	(37, 4, 'REPORTES_AGUA', 0, 0, 0, 0, 0),
	(38, 4, 'ALIMENTOS', 0, 0, 0, 0, 0),
	(39, 4, 'SOLICITUDES_EDICION', 0, 0, 0, 0, 0),
	(40, 4, 'DASHBOARD_DOCUMENTAL', 0, 0, 0, 0, 0),
	(41, 5, 'SEGURIDAD', 0, 0, 0, 0, 0),
	(42, 5, 'INVENTARIO', 1, 0, 0, 0, 0),
	(43, 5, 'PRESTAMOS', 1, 0, 0, 0, 0),
	(44, 5, 'MANTENIMIENTOS', 1, 0, 0, 0, 0),
	(45, 5, 'PARAMETRIZACION', 1, 0, 0, 0, 0),
	(46, 5, 'CADENA_CUSTODIA', 1, 0, 0, 0, 0),
	(47, 5, 'REPORTES_AGUA', 1, 0, 0, 0, 0),
	(48, 5, 'ALIMENTOS', 1, 0, 0, 0, 0),
	(49, 5, 'SOLICITUDES_EDICION', 0, 0, 0, 0, 0),
	(50, 5, 'DASHBOARD_DOCUMENTAL', 1, 0, 0, 0, 0);

-- Volcando estructura para tabla microstoc_cefa.prestamos_equipos
CREATE TABLE IF NOT EXISTS `prestamos_equipos` (
  `id_prestamo` bigint NOT NULL AUTO_INCREMENT,
  `codigo_grupo_prestamo` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_elemento` int NOT NULL,
  `id_usuario_solicitante` int NOT NULL,
  `id_usuario_entrega` int NOT NULL,
  `id_usuario_recibe_devolucion` int DEFAULT NULL,
  `cantidad_prestada` int NOT NULL DEFAULT '1',
  `fecha_hora_prestamo` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_compromiso_devolucion` datetime NOT NULL,
  `fecha_hora_devolucion_real` datetime DEFAULT NULL,
  `estado_fisico_entrega` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado_fisico_devolucion` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion_validacion_entrega` text COLLATE utf8mb4_unicode_ci,
  `observacion_validacion_devolucion` text COLLATE utf8mb4_unicode_ci,
  `estado_prestamo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVO',
  PRIMARY KEY (`id_prestamo`),
  KEY `fk_prestamos_solicitante` (`id_usuario_solicitante`),
  KEY `fk_prestamos_entrega` (`id_usuario_entrega`),
  KEY `fk_prestamos_recibe` (`id_usuario_recibe_devolucion`),
  KEY `idx_prestamos_elemento_estado` (`id_elemento`,`estado_prestamo`),
  KEY `idx_prestamos_vencidos` (`estado_prestamo`,`fecha_compromiso_devolucion`),
  KEY `idx_prestamos_grupo` (`codigo_grupo_prestamo`),
  CONSTRAINT `fk_prestamos_elemento` FOREIGN KEY (`id_elemento`) REFERENCES `elementos_inventario` (`id_elemento`) ON DELETE RESTRICT,
  CONSTRAINT `fk_prestamos_entrega` FOREIGN KEY (`id_usuario_entrega`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_prestamos_recibe` FOREIGN KEY (`id_usuario_recibe_devolucion`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_prestamos_solicitante` FOREIGN KEY (`id_usuario_solicitante`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_prestamos_cantidad` CHECK ((`cantidad_prestada` > 0)),
  CONSTRAINT `chk_prestamos_devolucion_completa` CHECK (((`estado_prestamo` <> _utf8mb4'DEVUELTO') or ((`fecha_hora_devolucion_real` is not null) and (`estado_fisico_devolucion` is not null) and (`id_usuario_recibe_devolucion` is not null)))),
  CONSTRAINT `chk_prestamos_estado` CHECK ((`estado_prestamo` in (_utf8mb4'ACTIVO',_utf8mb4'DEVUELTO',_utf8mb4'VENCIDO'))),
  CONSTRAINT `chk_prestamos_estado_fisico_devolucion` CHECK (((`estado_fisico_devolucion` is null) or (`estado_fisico_devolucion` in (_utf8mb4'BUENO',_utf8mb4'REGULAR',_utf8mb4'MALO')))),
  CONSTRAINT `chk_prestamos_estado_fisico_entrega` CHECK ((`estado_fisico_entrega` in (_utf8mb4'BUENO',_utf8mb4'REGULAR',_utf8mb4'MALO'))),
  CONSTRAINT `chk_prestamos_fechas` CHECK (((`fecha_compromiso_devolucion` >= `fecha_hora_prestamo`) and ((`fecha_hora_devolucion_real` is null) or (`fecha_hora_devolucion_real` >= `fecha_hora_prestamo`))))
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.prestamos_equipos: ~4 rows (aproximadamente)
INSERT INTO `prestamos_equipos` (`id_prestamo`, `codigo_grupo_prestamo`, `id_elemento`, `id_usuario_solicitante`, `id_usuario_entrega`, `id_usuario_recibe_devolucion`, `cantidad_prestada`, `fecha_hora_prestamo`, `fecha_compromiso_devolucion`, `fecha_hora_devolucion_real`, `estado_fisico_entrega`, `estado_fisico_devolucion`, `observacion_validacion_entrega`, `observacion_validacion_devolucion`, `estado_prestamo`) VALUES
	(2, '6F2931BCC3F24CBF', 2, 3, 1, NULL, 5, '2026-11-21 16:12:20', '2026-11-21 23:12:20', NULL, 'BUENO', NULL, '5 unidades limpias', NULL, 'ACTIVO'),
	(3, '8413B106F259733F', 3, 3, 1, 1, 1, '2026-11-19 16:14:32', '2026-11-21 15:14:32', '2026-11-21 16:14:32', 'BUENO', 'BUENO', 'Entregado en perfecto estado', 'Equipo retorna limpio y calibrado', 'DEVUELTO'),
	(4, '8413B106F259733F', 4, 3, 1, NULL, 5, '2026-11-21 16:14:32', '2026-11-21 23:14:32', NULL, 'BUENO', NULL, '5 unidades limpias', NULL, 'ACTIVO'),
	(5, '0FD5C3379691E465', 8, 1, 1, NULL, 1, '2026-11-21 16:44:23', '2026-11-22 01:44:23', NULL, 'BUENO', NULL, 'Ensayos de campo', NULL, 'ACTIVO');

-- Volcando estructura para tabla microstoc_cefa.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id_producto` int NOT NULL AUTO_INCREMENT,
  `id_tipo_producto` int NOT NULL,
  `nombre_producto` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_producto`),
  UNIQUE KEY `uq_productos_nombre` (`nombre_producto`),
  KEY `idx_productos_tipo` (`id_tipo_producto`),
  CONSTRAINT `fk_productos_tipo` FOREIGN KEY (`id_tipo_producto`) REFERENCES `tipos_producto` (`id_tipo_producto`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.productos: ~3 rows (aproximadamente)
INSERT INTO `productos` (`id_producto`, `id_tipo_producto`, `nombre_producto`, `activo`) VALUES
	(1, 1, 'Kumis CEFA', 1),
	(2, 1, 'Yogur de Café', 1),
	(3, 1, 'Queso Doble Crema', 1);

-- Volcando estructura para tabla microstoc_cefa.programas_formacion
CREATE TABLE IF NOT EXISTS `programas_formacion` (
  `id_programa` int NOT NULL AUTO_INCREMENT,
  `nombre_programa` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_programa`),
  UNIQUE KEY `uq_programas_nombre` (`nombre_programa`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.programas_formacion: ~3 rows (aproximadamente)
INSERT INTO `programas_formacion` (`id_programa`, `nombre_programa`, `activo`) VALUES
	(1, 'Tecnología en Procesamiento de Alimentos', 1),
	(2, 'Técnico en Panadería', 1),
	(3, 'Técnico en Chocolatería', 1);

-- Volcando estructura para tabla microstoc_cefa.puntos_toma
CREATE TABLE IF NOT EXISTS `puntos_toma` (
  `id_punto_toma` int NOT NULL AUTO_INCREMENT,
  `id_fuente_toma` int NOT NULL,
  `nombre_punto` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requiere_oxigeno_disuelto` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_punto_toma`),
  UNIQUE KEY `uq_puntos_fuente_nombre` (`id_fuente_toma`,`nombre_punto`),
  KEY `idx_puntos_fuente` (`id_fuente_toma`),
  CONSTRAINT `fk_puntos_fuente` FOREIGN KEY (`id_fuente_toma`) REFERENCES `fuentes_toma` (`id_fuente_toma`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.puntos_toma: ~5 rows (aproximadamente)
INSERT INTO `puntos_toma` (`id_punto_toma`, `id_fuente_toma`, `nombre_punto`, `requiere_oxigeno_disuelto`, `activo`) VALUES
	(1, 1, 'Aljibe (Captación Cruda)', 0, 1),
	(2, 1, 'Cocina General', 0, 1),
	(3, 1, 'PTAT (Planta de Tratamiento)', 0, 1),
	(4, 1, 'Panadería CEFA', 0, 1),
	(5, 1, 'Geomembranas (Piscicultura)', 1, 1);

-- Volcando estructura para tabla microstoc_cefa.reportes_agua
CREATE TABLE IF NOT EXISTS `reportes_agua` (
  `id_reporte_agua` bigint NOT NULL AUTO_INCREMENT,
  `id_muestreo` bigint NOT NULL,
  `id_empresa` int NOT NULL,
  `id_usuario_ing_quimico` int DEFAULT NULL,
  `id_usuario_microbiologo` int DEFAULT NULL,
  `fecha_analisis` date NOT NULL DEFAULT (curdate()),
  `fecha_reporte` date NOT NULL DEFAULT (curdate()),
  `incluye_fisicoquimico` tinyint(1) NOT NULL DEFAULT '1',
  `incluye_microbiologico` tinyint(1) NOT NULL DEFAULT '0',
  `concepto_aptitud` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `observaciones_fisicoquimico` text COLLATE utf8mb4_unicode_ci,
  `observaciones_microbiologico` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_reporte_agua`),
  UNIQUE KEY `uq_reportes_agua_muestreo` (`id_muestreo`),
  KEY `fk_reportes_agua_empresa` (`id_empresa`),
  KEY `fk_reportes_agua_ing_quimico` (`id_usuario_ing_quimico`),
  KEY `fk_reportes_agua_microbiologo` (`id_usuario_microbiologo`),
  KEY `idx_reportes_agua_fecha_concepto` (`fecha_reporte` DESC,`concepto_aptitud`),
  CONSTRAINT `fk_reportes_agua_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas_clientes` (`id_empresa`) ON DELETE RESTRICT,
  CONSTRAINT `fk_reportes_agua_ing_quimico` FOREIGN KEY (`id_usuario_ing_quimico`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_reportes_agua_microbiologo` FOREIGN KEY (`id_usuario_microbiologo`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_reportes_agua_muestreo` FOREIGN KEY (`id_muestreo`) REFERENCES `muestreos_cadena_custodia` (`id_muestreo`) ON DELETE RESTRICT,
  CONSTRAINT `chk_reportes_agua_concepto` CHECK ((`concepto_aptitud` in (_utf8mb4'PENDIENTE',_utf8mb4'APTA',_utf8mb4'NO_APTA'))),
  CONSTRAINT `chk_reportes_agua_fechas` CHECK ((`fecha_reporte` >= `fecha_analisis`)),
  CONSTRAINT `chk_reportes_agua_secciones` CHECK (((`incluye_fisicoquimico` = true) or (`incluye_microbiologico` = true)))
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.reportes_agua: ~2 rows (aproximadamente)
INSERT INTO `reportes_agua` (`id_reporte_agua`, `id_muestreo`, `id_empresa`, `id_usuario_ing_quimico`, `id_usuario_microbiologo`, `fecha_analisis`, `fecha_reporte`, `incluye_fisicoquimico`, `incluye_microbiologico`, `concepto_aptitud`, `observaciones_fisicoquimico`, `observaciones_microbiologico`) VALUES
	(1, 2, 1, 3, 3, '2026-11-21', '2026-11-21', 1, 1, 'NO_APTA', 'Fisicoquímicos in situ dentro de norma Res. 2115/2007', 'Presencia de Coliformes y E. coli detectada'),
	(5, 6, 1, 3, NULL, '2026-11-21', '2026-11-21', 1, 0, 'APTA', NULL, NULL);

-- Volcando estructura para tabla microstoc_cefa.resultados_agua
CREATE TABLE IF NOT EXISTS `resultados_agua` (
  `id_resultado_agua` bigint NOT NULL AUTO_INCREMENT,
  `id_muestreo` bigint NOT NULL,
  `id_parametro_normativo` int NOT NULL,
  `id_metodo` int NOT NULL,
  `id_usuario_registro` int NOT NULL,
  `etapa_captura` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resultado_numerico` decimal(12,4) NOT NULL,
  `resultado_texto` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cumple_norma` tinyint(1) DEFAULT NULL,
  `fecha_hora_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_resultado_agua`),
  UNIQUE KEY `uq_resultados_agua_parametro` (`id_muestreo`,`id_parametro_normativo`),
  KEY `fk_res_agua_parametro` (`id_parametro_normativo`),
  KEY `fk_res_agua_metodo` (`id_metodo`),
  KEY `fk_res_agua_usuario` (`id_usuario_registro`),
  KEY `idx_resultados_agua_muestreo_etapa` (`id_muestreo`,`etapa_captura`),
  CONSTRAINT `fk_res_agua_metodo` FOREIGN KEY (`id_metodo`) REFERENCES `metodos_analisis` (`id_metodo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_agua_muestreo` FOREIGN KEY (`id_muestreo`) REFERENCES `muestreos_cadena_custodia` (`id_muestreo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_agua_parametro` FOREIGN KEY (`id_parametro_normativo`) REFERENCES `parametros_normativos` (`id_parametro_normativo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_agua_usuario` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_res_agua_etapa` CHECK ((`etapa_captura` in (_utf8mb4'IN_SITU',_utf8mb4'LABORATORIO_48H')))
) ENGINE=InnoDB AUTO_INCREMENT=266 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.resultados_agua: ~9 rows (aproximadamente)
INSERT INTO `resultados_agua` (`id_resultado_agua`, `id_muestreo`, `id_parametro_normativo`, `id_metodo`, `id_usuario_registro`, `etapa_captura`, `resultado_numerico`, `resultado_texto`, `cumple_norma`, `fecha_hora_registro`) VALUES
	(1, 1, 2, 1, 3, 'IN_SITU', 1.2000, '1.2', 1, '2026-11-21 16:28:50'),
	(2, 1, 1, 1, 3, 'IN_SITU', 7.4000, '7.4', 1, '2026-11-21 16:28:50'),
	(3, 1, 3, 1, 3, 'IN_SITU', 5.0000, '5', 1, '2026-11-21 16:28:50'),
	(4, 2, 2, 1, 3, 'IN_SITU', 1.2000, '1.2', 1, '2026-11-21 16:29:47'),
	(5, 2, 1, 1, 3, 'IN_SITU', 7.4000, '7.4', 1, '2026-11-21 16:29:47'),
	(6, 2, 3, 1, 3, 'IN_SITU', 5.0000, '5', 1, '2026-11-21 16:29:47'),
	(7, 2, 5, 3, 3, 'LABORATORIO_48H', 12.0000, '12', 0, '2026-11-21 16:29:47'),
	(8, 2, 6, 3, 3, 'LABORATORIO_48H', 2.0000, '2', 0, '2026-11-21 16:29:47'),
	(32, 6, 1, 1, 3, 'IN_SITU', 7.2000, '7.20', 1, '2026-11-21 16:36:41');

-- Volcando estructura para tabla microstoc_cefa.resultados_alimentos
CREATE TABLE IF NOT EXISTS `resultados_alimentos` (
  `id_resultado_alimento` bigint NOT NULL AUTO_INCREMENT,
  `id_muestra_alimento` bigint NOT NULL,
  `id_parametro_normativo` int NOT NULL,
  `id_metodo` int NOT NULL,
  `id_usuario_registro` int NOT NULL,
  `resultado_numerico` decimal(12,4) DEFAULT NULL,
  `resultado_texto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cumple_norma` tinyint(1) NOT NULL,
  `fecha_hora_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_resultado_alimento`),
  UNIQUE KEY `uq_resultados_alimentos_parametro` (`id_muestra_alimento`,`id_parametro_normativo`),
  KEY `fk_res_alimentos_parametro` (`id_parametro_normativo`),
  KEY `fk_res_alimentos_metodo` (`id_metodo`),
  KEY `fk_res_alimentos_usuario` (`id_usuario_registro`),
  KEY `idx_resultados_alimentos_muestra` (`id_muestra_alimento`),
  CONSTRAINT `fk_res_alimentos_metodo` FOREIGN KEY (`id_metodo`) REFERENCES `metodos_analisis` (`id_metodo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_alimentos_muestra` FOREIGN KEY (`id_muestra_alimento`) REFERENCES `muestras_alimentos` (`id_muestra_alimento`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_alimentos_parametro` FOREIGN KEY (`id_parametro_normativo`) REFERENCES `parametros_normativos` (`id_parametro_normativo`) ON DELETE RESTRICT,
  CONSTRAINT `fk_res_alimentos_usuario` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.resultados_alimentos: ~1 rows (aproximadamente)
INSERT INTO `resultados_alimentos` (`id_resultado_alimento`, `id_muestra_alimento`, `id_parametro_normativo`, `id_metodo`, `id_usuario_registro`, `resultado_numerico`, `resultado_texto`, `cumple_norma`, `fecha_hora_registro`) VALUES
	(1, 1, 1, 5, 3, 1000.0000, '1000 UFC/g', 0, '2026-11-21 16:29:47');

-- Volcando estructura para tabla microstoc_cefa.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `uq_roles_nombre` (`nombre_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.roles: ~5 rows (aproximadamente)
INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`, `activo`) VALUES
	(1, 'Administrador', 'Instructora Líder / Acceso administrativo total y aprobación de ediciones', 1),
	(2, 'Profesional Firmante', 'Ing. Químico / Microbiólogo Industrial / Emisión de conceptos y firmas técnicas', 1),
	(3, 'Analista de Laboratorio', 'Muestreador / Aprendices, pasantes, monitores y Sena Empresa', 1),
	(4, 'Gestor de Inventario', 'Encargado de inventario, equipos, préstamos y mantenimientos (segregación ética)', 1),
	(5, 'Auditor Externo', 'Consulta en modo solo lectura para inspecciones', 1);

-- Volcando estructura para tabla microstoc_cefa.solicitudes_edicion_resultados
CREATE TABLE IF NOT EXISTS `solicitudes_edicion_resultados` (
  `id_solicitud_edicion` bigint NOT NULL AUTO_INCREMENT,
  `tipo_registro` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_resultado_agua` bigint DEFAULT NULL,
  `id_resultado_alimento` bigint DEFAULT NULL,
  `id_usuario_solicitante` int NOT NULL,
  `id_usuario_autorizador` int DEFAULT NULL,
  `valor_anterior` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor_nuevo_propuesto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `motivo_solicitud` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado_solicitud` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_resolucion` datetime DEFAULT NULL,
  `observacion_autorizador` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_solicitud_edicion`),
  KEY `fk_solicitud_res_agua` (`id_resultado_agua`),
  KEY `fk_solicitud_res_alimento` (`id_resultado_alimento`),
  KEY `fk_solicitud_solicitante` (`id_usuario_solicitante`),
  KEY `fk_solicitud_autorizador` (`id_usuario_autorizador`),
  KEY `idx_solicitudes_pendientes` (`estado_solicitud`,`fecha_solicitud` DESC),
  CONSTRAINT `fk_solicitud_autorizador` FOREIGN KEY (`id_usuario_autorizador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `fk_solicitud_res_agua` FOREIGN KEY (`id_resultado_agua`) REFERENCES `resultados_agua` (`id_resultado_agua`) ON DELETE RESTRICT,
  CONSTRAINT `fk_solicitud_res_alimento` FOREIGN KEY (`id_resultado_alimento`) REFERENCES `resultados_alimentos` (`id_resultado_alimento`) ON DELETE RESTRICT,
  CONSTRAINT `fk_solicitud_solicitante` FOREIGN KEY (`id_usuario_solicitante`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_solicitud_arco_exclusivo` CHECK ((((`tipo_registro` = _utf8mb4'AGUA') and (`id_resultado_agua` is not null) and (`id_resultado_alimento` is null)) or ((`tipo_registro` = _utf8mb4'ALIMENTO') and (`id_resultado_alimento` is not null) and (`id_resultado_agua` is null)))),
  CONSTRAINT `chk_solicitud_estado` CHECK ((`estado_solicitud` in (_utf8mb4'PENDIENTE',_utf8mb4'APROBADA',_utf8mb4'RECHAZADA'))),
  CONSTRAINT `chk_solicitud_fechas` CHECK (((`fecha_resolucion` is null) or (`fecha_resolucion` >= `fecha_solicitud`))),
  CONSTRAINT `chk_solicitud_resolucion_obligatoria` CHECK (((`estado_solicitud` = _utf8mb4'PENDIENTE') or ((`id_usuario_autorizador` is not null) and (`fecha_resolucion` is not null)))),
  CONSTRAINT `chk_solicitud_tipo` CHECK ((`tipo_registro` in (_utf8mb4'AGUA',_utf8mb4'ALIMENTO')))
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.solicitudes_edicion_resultados: ~2 rows (aproximadamente)
INSERT INTO `solicitudes_edicion_resultados` (`id_solicitud_edicion`, `tipo_registro`, `id_resultado_agua`, `id_resultado_alimento`, `id_usuario_solicitante`, `id_usuario_autorizador`, `valor_anterior`, `valor_nuevo_propuesto`, `motivo_solicitud`, `estado_solicitud`, `fecha_solicitud`, `fecha_resolucion`, `observacion_autorizador`) VALUES
	(1, 'AGUA', 32, NULL, 3, 1, '5', '7.20', 'Error tipográfico al digitar lectura de bitácora física (era 7.20 y se digitó 5.0)', 'APROBADA', '2026-11-21 16:36:41', '2026-11-21 16:36:41', 'Verificado en bitácora de campo. Corrección autorizada.'),
	(2, 'AGUA', 32, NULL, 3, 1, '7.20', '8.80', 'Ajuste secundario no fundamentado', 'RECHAZADA', '2026-11-21 16:36:41', '2026-11-21 16:36:41', 'No se justifica el cambio. Se rechaza.');

-- Volcando estructura para tabla microstoc_cefa.tipos_producto
CREATE TABLE IF NOT EXISTS `tipos_producto` (
  `id_tipo_producto` int NOT NULL AUTO_INCREMENT,
  `nombre_tipo_producto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_tipo_producto`),
  UNIQUE KEY `uq_tipos_producto_nombre` (`nombre_tipo_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.tipos_producto: ~3 rows (aproximadamente)
INSERT INTO `tipos_producto` (`id_tipo_producto`, `nombre_tipo_producto`, `activo`) VALUES
	(1, 'Derivados Lácteos', 1),
	(2, 'Derivados Cárnicos', 1),
	(3, 'Productos de Panificación y Repostería', 1);

-- Volcando estructura para tabla microstoc_cefa.trazabilidad_equipos
CREATE TABLE IF NOT EXISTS `trazabilidad_equipos` (
  `id_trazabilidad` bigint NOT NULL AUTO_INCREMENT,
  `id_elemento` int NOT NULL,
  `id_usuario_ejecutor` int NOT NULL,
  `tipo_operacion` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_hora_operacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `cantidad_afectada` int NOT NULL DEFAULT '1',
  `estado_fisico_registrado` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_detalle` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notificacion_enviada` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_trazabilidad`),
  KEY `fk_trazabilidad_usuario` (`id_usuario_ejecutor`),
  KEY `idx_trazabilidad_elemento_fecha` (`id_elemento`,`fecha_hora_operacion` DESC),
  CONSTRAINT `fk_trazabilidad_elemento` FOREIGN KEY (`id_elemento`) REFERENCES `elementos_inventario` (`id_elemento`) ON DELETE RESTRICT,
  CONSTRAINT `fk_trazabilidad_usuario` FOREIGN KEY (`id_usuario_ejecutor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT,
  CONSTRAINT `chk_trazabilidad_cantidad` CHECK ((`cantidad_afectada` >= 0)),
  CONSTRAINT `chk_trazabilidad_estado_fisico` CHECK (((`estado_fisico_registrado` is null) or (`estado_fisico_registrado` in (_utf8mb4'BUENO',_utf8mb4'REGULAR',_utf8mb4'MALO')))),
  CONSTRAINT `chk_trazabilidad_operacion` CHECK ((`tipo_operacion` in (_utf8mb4'ALTA',_utf8mb4'MODIFICACION',_utf8mb4'PRESTAMO',_utf8mb4'DEVOLUCION',_utf8mb4'VALIDACION_FISICA',_utf8mb4'MANTENIMIENTO',_utf8mb4'BAJA')))
) ENGINE=InnoDB AUTO_INCREMENT=168 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.trazabilidad_equipos: ~15 rows (aproximadamente)
INSERT INTO `trazabilidad_equipos` (`id_trazabilidad`, `id_elemento`, `id_usuario_ejecutor`, `tipo_operacion`, `fecha_hora_operacion`, `cantidad_afectada`, `estado_fisico_registrado`, `motivo_detalle`, `notificacion_enviada`) VALUES
	(2, 2, 1, 'ALTA', '2026-11-21 16:12:20', 20, 'BUENO', 'Alta de elemento en inventario. Categoría: VIDRIERIA. Cantidad: 20. Estado inicial: BUENO.', 0),
	(4, 2, 1, 'PRESTAMO', '2026-11-21 16:12:20', 5, 'BUENO', 'Préstamo de 5 unidad(es). Solicitante ID: 3. Estado de entrega: BUENO. Límite: 2026-11-21 23:12:20. Novedad entrega: 5 unidades limpias', 0),
	(5, 3, 1, 'ALTA', '2026-11-21 16:14:32', 1, 'BUENO', 'Alta de elemento en inventario. Categoría: EQUIPO_DEVOLUTIVO. Cantidad: 1. Estado inicial: BUENO. Placa SENA: 9210-TEST-001.', 0),
	(6, 4, 1, 'ALTA', '2026-11-21 16:14:32', 20, 'BUENO', 'Alta de elemento en inventario. Categoría: VIDRIERIA. Cantidad: 20. Estado inicial: BUENO.', 0),
	(7, 3, 1, 'PRESTAMO', '2026-11-21 16:14:32', 1, 'BUENO', 'Préstamo de 1 unidad(es). Solicitante ID: 3. Estado de entrega: BUENO. Límite: 2026-11-21 23:14:32. Novedad entrega: Entregado en perfecto estado', 0),
	(8, 4, 1, 'PRESTAMO', '2026-11-21 16:14:32', 5, 'BUENO', 'Préstamo de 5 unidad(es). Solicitante ID: 3. Estado de entrega: BUENO. Límite: 2026-11-21 23:14:32. Novedad entrega: 5 unidades limpias', 0),
	(9, 3, 1, 'DEVOLUCION', '2026-11-21 16:14:32', 1, 'BUENO', 'Devolución registrada por 1. Cantidad devuelta: 1. Estado entrega: BUENO → Estado devolución: BUENO. Observación de recepción: Equipo retorna limpio y calibrado [ALERTA: Devolución tardía fuera del plazo establecido].', 0),
	(10, 3, 1, 'MANTENIMIENTO', '2026-11-21 16:14:32', 1, NULL, 'Programación de mantenimiento CALIBRACION para la fecha 2026-11-20. Responsable: Metrología del Huila S.A.S..', 0),
	(11, 3, 1, 'MANTENIMIENTO', '2026-11-21 16:14:32', 1, 'BUENO', 'Cierre y cumplimiento de mantenimiento CALIBRACION. Fecha real: 2026-11-21. Obs: Calibración completada satisfactoriamente con certificado No. 2026-CAL-089. Alerta desactivada.', 0),
	(12, 3, 1, 'BAJA', '2026-11-21 16:14:32', 0, 'MALO', 'Baja definitiva del elemento por: Equipo destinado a prácticas de desarme por actualización tecnológica', 0),
	(13, 5, 1, 'ALTA', '2026-11-21 16:40:52', 1, 'BUENO', 'Alta de elemento en inventario. Categoría: EQUIPO_DEVOLUTIVO. Cantidad: 1. Estado inicial: BUENO. Placa SENA: SENA-TEST-7252.', 0),
	(14, 6, 1, 'ALTA', '2026-11-21 16:42:13', 1, 'BUENO', 'Alta de elemento en inventario. Categoría: EQUIPO_DEVOLUTIVO. Cantidad: 1. Estado inicial: BUENO. Placa SENA: SENA-TEST-7333.', 0),
	(15, 7, 1, 'ALTA', '2026-11-21 16:42:56', 1, 'BUENO', 'Alta de elemento en inventario. Categoría: EQUIPO_DEVOLUTIVO. Cantidad: 1. Estado inicial: BUENO. Placa SENA: SENA-TEST-7376.', 0),
	(16, 8, 1, 'ALTA', '2026-11-21 16:44:23', 1, 'BUENO', 'Alta de elemento en inventario. Categoría: EQUIPO_DEVOLUTIVO. Cantidad: 1. Estado inicial: BUENO. Placa SENA: SENA-TEST-7463.', 0),
	(17, 8, 1, 'PRESTAMO', '2026-11-21 16:44:23', 1, 'BUENO', 'Préstamo de 1 unidad(es). Solicitante ID: 1. Estado de entrega: BUENO. Límite: 2026-11-22 01:44:23. Novedad entrega: Ensayos de campo', 0);

-- Volcando estructura para tabla microstoc_cefa.unidades_medida
CREATE TABLE IF NOT EXISTS `unidades_medida` (
  `id_unidad` int NOT NULL AUTO_INCREMENT,
  `simbolo_unidad` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_unidad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_unidad`),
  UNIQUE KEY `uq_unidades_simbolo` (`simbolo_unidad`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.unidades_medida: ~8 rows (aproximadamente)
INSERT INTO `unidades_medida` (`id_unidad`, `simbolo_unidad`, `nombre_unidad`) VALUES
	(1, 'mg/L', 'Miligramos por Litro'),
	(2, '°C', 'Grados Celsius'),
	(3, 'UPC', 'Unidades de Platino Cobalto'),
	(4, 'UFC/100 mL', 'Unidades Formadoras de Colonias por 100 mL'),
	(5, 'NMP/100 mL', 'Número Más Probable por 100 mL'),
	(6, 'NMP/g', 'Número Más Probable por gramo'),
	(7, 'µS/cm', 'MicroSiemens por centímetro'),
	(8, 'Unidades pH', 'Escala de pH'),
	(15, 'UFC/g', 'Unidades Formadoras de Colonias por gramo'),
	(16, 'Ausencia/25g', 'Detección en 25 gramos');

-- Volcando estructura para tabla microstoc_cefa.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `nombre_completo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `documento_identidad` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo_electronico` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contrasena_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `titulo_cargo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_inicio_periodo` date NOT NULL DEFAULT (curdate()),
  `fecha_fin_periodo` date DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uq_usuarios_documento` (`documento_identidad`),
  UNIQUE KEY `uq_usuarios_correo` (`correo_electronico`),
  KEY `idx_usuarios_rol_activo` (`id_rol`,`activo`),
  CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON DELETE RESTRICT,
  CONSTRAINT `chk_usuarios_periodo` CHECK (((`fecha_fin_periodo` is null) or (`fecha_fin_periodo` >= `fecha_inicio_periodo`)))
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla microstoc_cefa.usuarios: ~5 rows (aproximadamente)
INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre_completo`, `documento_identidad`, `correo_electronico`, `contrasena_hash`, `titulo_cargo`, `activo`, `fecha_inicio_periodo`, `fecha_fin_periodo`, `creado_en`) VALUES
	(1, 1, 'María Goretti Ramírez', '1000000001', 'admin@sena.edu.co', '$2y$12$a9./gvtQAronUYvVIpIKMufPLoLNxuWARmUU1dzCD/jlIraZAyCQ.', 'Instructora Líder / Administradora', 1, '2026-11-21', NULL, '2026-11-21 15:50:27'),
	(2, 2, 'Carlos Andrés Morales', '1000000002', 'firmante@sena.edu.co', '$2y$12$TWTHc2hDeppdGG/T7hJg0O.9ymqQ/CZeRV8JestphTHvww4F0twya', 'Ing. Químico / Profesional Firmante', 1, '2026-11-21', NULL, '2026-11-21 15:50:27'),
	(3, 3, 'Laura Valentina Pérez', '1000000003', 'analista@sena.edu.co', '$2y$12$TWTHc2hDeppdGG/T7hJg0O.9ymqQ/CZeRV8JestphTHvww4F0twya', 'Aprendiz Sena Empresa / Analista Muestreador', 1, '2026-11-21', NULL, '2026-11-21 15:50:27'),
	(4, 4, 'Jorge Eliécer Castro', '1000000004', 'inventario@sena.edu.co', '$2y$12$TWTHc2hDeppdGG/T7hJg0O.9ymqQ/CZeRV8JestphTHvww4F0twya', 'Gestor de Inventario de Laboratorios', 1, '2026-11-21', NULL, '2026-11-21 15:50:27'),
	(5, 5, 'Auditor Externo Invima', '1000000005', 'auditor@sena.edu.co', '$2y$12$TWTHc2hDeppdGG/T7hJg0O.9ymqQ/CZeRV8JestphTHvww4F0twya', 'Auditor de Inspección y Vigilancia', 1, '2026-11-21', NULL, '2026-11-21 15:50:27');

-- Volcando estructura para disparador microstoc_cefa.trg_muestreos_radicacion_bi
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_muestreos_radicacion_bi` BEFORE INSERT ON `muestreos_cadena_custodia` FOR EACH ROW BEGIN
    DECLARE v_siguiente_radicacion BIGINT;
    IF NEW.numero_radicacion IS NULL OR NEW.numero_radicacion <= 0 THEN
        SELECT COALESCE(MAX(numero_radicacion), 0) + 1
          INTO v_siguiente_radicacion
          FROM muestreos_cadena_custodia;
        SET NEW.numero_radicacion = v_siguiente_radicacion;
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
