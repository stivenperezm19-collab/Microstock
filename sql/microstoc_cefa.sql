-- ============================================================================
-- SISTEMA INTEGRAL DE GESTIÓN DE LABORATORIO CEFA (MICROSTOC)
-- Base de Datos Relacional Normalizada (3FN) - 26 Tablas (Exclusivamente 1:1 y 1:N)
-- Motor objetivo: MySQL 8.0.13+ (InnoDB / utf8mb4) - Validado para MySQL 8.0.30
-- ============================================================================

DROP DATABASE IF EXISTS microstoc_cefa;

CREATE DATABASE microstoc_cefa
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE microstoc_cefa;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- DOMINIO 1: SEGURIDAD Y CONTROL DE ACCESO
-- ============================================================================

CREATE TABLE roles (
    id_rol      INT          NOT NULL AUTO_INCREMENT,
    nombre_rol  VARCHAR(60)  NOT NULL,
    descripcion VARCHAR(255) NULL,
    activo      BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_rol),
    CONSTRAINT uq_roles_nombre UNIQUE (nombre_rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permisos_rol (
    id_permiso_rol       INT         NOT NULL AUTO_INCREMENT,
    id_rol               INT         NOT NULL,
    modulo_funcional     VARCHAR(40) NOT NULL,
    puede_ver            BOOLEAN     NOT NULL DEFAULT FALSE,
    puede_crear          BOOLEAN     NOT NULL DEFAULT FALSE,
    puede_editar         BOOLEAN     NOT NULL DEFAULT FALSE,
    puede_eliminar       BOOLEAN     NOT NULL DEFAULT FALSE,
    puede_aprobar_firmar BOOLEAN     NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id_permiso_rol),
    CONSTRAINT fk_permisos_rol_roles
        FOREIGN KEY (id_rol) REFERENCES roles (id_rol) ON DELETE CASCADE,
    CONSTRAINT uq_permisos_rol_modulo
        UNIQUE (id_rol, modulo_funcional),
    CONSTRAINT chk_permisos_modulo
        CHECK (modulo_funcional IN (
            'SEGURIDAD',
            'INVENTARIO',
            'PRESTAMOS',
            'MANTENIMIENTOS',
            'PARAMETRIZACION',
            'CADENA_CUSTODIA',
            'REPORTES_AGUA',
            'ALIMENTOS',
            'SOLICITUDES_EDICION',
            'DASHBOARD_DOCUMENTAL'
        ))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
    id_usuario           INT          NOT NULL AUTO_INCREMENT,
    id_rol               INT          NOT NULL,
    nombre_completo      VARCHAR(150) NOT NULL,
    documento_identidad  VARCHAR(30)  NOT NULL,
    correo_electronico   VARCHAR(150) NOT NULL,
    contrasena_hash      VARCHAR(255) NOT NULL,
    titulo_cargo         VARCHAR(100) NULL,
    activo               BOOLEAN      NOT NULL DEFAULT TRUE,
    fecha_inicio_periodo DATE         NOT NULL DEFAULT (CURRENT_DATE),
    fecha_fin_periodo    DATE         NULL,
    creado_en            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario),
    CONSTRAINT fk_usuarios_roles
        FOREIGN KEY (id_rol) REFERENCES roles (id_rol) ON DELETE RESTRICT,
    CONSTRAINT uq_usuarios_documento UNIQUE (documento_identidad),
    CONSTRAINT uq_usuarios_correo    UNIQUE (correo_electronico),
    CONSTRAINT chk_usuarios_periodo
        CHECK (fecha_fin_periodo IS NULL OR fecha_fin_periodo >= fecha_inicio_periodo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DOMINIO 2: INVENTARIO MULTI-LABORATORIO, QR, PRÉSTAMOS, MANTENIMIENTO Y TRAZABILIDAD
-- ============================================================================

CREATE TABLE laboratorios (
    id_laboratorio         INT          NOT NULL AUTO_INCREMENT,
    nombre_laboratorio     VARCHAR(120) NOT NULL,
    descripcion_ambiente   VARCHAR(255) NULL,
    id_usuario_responsable INT          NOT NULL,
    activo                 BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_laboratorio),
    CONSTRAINT fk_laboratorios_responsable
        FOREIGN KEY (id_usuario_responsable) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT uq_laboratorios_nombre UNIQUE (nombre_laboratorio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE elementos_inventario (
    id_elemento          INT          NOT NULL AUTO_INCREMENT,
    id_laboratorio       INT          NOT NULL,
    codigo_placa_sena    VARCHAR(60)  NULL,
    codigo_qr            VARCHAR(120) NOT NULL,
    nombre_elemento      VARCHAR(150) NOT NULL,
    categoria_elemento   VARCHAR(30)  NOT NULL,
    cantidad_total       INT          NOT NULL DEFAULT 1,
    cantidad_disponible  INT          NOT NULL DEFAULT 1,
    estado_fisico_actual VARCHAR(15)  NOT NULL DEFAULT 'BUENO',
    estado_operativo     VARCHAR(25)  NOT NULL DEFAULT 'DISPONIBLE',
    activo               BOOLEAN      NOT NULL DEFAULT TRUE,
    observaciones        TEXT         NULL,
    creado_en            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_elemento),
    CONSTRAINT fk_elementos_laboratorio
        FOREIGN KEY (id_laboratorio) REFERENCES laboratorios (id_laboratorio) ON DELETE RESTRICT,
    CONSTRAINT uq_elementos_placa_sena UNIQUE (codigo_placa_sena),
    CONSTRAINT uq_elementos_qr         UNIQUE (codigo_qr),
    CONSTRAINT chk_elementos_categoria
        CHECK (categoria_elemento IN (
            'EQUIPO_DEVOLUTIVO',
            'MOBILIARIO',
            'VIDRIERIA',
            'CAJA_PETRI',
            'RECIPIENTE_ENVASE'
        )),
    CONSTRAINT chk_elementos_cantidades
        CHECK (cantidad_total >= 0 AND cantidad_disponible >= 0 AND cantidad_disponible <= cantidad_total),
    CONSTRAINT chk_elementos_estado_fisico
        CHECK (estado_fisico_actual IN ('BUENO', 'REGULAR', 'MALO')),
    CONSTRAINT chk_elementos_estado_operativo
        CHECK (estado_operativo IN ('DISPONIBLE', 'PRESTADO', 'EN_MANTENIMIENTO', 'DADO_DE_BAJA')),
    CONSTRAINT chk_elementos_baja_consistente
        CHECK (estado_operativo <> 'DADO_DE_BAJA' OR (activo = FALSE AND cantidad_disponible = 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fichas_tecnicas_equipos (
    id_elemento                INT          NOT NULL,
    marca                      VARCHAR(100) NOT NULL,
    modelo                     VARCHAR(100) NULL,
    numero_serie               VARCHAR(100) NULL,
    fecha_adquisicion          DATE         NULL,
    especificaciones_operacion TEXT         NOT NULL,
    condiciones_conservacion   TEXT         NULL,
    actualizado_en             DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_elemento),
    CONSTRAINT fk_fichas_tecnicas_elemento
        FOREIGN KEY (id_elemento) REFERENCES elementos_inventario (id_elemento) ON DELETE CASCADE,
    CONSTRAINT uq_fichas_tecnicas_serie UNIQUE (numero_serie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE prestamos_equipos (
    id_prestamo                       BIGINT      NOT NULL AUTO_INCREMENT,
    codigo_grupo_prestamo             VARCHAR(36) NULL,
    id_elemento                       INT         NOT NULL,
    id_usuario_solicitante            INT         NOT NULL,
    id_usuario_entrega                INT         NOT NULL,
    id_usuario_recibe_devolucion      INT         NULL,
    cantidad_prestada                 INT         NOT NULL DEFAULT 1,
    fecha_hora_prestamo               DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_compromiso_devolucion       DATETIME    NOT NULL,
    fecha_hora_devolucion_real        DATETIME    NULL,
    estado_fisico_entrega             VARCHAR(15) NOT NULL,
    estado_fisico_devolucion          VARCHAR(15) NULL,
    observacion_validacion_entrega    TEXT        NULL,
    observacion_validacion_devolucion TEXT        NULL,
    estado_prestamo                   VARCHAR(20) NOT NULL DEFAULT 'ACTIVO',
    PRIMARY KEY (id_prestamo),
    CONSTRAINT fk_prestamos_elemento
        FOREIGN KEY (id_elemento) REFERENCES elementos_inventario (id_elemento) ON DELETE RESTRICT,
    CONSTRAINT fk_prestamos_solicitante
        FOREIGN KEY (id_usuario_solicitante) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_prestamos_entrega
        FOREIGN KEY (id_usuario_entrega) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_prestamos_recibe
        FOREIGN KEY (id_usuario_recibe_devolucion) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_prestamos_cantidad
        CHECK (cantidad_prestada > 0),
    CONSTRAINT chk_prestamos_fechas
        CHECK (
            fecha_compromiso_devolucion >= fecha_hora_prestamo
            AND (fecha_hora_devolucion_real IS NULL OR fecha_hora_devolucion_real >= fecha_hora_prestamo)
        ),
    CONSTRAINT chk_prestamos_estado_fisico_entrega
        CHECK (estado_fisico_entrega IN ('BUENO', 'REGULAR', 'MALO')),
    CONSTRAINT chk_prestamos_estado_fisico_devolucion
        CHECK (estado_fisico_devolucion IS NULL OR estado_fisico_devolucion IN ('BUENO', 'REGULAR', 'MALO')),
    CONSTRAINT chk_prestamos_estado
        CHECK (estado_prestamo IN ('ACTIVO', 'DEVUELTO', 'VENCIDO')),
    CONSTRAINT chk_prestamos_devolucion_completa
        CHECK (
            estado_prestamo <> 'DEVUELTO'
            OR (
                fecha_hora_devolucion_real IS NOT NULL
                AND estado_fisico_devolucion IS NOT NULL
                AND id_usuario_recibe_devolucion IS NOT NULL
            )
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mantenimientos_equipos (
    id_mantenimiento          BIGINT       NOT NULL AUTO_INCREMENT,
    id_elemento               INT          NOT NULL,
    id_usuario_programa       INT          NOT NULL,
    tipo_mantenimiento        VARCHAR(20)  NOT NULL,
    fecha_programada          DATE         NOT NULL,
    fecha_realizacion         DATE         NULL,
    estado_mantenimiento      VARCHAR(25)  NOT NULL DEFAULT 'PROGRAMADO',
    alerta_activa             BOOLEAN      NOT NULL DEFAULT FALSE,
    descripcion_mantenimiento TEXT         NOT NULL,
    responsable_tecnico       VARCHAR(150) NULL,
    observaciones_cierre      TEXT         NULL,
    PRIMARY KEY (id_mantenimiento),
    CONSTRAINT fk_mantenimientos_elemento
        FOREIGN KEY (id_elemento) REFERENCES elementos_inventario (id_elemento) ON DELETE RESTRICT,
    CONSTRAINT fk_mantenimientos_usuario
        FOREIGN KEY (id_usuario_programa) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_mantenimientos_tipo
        CHECK (tipo_mantenimiento IN ('PREVENTIVO', 'CORRECTIVO', 'CALIBRACION')),
    CONSTRAINT chk_mantenimientos_estado
        CHECK (estado_mantenimiento IN (
            'PROGRAMADO',
            'PROXIMO_A_VENCER',
            'VENCIDO',
            'EN_MANTENIMIENTO',
            'REALIZADO',
            'CANCELADO'
        )),
    CONSTRAINT chk_mantenimientos_cierre
        CHECK (
            estado_mantenimiento <> 'REALIZADO'
            OR (fecha_realizacion IS NOT NULL AND alerta_activa = FALSE)
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trazabilidad_equipos (
    id_trazabilidad          BIGINT      NOT NULL AUTO_INCREMENT,
    id_elemento              INT         NOT NULL,
    id_usuario_ejecutor      INT         NOT NULL,
    tipo_operacion           VARCHAR(25) NOT NULL,
    fecha_hora_operacion     DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cantidad_afectada        INT         NOT NULL DEFAULT 1,
    estado_fisico_registrado VARCHAR(15) NULL,
    motivo_detalle           TEXT        NOT NULL,
    notificacion_enviada     BOOLEAN     NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id_trazabilidad),
    CONSTRAINT fk_trazabilidad_elemento
        FOREIGN KEY (id_elemento) REFERENCES elementos_inventario (id_elemento) ON DELETE RESTRICT,
    CONSTRAINT fk_trazabilidad_usuario
        FOREIGN KEY (id_usuario_ejecutor) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_trazabilidad_operacion
        CHECK (tipo_operacion IN (
            'ALTA',
            'MODIFICACION',
            'PRESTAMO',
            'DEVOLUCION',
            'VALIDACION_FISICA',
            'MANTENIMIENTO',
            'BAJA'
        )),
    CONSTRAINT chk_trazabilidad_cantidad
        CHECK (cantidad_afectada >= 0),
    CONSTRAINT chk_trazabilidad_estado_fisico
        CHECK (estado_fisico_registrado IS NULL OR estado_fisico_registrado IN ('BUENO', 'REGULAR', 'MALO'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DOMINIO 3: CATÁLOGOS ACADÉMICOS, CLIENTES Y MUESTREO
-- ============================================================================

CREATE TABLE programas_formacion (
    id_programa     INT          NOT NULL AUTO_INCREMENT,
    nombre_programa VARCHAR(150) NOT NULL,
    activo          BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_programa),
    CONSTRAINT uq_programas_nombre UNIQUE (nombre_programa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fichas_formacion (
    id_ficha     INT         NOT NULL AUTO_INCREMENT,
    id_programa  INT         NOT NULL,
    numero_ficha VARCHAR(30) NOT NULL,
    activo       BOOLEAN     NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_ficha),
    CONSTRAINT fk_fichas_programa
        FOREIGN KEY (id_programa) REFERENCES programas_formacion (id_programa) ON DELETE RESTRICT,
    CONSTRAINT uq_fichas_numero UNIQUE (numero_ficha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE empresas_clientes (
    id_empresa      INT          NOT NULL AUTO_INCREMENT,
    nombre_empresa  VARCHAR(150) NOT NULL,
    nit             VARCHAR(30)  NOT NULL,
    municipio       VARCHAR(100) NOT NULL,
    direccion       VARCHAR(200) NULL,
    es_interno_cefa BOOLEAN      NOT NULL DEFAULT FALSE,
    activo          BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_empresa),
    CONSTRAINT uq_empresas_nit UNIQUE (nit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fuentes_toma (
    id_fuente_toma INT          NOT NULL AUTO_INCREMENT,
    nombre_fuente  VARCHAR(100) NOT NULL,
    descripcion    VARCHAR(255) NULL,
    activo         BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_fuente_toma),
    CONSTRAINT uq_fuentes_nombre UNIQUE (nombre_fuente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE puntos_toma (
    id_punto_toma             INT          NOT NULL AUTO_INCREMENT,
    id_fuente_toma            INT          NOT NULL,
    nombre_punto              VARCHAR(120) NOT NULL,
    requiere_oxigeno_disuelto BOOLEAN      NOT NULL DEFAULT FALSE,
    activo                    BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_punto_toma),
    CONSTRAINT fk_puntos_fuente
        FOREIGN KEY (id_fuente_toma) REFERENCES fuentes_toma (id_fuente_toma) ON DELETE RESTRICT,
    CONSTRAINT uq_puntos_fuente_nombre UNIQUE (id_fuente_toma, nombre_punto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tipos_producto (
    id_tipo_producto     INT          NOT NULL AUTO_INCREMENT,
    nombre_tipo_producto VARCHAR(100) NOT NULL,
    activo               BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_tipo_producto),
    CONSTRAINT uq_tipos_producto_nombre UNIQUE (nombre_tipo_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE productos (
    id_producto      INT          NOT NULL AUTO_INCREMENT,
    id_tipo_producto INT          NOT NULL,
    nombre_producto  VARCHAR(120) NOT NULL,
    activo           BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_producto),
    CONSTRAINT fk_productos_tipo
        FOREIGN KEY (id_tipo_producto) REFERENCES tipos_producto (id_tipo_producto) ON DELETE RESTRICT,
    CONSTRAINT uq_productos_nombre UNIQUE (nombre_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DOMINIO 4: PARAMETRIZACIÓN CIENTÍFICA Y NORMATIVA HISTÓRICA
-- ============================================================================

CREATE TABLE unidades_medida (
    id_unidad      INT          NOT NULL AUTO_INCREMENT,
    simbolo_unidad VARCHAR(30)  NOT NULL,
    nombre_unidad  VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_unidad),
    CONSTRAINT uq_unidades_simbolo UNIQUE (simbolo_unidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE metodos_analisis (
    id_metodo     INT          NOT NULL AUTO_INCREMENT,
    nombre_metodo VARCHAR(150) NOT NULL,
    activo        BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_metodo),
    CONSTRAINT uq_metodos_nombre UNIQUE (nombre_metodo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE normas_resoluciones (
    id_norma            INT          NOT NULL AUTO_INCREMENT,
    numero_nombre_norma VARCHAR(150) NOT NULL,
    anio_emision        SMALLINT     NOT NULL,
    vigente             BOOLEAN      NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_norma),
    CONSTRAINT uq_normas_nombre UNIQUE (numero_nombre_norma),
    CONSTRAINT chk_normas_anio  CHECK (anio_emision BETWEEN 1900 AND 2100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE parametros_normativos (
    id_parametro_normativo INT           NOT NULL AUTO_INCREMENT,
    id_norma               INT           NOT NULL,
    id_unidad              INT           NOT NULL,
    id_metodo_defecto      INT           NOT NULL,
    id_tipo_producto       INT           NULL,
    ambito_aplicacion      VARCHAR(15)   NOT NULL,
    nombre_parametro       VARCHAR(120)  NOT NULL,
    tipo_analisis          VARCHAR(20)   NOT NULL,
    valor_minimo           DECIMAL(12,4) NULL,
    valor_maximo           DECIMAL(12,4) NULL,
    valor_referencia_texto VARCHAR(120)  NOT NULL,
    requiere_evaluacion    BOOLEAN       NOT NULL DEFAULT TRUE,
    vigente                BOOLEAN       NOT NULL DEFAULT TRUE,
    fecha_inicio_vigencia  DATE          NOT NULL DEFAULT (CURRENT_DATE),
    fecha_fin_vigencia     DATE          NULL,
    clave_vigente_agua VARCHAR(160) GENERATED ALWAYS AS (
        IF(vigente = 1 AND ambito_aplicacion = 'AGUA', CONCAT(id_norma, '#', nombre_parametro), NULL)
    ) VIRTUAL,
    clave_vigente_alimento VARCHAR(190) GENERATED ALWAYS AS (
        IF(vigente = 1 AND ambito_aplicacion = 'ALIMENTO', CONCAT(id_norma, '#', id_tipo_producto, '#', nombre_parametro), NULL)
    ) VIRTUAL,
    PRIMARY KEY (id_parametro_normativo),
    CONSTRAINT fk_param_norma
        FOREIGN KEY (id_norma) REFERENCES normas_resoluciones (id_norma) ON DELETE RESTRICT,
    CONSTRAINT fk_param_unidad
        FOREIGN KEY (id_unidad) REFERENCES unidades_medida (id_unidad) ON DELETE RESTRICT,
    CONSTRAINT fk_param_metodo
        FOREIGN KEY (id_metodo_defecto) REFERENCES metodos_analisis (id_metodo) ON DELETE RESTRICT,
    CONSTRAINT fk_param_tipo_producto
        FOREIGN KEY (id_tipo_producto) REFERENCES tipos_producto (id_tipo_producto) ON DELETE RESTRICT,
    CONSTRAINT uq_param_normativos_activos_agua     UNIQUE (clave_vigente_agua),
    CONSTRAINT uq_param_normativos_activos_alimento UNIQUE (clave_vigente_alimento),
    CONSTRAINT chk_param_ambito
        CHECK (ambito_aplicacion IN ('AGUA', 'ALIMENTO')),
    CONSTRAINT chk_param_tipo_analisis
        CHECK (tipo_analisis IN ('FISICOQUIMICO', 'MICROBIOLOGICO')),
    CONSTRAINT chk_param_ambito_tipo_producto
        CHECK (
            (ambito_aplicacion = 'AGUA' AND id_tipo_producto IS NULL)
            OR (ambito_aplicacion = 'ALIMENTO' AND id_tipo_producto IS NOT NULL)
        ),
    CONSTRAINT chk_param_limites
        CHECK (valor_minimo IS NULL OR valor_maximo IS NULL OR valor_minimo <= valor_maximo),
    CONSTRAINT chk_param_vigencia_fechas
        CHECK (fecha_fin_vigencia IS NULL OR fecha_fin_vigencia >= fecha_inicio_vigencia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DOMINIO 5: OPERACIÓN DE LABORATORIO, REPORTES Y CONTROL DE EDICIONES
-- ============================================================================

CREATE TABLE muestreos_cadena_custodia (
    id_muestreo            BIGINT       NOT NULL AUTO_INCREMENT,
    numero_radicacion      BIGINT       NOT NULL DEFAULT 0,
    id_punto_toma          INT          NOT NULL,
    id_usuario_muestreador INT          NOT NULL,
    id_usuario_supervisor  INT          NULL,
    id_usuario_aprobador   INT          NULL,
    fecha_muestreo         DATE         NOT NULL DEFAULT (CURRENT_DATE),
    hora_muestreo          TIME         NOT NULL DEFAULT (CURRENT_TIME),
    tipo_muestra           VARCHAR(50)  NOT NULL DEFAULT 'PUNTUAL',
    metodo_muestreo        VARCHAR(80)  NOT NULL DEFAULT 'MANUAL',
    temperatura_ambiente_c DECIMAL(5,2) NOT NULL,
    olor_detectado         BOOLEAN      NOT NULL DEFAULT FALSE,
    aplica_fq              BOOLEAN      NOT NULL DEFAULT TRUE,
    aplica_mb              BOOLEAN      NOT NULL DEFAULT TRUE,
    observaciones_campo    TEXT         NULL,
    PRIMARY KEY (id_muestreo),
    CONSTRAINT uq_muestreos_radicacion UNIQUE (numero_radicacion),
    CONSTRAINT fk_muestreos_punto
        FOREIGN KEY (id_punto_toma) REFERENCES puntos_toma (id_punto_toma) ON DELETE RESTRICT,
    CONSTRAINT fk_muestreos_muestreador
        FOREIGN KEY (id_usuario_muestreador) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_muestreos_supervisor
        FOREIGN KEY (id_usuario_supervisor) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_muestreos_aprobador
        FOREIGN KEY (id_usuario_aprobador) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_muestreos_radicacion_pos
        CHECK (numero_radicacion > 0),
    CONSTRAINT chk_muestreos_temp_ambiente
        CHECK (temperatura_ambiente_c BETWEEN -10.00 AND 60.00),
    CONSTRAINT chk_muestreos_recipientes
        CHECK (aplica_fq = TRUE OR aplica_mb = TRUE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Consecutivo continuo entre días para Cadena de Custodia (corregido para MySQL 8.0)
DELIMITER //
CREATE TRIGGER trg_muestreos_radicacion_bi
BEFORE INSERT ON muestreos_cadena_custodia
FOR EACH ROW
BEGIN
    DECLARE v_siguiente_radicacion BIGINT;
    IF NEW.numero_radicacion IS NULL OR NEW.numero_radicacion <= 0 THEN
        SELECT COALESCE(MAX(numero_radicacion), 0) + 1
          INTO v_siguiente_radicacion
          FROM muestreos_cadena_custodia;
        SET NEW.numero_radicacion = v_siguiente_radicacion;
    END IF;
END //
DELIMITER ;

CREATE TABLE reportes_agua (
    id_reporte_agua              BIGINT      NOT NULL AUTO_INCREMENT,
    id_muestreo                  BIGINT      NOT NULL,
    id_empresa                   INT         NOT NULL,
    id_usuario_ing_quimico       INT         NULL,
    id_usuario_microbiologo      INT         NULL,
    fecha_analisis               DATE        NOT NULL DEFAULT (CURRENT_DATE),
    fecha_reporte                DATE        NOT NULL DEFAULT (CURRENT_DATE),
    incluye_fisicoquimico        BOOLEAN     NOT NULL DEFAULT TRUE,
    incluye_microbiologico       BOOLEAN     NOT NULL DEFAULT FALSE,
    concepto_aptitud             VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE',
    observaciones_fisicoquimico  TEXT        NULL,
    observaciones_microbiologico TEXT        NULL,
    PRIMARY KEY (id_reporte_agua),
    CONSTRAINT uq_reportes_agua_muestreo UNIQUE (id_muestreo),
    CONSTRAINT fk_reportes_agua_muestreo
        FOREIGN KEY (id_muestreo) REFERENCES muestreos_cadena_custodia (id_muestreo) ON DELETE RESTRICT,
    CONSTRAINT fk_reportes_agua_empresa
        FOREIGN KEY (id_empresa) REFERENCES empresas_clientes (id_empresa) ON DELETE RESTRICT,
    CONSTRAINT fk_reportes_agua_ing_quimico
        FOREIGN KEY (id_usuario_ing_quimico) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_reportes_agua_microbiologo
        FOREIGN KEY (id_usuario_microbiologo) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_reportes_agua_fechas
        CHECK (fecha_reporte >= fecha_analisis),
    CONSTRAINT chk_reportes_agua_secciones
        CHECK (incluye_fisicoquimico = TRUE OR incluye_microbiologico = TRUE),
    CONSTRAINT chk_reportes_agua_concepto
        CHECK (concepto_aptitud IN ('PENDIENTE', 'APTA', 'NO_APTA'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resultados_agua (
    id_resultado_agua      BIGINT        NOT NULL AUTO_INCREMENT,
    id_muestreo            BIGINT        NOT NULL,
    id_parametro_normativo INT           NOT NULL,
    id_metodo              INT           NOT NULL,
    id_usuario_registro    INT           NOT NULL,
    etapa_captura          VARCHAR(25)   NOT NULL,
    resultado_numerico     DECIMAL(12,4) NOT NULL,
    resultado_texto        VARCHAR(100)  NULL,
    cumple_norma           BOOLEAN       NULL,
    fecha_hora_registro    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_resultado_agua),
    CONSTRAINT uq_resultados_agua_parametro UNIQUE (id_muestreo, id_parametro_normativo),
    CONSTRAINT fk_res_agua_muestreo
        FOREIGN KEY (id_muestreo) REFERENCES muestreos_cadena_custodia (id_muestreo) ON DELETE RESTRICT,
    CONSTRAINT fk_res_agua_parametro
        FOREIGN KEY (id_parametro_normativo) REFERENCES parametros_normativos (id_parametro_normativo) ON DELETE RESTRICT,
    CONSTRAINT fk_res_agua_metodo
        FOREIGN KEY (id_metodo) REFERENCES metodos_analisis (id_metodo) ON DELETE RESTRICT,
    CONSTRAINT fk_res_agua_usuario
        FOREIGN KEY (id_usuario_registro) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_res_agua_etapa
        CHECK (etapa_captura IN ('IN_SITU', 'LABORATORIO_48H'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE muestras_alimentos (
    id_muestra_alimento   BIGINT       NOT NULL AUTO_INCREMENT,
    id_ficha              INT          NULL,
    id_producto           INT          NOT NULL,
    id_empresa            INT          NOT NULL,
    id_usuario_analista   INT          NOT NULL,
    id_usuario_instructor INT          NULL,
    marca                 VARCHAR(100) NULL,
    lote                  VARCHAR(80)  NOT NULL,
    fecha_produccion      DATE         NULL,
    fecha_vencimiento     DATE         NULL,
    fecha_recepcion       DATE         NOT NULL DEFAULT (CURRENT_DATE),
    fecha_analisis        DATE         NOT NULL DEFAULT (CURRENT_DATE),
    analisis_solicitados  TEXT         NOT NULL,
    concepto_aptitud      VARCHAR(20)  NOT NULL DEFAULT 'PENDIENTE',
    observaciones         TEXT         NULL,
    PRIMARY KEY (id_muestra_alimento),
    CONSTRAINT fk_alimentos_ficha
        FOREIGN KEY (id_ficha) REFERENCES fichas_formacion (id_ficha) ON DELETE RESTRICT,
    CONSTRAINT fk_alimentos_producto
        FOREIGN KEY (id_producto) REFERENCES productos (id_producto) ON DELETE RESTRICT,
    CONSTRAINT fk_alimentos_empresa
        FOREIGN KEY (id_empresa) REFERENCES empresas_clientes (id_empresa) ON DELETE RESTRICT,
    CONSTRAINT fk_alimentos_analista
        FOREIGN KEY (id_usuario_analista) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_alimentos_instructor
        FOREIGN KEY (id_usuario_instructor) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_alimentos_recepcion_analisis
        CHECK (fecha_recepcion <= fecha_analisis),
    CONSTRAINT chk_alimentos_produccion_vencimiento
        CHECK (
            fecha_vencimiento IS NULL
            OR fecha_produccion IS NULL
            OR fecha_vencimiento >= fecha_produccion
        ),
    CONSTRAINT chk_alimentos_concepto
        CHECK (concepto_aptitud IN ('PENDIENTE', 'APTA', 'NO_APTA'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resultados_alimentos (
    id_resultado_alimento  BIGINT        NOT NULL AUTO_INCREMENT,
    id_muestra_alimento    BIGINT        NOT NULL,
    id_parametro_normativo INT           NOT NULL,
    id_metodo              INT           NOT NULL,
    id_usuario_registro    INT           NOT NULL,
    resultado_numerico     DECIMAL(12,4) NULL,
    resultado_texto        VARCHAR(100)  NOT NULL,
    cumple_norma           BOOLEAN       NOT NULL,
    fecha_hora_registro    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_resultado_alimento),
    CONSTRAINT uq_resultados_alimentos_parametro UNIQUE (id_muestra_alimento, id_parametro_normativo),
    CONSTRAINT fk_res_alimentos_muestra
        FOREIGN KEY (id_muestra_alimento) REFERENCES muestras_alimentos (id_muestra_alimento) ON DELETE RESTRICT,
    CONSTRAINT fk_res_alimentos_parametro
        FOREIGN KEY (id_parametro_normativo) REFERENCES parametros_normativos (id_parametro_normativo) ON DELETE RESTRICT,
    CONSTRAINT fk_res_alimentos_metodo
        FOREIGN KEY (id_metodo) REFERENCES metodos_analisis (id_metodo) ON DELETE RESTRICT,
    CONSTRAINT fk_res_alimentos_usuario
        FOREIGN KEY (id_usuario_registro) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE solicitudes_edicion_resultados (
    id_solicitud_edicion    BIGINT       NOT NULL AUTO_INCREMENT,
    tipo_registro           VARCHAR(15)  NOT NULL,
    id_resultado_agua       BIGINT       NULL,
    id_resultado_alimento   BIGINT       NULL,
    id_usuario_solicitante  INT          NOT NULL,
    id_usuario_autorizador  INT          NULL,
    valor_anterior          VARCHAR(100) NOT NULL,
    valor_nuevo_propuesto   VARCHAR(100) NOT NULL,
    motivo_solicitud        TEXT         NOT NULL,
    estado_solicitud        VARCHAR(15)  NOT NULL DEFAULT 'PENDIENTE',
    fecha_solicitud         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_resolucion        DATETIME     NULL,
    observacion_autorizador TEXT         NULL,
    PRIMARY KEY (id_solicitud_edicion),
    CONSTRAINT fk_solicitud_res_agua
        FOREIGN KEY (id_resultado_agua) REFERENCES resultados_agua (id_resultado_agua) ON DELETE RESTRICT,
    CONSTRAINT fk_solicitud_res_alimento
        FOREIGN KEY (id_resultado_alimento) REFERENCES resultados_alimentos (id_resultado_alimento) ON DELETE RESTRICT,
    CONSTRAINT fk_solicitud_solicitante
        FOREIGN KEY (id_usuario_solicitante) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT fk_solicitud_autorizador
        FOREIGN KEY (id_usuario_autorizador) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT,
    CONSTRAINT chk_solicitud_tipo
        CHECK (tipo_registro IN ('AGUA', 'ALIMENTO')),
    CONSTRAINT chk_solicitud_arco_exclusivo
        CHECK (
            (tipo_registro = 'AGUA' AND id_resultado_agua IS NOT NULL AND id_resultado_alimento IS NULL)
            OR (tipo_registro = 'ALIMENTO' AND id_resultado_alimento IS NOT NULL AND id_resultado_agua IS NULL)
        ),
    CONSTRAINT chk_solicitud_estado
        CHECK (estado_solicitud IN ('PENDIENTE', 'APROBADA', 'RECHAZADA')),
    CONSTRAINT chk_solicitud_resolucion_obligatoria
        CHECK (
            estado_solicitud = 'PENDIENTE'
            OR (id_usuario_autorizador IS NOT NULL AND fecha_resolucion IS NOT NULL)
        ),
    CONSTRAINT chk_solicitud_fechas
        CHECK (fecha_resolucion IS NULL OR fecha_resolucion >= fecha_solicitud)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ÍNDICES ESTRATÉGICOS DE RENDIMIENTO (QR, ALERTAS, CATÁLOGOS Y DASHBOARD)
-- ============================================================================

-- Seguridad y rotación de usuarios
CREATE INDEX idx_usuarios_rol_activo ON usuarios (id_rol, activo);

-- Inventario, préstamos vencidos, alertas en rojo y trazabilidad
CREATE INDEX idx_elementos_lab_estado ON elementos_inventario (id_laboratorio, estado_operativo, activo);
CREATE INDEX idx_prestamos_elemento_estado ON prestamos_equipos (id_elemento, estado_prestamo);
CREATE INDEX idx_prestamos_vencidos ON prestamos_equipos (estado_prestamo, fecha_compromiso_devolucion);
CREATE INDEX idx_prestamos_grupo ON prestamos_equipos (codigo_grupo_prestamo);
CREATE INDEX idx_mantenimientos_alertas ON mantenimientos_equipos (alerta_activa, fecha_programada);
CREATE INDEX idx_mantenimientos_elemento ON mantenimientos_equipos (id_elemento, estado_mantenimiento);
CREATE INDEX idx_trazabilidad_elemento_fecha ON trazabilidad_equipos (id_elemento, fecha_hora_operacion DESC);

-- Catálogos y motor normativo
CREATE INDEX idx_fichas_programa ON fichas_formacion (id_programa);
CREATE INDEX idx_puntos_fuente ON puntos_toma (id_fuente_toma);
CREATE INDEX idx_productos_tipo ON productos (id_tipo_producto);
CREATE INDEX idx_param_normativos_busqueda ON parametros_normativos (ambito_aplicacion, id_tipo_producto, vigente);

-- Operación de laboratorio y Dashboard Documental (filtros por mes/año y categoría)
CREATE INDEX idx_muestreos_fecha_punto ON muestreos_cadena_custodia (fecha_muestreo DESC, id_punto_toma);
CREATE INDEX idx_reportes_agua_fecha_concepto ON reportes_agua (fecha_reporte DESC, concepto_aptitud);
CREATE INDEX idx_resultados_agua_muestreo_etapa ON resultados_agua (id_muestreo, etapa_captura);
CREATE INDEX idx_muestras_alimentos_fecha_producto ON muestras_alimentos (fecha_analisis DESC, id_producto, concepto_aptitud);
CREATE INDEX idx_resultados_alimentos_muestra ON resultados_alimentos (id_muestra_alimento);
CREATE INDEX idx_solicitudes_pendientes ON solicitudes_edicion_resultados (estado_solicitud, fecha_solicitud DESC);
