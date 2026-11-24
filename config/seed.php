<?php
/*
 * ============================================================================
 * SEEDER INICIAL DE DATOS MAESTROS — MICROSTOC CEFA
 * ============================================================================
 * Carga roles, permisos RBAC, usuarios iniciales, laboratorios, fuentes,
 * puntos de toma, catálogos base, unidades, métodos y resoluciones normativas.
 * ============================================================================
 */

require_once __DIR__ . '/database.php';

try {
    $pdo->beginTransaction();

    echo "Iniciando carga de datos maestros...\n";

    // 1. ROLES
    $roles = [
        ['id_rol' => 1, 'nombre_rol' => 'Administrador', 'descripcion' => 'Instructora Líder / Acceso administrativo total y aprobación de ediciones'],
        ['id_rol' => 2, 'nombre_rol' => 'Profesional Firmante', 'descripcion' => 'Ing. Químico / Microbiólogo Industrial / Emisión de conceptos y firmas técnicas'],
        ['id_rol' => 3, 'nombre_rol' => 'Analista de Laboratorio', 'descripcion' => 'Muestreador / Aprendices, pasantes, monitores y Sena Empresa'],
        ['id_rol' => 4, 'nombre_rol' => 'Gestor de Inventario', 'descripcion' => 'Encargado de inventario, equipos, préstamos y mantenimientos (segregación ética)'],
        ['id_rol' => 5, 'nombre_rol' => 'Auditor Externo', 'descripcion' => 'Consulta en modo solo lectura para inspecciones'],
    ];

    $stmtRol = $pdo->prepare("INSERT INTO roles (id_rol, nombre_rol, descripcion, activo) 
                              VALUES (:id_rol, :nombre_rol, :descripcion, 1)
                              ON DUPLICATE KEY UPDATE nombre_rol = VALUES(nombre_rol), descripcion = VALUES(descripcion)");
    foreach ($roles as $r) {
        $stmtRol->execute($r);
    }
    echo "✔ Roles creados (5)\n";

    // 2. PERMISOS POR ROL (RBAC ESTRICTO)
    $modulos = [
        'SEGURIDAD', 'INVENTARIO', 'PRESTAMOS', 'MANTENIMIENTOS',
        'PARAMETRIZACION', 'CADENA_CUSTODIA', 'REPORTES_AGUA',
        'ALIMENTOS', 'SOLICITUDES_EDICION', 'DASHBOARD_DOCUMENTAL'
    ];

    $permisosData = [
        // Rol 1: Administrador (acceso total)
        1 => array_fill_keys($modulos, ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 1, 'aprobar' => 1]),

        // Rol 2: Profesional Firmante (análisis, firmas y reportes, no inventario/usuarios)
        2 => [
            'SEGURIDAD'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'INVENTARIO'           => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PRESTAMOS'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'MANTENIMIENTOS'       => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PARAMETRIZACION'      => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'CADENA_CUSTODIA'      => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'REPORTES_AGUA'        => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'ALIMENTOS'            => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'SOLICITUDES_EDICION'  => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'DASHBOARD_DOCUMENTAL' => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
        ],

        // Rol 3: Analista de Laboratorio / Muestreador (captura de tomas y resultados, solicita ediciones)
        3 => [
            'SEGURIDAD'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'INVENTARIO'           => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PRESTAMOS'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'MANTENIMIENTOS'       => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PARAMETRIZACION'      => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'CADENA_CUSTODIA'      => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'REPORTES_AGUA'        => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'ALIMENTOS'            => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'SOLICITUDES_EDICION'  => ['ver' => 1, 'crear' => 1, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'DASHBOARD_DOCUMENTAL' => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
        ],

        // Rol 4: Gestor de Inventario (PROHIBIDO ver resultados de laboratorio por segregación ética)
        4 => [
            'SEGURIDAD'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'INVENTARIO'           => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'PRESTAMOS'            => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'MANTENIMIENTOS'       => ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 0, 'aprobar' => 1],
            'PARAMETRIZACION'      => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'CADENA_CUSTODIA'      => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'REPORTES_AGUA'        => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'ALIMENTOS'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'SOLICITUDES_EDICION'  => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'DASHBOARD_DOCUMENTAL' => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
        ],

        // Rol 5: Auditor Externo (modo solo lectura estricto)
        5 => [
            'SEGURIDAD'            => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'INVENTARIO'           => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PRESTAMOS'            => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'MANTENIMIENTOS'       => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'PARAMETRIZACION'      => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'CADENA_CUSTODIA'      => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'REPORTES_AGUA'        => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'ALIMENTOS'            => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'SOLICITUDES_EDICION'  => ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
            'DASHBOARD_DOCUMENTAL' => ['ver' => 1, 'crear' => 0, 'editar' => 0, 'eliminar' => 0, 'aprobar' => 0],
        ],
    ];

    $stmtPerm = $pdo->prepare("INSERT INTO permisos_rol (id_rol, modulo_funcional, puede_ver, puede_crear, puede_editar, puede_eliminar, puede_aprobar_firmar)
                               VALUES (:id_rol, :modulo, :ver, :crear, :editar, :eliminar, :aprobar)
                               ON DUPLICATE KEY UPDATE puede_ver = VALUES(puede_ver), puede_crear = VALUES(puede_crear),
                                                       puede_editar = VALUES(puede_editar), puede_eliminar = VALUES(puede_eliminar),
                                                       puede_aprobar_firmar = VALUES(puede_aprobar_firmar)");

    foreach ($permisosData as $idRol => $mods) {
        foreach ($mods as $mod => $actions) {
            $stmtPerm->execute([
                ':id_rol'   => $idRol,
                ':modulo'   => $mod,
                ':ver'      => $actions['ver'],
                ':crear'    => $actions['crear'],
                ':editar'   => $actions['editar'],
                ':eliminar' => $actions['eliminar'],
                ':aprobar'  => $actions['aprobar']
            ]);
        }
    }
    echo "✔ Matriz de permisos RBAC configurada\n";

    // 3. USUARIOS INICIALES (Contraseña común inicial: Admin123*)
    $hashComun = password_hash('Admin123*', PASSWORD_BCRYPT);

    $usuarios = [
        [
            'id_rol' => 1,
            'nombre' => 'María Goretti Ramírez',
            'doc'    => '1000000001',
            'correo' => 'admin@sena.edu.co',
            'cargo'  => 'Instructora Líder / Administradora'
        ],
        [
            'id_rol' => 2,
            'nombre' => 'Carlos Andrés Morales',
            'doc'    => '1000000002',
            'correo' => 'firmante@sena.edu.co',
            'cargo'  => 'Ing. Químico / Profesional Firmante'
        ],
        [
            'id_rol' => 3,
            'nombre' => 'Laura Valentina Pérez',
            'doc'    => '1000000003',
            'correo' => 'analista@sena.edu.co',
            'cargo'  => 'Aprendiz Sena Empresa / Analista Muestreador'
        ],
        [
            'id_rol' => 4,
            'nombre' => 'Jorge Eliécer Castro',
            'doc'    => '1000000004',
            'correo' => 'inventario@sena.edu.co',
            'cargo'  => 'Gestor de Inventario de Laboratorios'
        ],
        [
            'id_rol' => 5,
            'nombre' => 'Auditor Externo Invima',
            'doc'    => '1000000005',
            'correo' => 'auditor@sena.edu.co',
            'cargo'  => 'Auditor de Inspección y Vigilancia'
        ],
    ];

    $stmtUser = $pdo->prepare("INSERT INTO usuarios (id_rol, nombre_completo, documento_identidad, correo_electronico, contrasena_hash, titulo_cargo, activo)
                               VALUES (:id_rol, :nombre, :doc, :correo, :hash, :cargo, 1)
                               ON DUPLICATE KEY UPDATE nombre_completo = VALUES(nombre_completo), titulo_cargo = VALUES(titulo_cargo)");
    foreach ($usuarios as $u) {
        $stmtUser->execute([
            ':id_rol' => $u['id_rol'],
            ':nombre' => $u['nombre'],
            ':doc'    => $u['doc'],
            ':correo' => $u['correo'],
            ':hash'   => $hashComun,
            ':cargo'  => $u['cargo'],
        ]);
    }
    echo "✔ Usuarios creados (5 cuentas demo, contraseña: Admin123*)\n";

    // 4. LABORATORIOS (COMPLEJO DE CIENCIAS BÁSICAS — AMBIENTES DE FORMACIÓN)
    $stmtAdminId = $pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'admin@sena.edu.co'")->fetchColumn();

    $laboratorios = [
        ['nombre' => 'Laboratorio de Microbiología', 'desc' => 'Ambiente para análisis microbiológico de aguas y alimentos, siembra e incubación'],
        ['nombre' => 'Laboratorio de Físico-Química', 'desc' => 'Ambiente para mediciones de pH, conductividad, cloro residual y análisis instrumental'],
        ['nombre' => 'Laboratorio de Biotecnología y Agroindustria', 'desc' => 'Ambiente de desarrollo y control de calidad de derivados agropecuarios'],
    ];

    $stmtLab = $pdo->prepare("INSERT INTO laboratorios (nombre_laboratorio, descripcion_ambiente, id_usuario_responsable, activo)
                              VALUES (:nombre, :desc, :resp, 1)
                              ON DUPLICATE KEY UPDATE descripcion_ambiente = VALUES(descripcion_ambiente)");
    foreach ($laboratorios as $l) {
        $stmtLab->execute([
            ':nombre' => $l['nombre'],
            ':desc'   => $l['desc'],
            ':resp'   => $stmtAdminId
        ]);
    }
    echo "✔ Laboratorios registrados (3 ambientes del Complejo de Ciencias Básicas)\n";

    // 5. FUENTES Y PUNTOS DE TOMA
    $stmtFuente = $pdo->prepare("INSERT INTO fuentes_toma (nombre_fuente, descripcion, activo)
                                 VALUES (:nombre, :desc, 1)
                                 ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion)");
    $stmtFuente->execute([':nombre' => 'Aljibe', ':desc' => 'Fuente principal de captación de agua subterránea CEFA']);
    $stmtFuente->execute([':nombre' => 'Red Municipal Campoalegre', ':desc' => 'Suministro de acueducto municipal']);

    $idFuenteAljibe = $pdo->query("SELECT id_fuente_toma FROM fuentes_toma WHERE nombre_fuente = 'Aljibe'")->fetchColumn();

    $puntos = [
        ['nombre' => 'Aljibe (Captación Cruda)', 'od' => 0],
        ['nombre' => 'Cocina General', 'od' => 0],
        ['nombre' => 'PTAT (Planta de Tratamiento)', 'od' => 0],
        ['nombre' => 'Panadería CEFA', 'od' => 0],
        ['nombre' => 'Geomembranas (Piscicultura)', 'od' => 1],
    ];

    $stmtPunto = $pdo->prepare("INSERT INTO puntos_toma (id_fuente_toma, nombre_punto, requiere_oxigeno_disuelto, activo)
                                VALUES (:id_fuente, :nombre, :od, 1)
                                ON DUPLICATE KEY UPDATE requiere_oxigeno_disuelto = VALUES(requiere_oxigeno_disuelto)");
    foreach ($puntos as $p) {
        $stmtPunto->execute([
            ':id_fuente' => $idFuenteAljibe,
            ':nombre'    => $p['nombre'],
            ':od'        => $p['od']
        ]);
    }
    echo "✔ Fuentes y puntos de toma precargados (Aljibe, PTAT, Cocina, Panadería, Geomembranas)\n";

    // 6. CATÁLOGOS ACADÉMICOS Y CLIENTES
    $stmtProg = $pdo->prepare("INSERT INTO programas_formacion (nombre_programa, activo) VALUES (:nombre, 1) ON DUPLICATE KEY UPDATE nombre_programa = VALUES(nombre_programa)");
    $stmtProg->execute([':nombre' => 'Tecnología en Procesamiento de Alimentos']);
    $stmtProg->execute([':nombre' => 'Técnico en Panadería']);
    $stmtProg->execute([':nombre' => 'Técnico en Chocolatería']);

    $idProgAlim = $pdo->query("SELECT id_programa FROM programas_formacion WHERE nombre_programa LIKE '%Procesamiento de Alimentos%'")->fetchColumn();

    $stmtFicha = $pdo->prepare("INSERT INTO fichas_formacion (id_programa, numero_ficha, activo) VALUES (:id_prog, :ficha, 1) ON DUPLICATE KEY UPDATE numero_ficha = VALUES(numero_ficha)");
    $stmtFicha->execute([':id_prog' => $idProgAlim, ':ficha' => '2693529']);
    $stmtFicha->execute([':id_prog' => $idProgAlim, ':ficha' => '2714580']);

    $stmtEmp = $pdo->prepare("INSERT INTO empresas_clientes (nombre_empresa, nit, municipio, direccion, es_interno_cefa, activo)
                              VALUES (:nombre, :nit, :mun, :dir, :interno, 1)
                              ON DUPLICATE KEY UPDATE nombre_empresa = VALUES(nombre_empresa)");
    $stmtEmp->execute([
        ':nombre'  => 'SENA — Centro de Formación Agroindustrial La Angostura (CEFA)',
        ':nit'     => '899999034-1',
        ':mun'     => 'Campoalegre',
        ':dir'     => 'Km 38 Vía Neiva - Campoalegre',
        ':interno' => 1
    ]);

    // Tipos de Producto y Productos
    $stmtTipoProd = $pdo->prepare("INSERT INTO tipos_producto (nombre_tipo_producto, activo) VALUES (:nombre, 1) ON DUPLICATE KEY UPDATE nombre_tipo_producto = VALUES(nombre_tipo_producto)");
    $stmtTipoProd->execute([':nombre' => 'Derivados Lácteos']);
    $stmtTipoProd->execute([':nombre' => 'Derivados Cárnicos']);
    $stmtTipoProd->execute([':nombre' => 'Productos de Panificación y Repostería']);

    $idLacteos = $pdo->query("SELECT id_tipo_producto FROM tipos_producto WHERE nombre_tipo_producto = 'Derivados Lácteos'")->fetchColumn();

    $stmtProd = $pdo->prepare("INSERT INTO productos (id_tipo_producto, nombre_producto, activo) VALUES (:id_tipo, :nombre, 1) ON DUPLICATE KEY UPDATE nombre_producto = VALUES(nombre_producto)");
    $stmtProd->execute([':id_tipo' => $idLacteos, ':nombre' => 'Kumis CEFA']);
    $stmtProd->execute([':id_tipo' => $idLacteos, ':nombre' => 'Yogur de Café']);
    $stmtProd->execute([':id_tipo' => $idLacteos, ':nombre' => 'Queso Doble Crema']);
    echo "✔ Catálogos académicos, empresas y productos cargados\n";

    // 7. UNIDADES DE MEDIDA Y MÉTODOS ANALÍTICOS
    $unidades = [
        ['simbolo' => 'mg/L', 'nombre' => 'Miligramos por Litro'],
        ['simbolo' => '°C', 'nombre' => 'Grados Celsius'],
        ['simbolo' => 'UPC', 'nombre' => 'Unidades de Platino Cobalto'],
        ['simbolo' => 'UFC/100 mL', 'nombre' => 'Unidades Formadoras de Colonias por 100 mL'],
        ['simbolo' => 'NMP/100 mL', 'nombre' => 'Número Más Probable por 100 mL'],
        ['simbolo' => 'NMP/g', 'nombre' => 'Número Más Probable por gramo'],
        ['simbolo' => 'UFC/g', 'nombre' => 'Unidades Formadoras de Colonias por gramo'],
        ['simbolo' => 'Ausencia/25g', 'nombre' => 'Detección en 25 gramos'],
        ['simbolo' => 'µS/cm', 'nombre' => 'MicroSiemens por centímetro'],
        ['simbolo' => 'Unidades pH', 'nombre' => 'Escala de pH'],
    ];
    $stmtUnidad = $pdo->prepare("INSERT INTO unidades_medida (simbolo_unidad, nombre_unidad) VALUES (:simbolo, :nombre) ON DUPLICATE KEY UPDATE nombre_unidad = VALUES(nombre_unidad)");
    foreach ($unidades as $u) {
        $stmtUnidad->execute($u);
    }

    $metodos = [
        ['nombre' => 'Electrométrico'],
        ['nombre' => 'DPD / Colorimétrico'],
        ['nombre' => 'Filtración por Membrana'],
        ['nombre' => 'Número Más Probable (NMP)'],
        ['nombre' => 'Conductimétrico'],
        ['nombre' => 'Termométrico'],
        ['nombre' => 'Recuento en Placa'],
        ['nombre' => 'Detección de Patógenos'],
    ];
    $stmtMetodo = $pdo->prepare("INSERT INTO metodos_analisis (nombre_metodo, activo) VALUES (:nombre, 1) ON DUPLICATE KEY UPDATE nombre_metodo = VALUES(nombre_metodo)");
    foreach ($metodos as $m) {
        $stmtMetodo->execute($m);
    }

    // 8. RESOLUCIONES Y PARÁMETROS NORMATIVOS (Res. 2115 de 2007)
    $stmtNorma = $pdo->prepare("INSERT INTO normas_resoluciones (numero_nombre_norma, anio_emision, vigente)
                                VALUES (:norma, :anio, 1)
                                ON DUPLICATE KEY UPDATE anio_emision = VALUES(anio_emision)");
    $stmtNorma->execute([':norma' => 'Resolución 2115 de 2007', ':anio' => 2007]);
    $stmtNorma->execute([':norma' => 'Resolución 1804 de 1986', ':anio' => 1986]);
    $stmtNorma->execute([':norma' => 'Resolución 12186 de 1991', ':anio' => 1991]);

    $idNormaAgua = $pdo->query("SELECT id_norma FROM normas_resoluciones WHERE numero_nombre_norma LIKE '%2115%'")->fetchColumn();
    $idUnidadPH = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'Unidades pH'")->fetchColumn();
    $idUnidadMgL = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'mg/L'")->fetchColumn();
    $idUnidadUPC = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'UPC'")->fetchColumn();
    $idUnidadUFC = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'UFC/100 mL'")->fetchColumn();
    $idUnidadC = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = '°C'")->fetchColumn();

    $idMetodoElec = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo = 'Electrométrico'")->fetchColumn();
    $idMetodoDPD = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo LIKE '%DPD%'")->fetchColumn();
    $idMetodoFilt = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo LIKE '%Filtración%'")->fetchColumn();
    $idMetodoTerm = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo LIKE '%Termométrico%'")->fetchColumn();

    $parametrosNormaAgua = [
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadPH, 'metodo' => $idMetodoElec, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'pH', 'tipo_analisis' => 'FISICOQUIMICO',
            'min' => 6.5, 'max' => 9.0, 'ref_texto' => '6.5 - 9.0 Unidades de pH'
        ],
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadMgL, 'metodo' => $idMetodoDPD, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'Cloro Residual Libre', 'tipo_analisis' => 'FISICOQUIMICO',
            'min' => 0.3, 'max' => 2.0, 'ref_texto' => '0.3 - 2.0 mg/L'
        ],
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadUPC, 'metodo' => $idMetodoElec, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'Color Aparente', 'tipo_analisis' => 'FISICOQUIMICO',
            'min' => 0.0, 'max' => 15.0, 'ref_texto' => 'Menor o igual a 15 UPC'
        ],
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadC, 'metodo' => $idMetodoTerm, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'Temperatura de Muestra', 'tipo_analisis' => 'FISICOQUIMICO',
            'min' => null, 'max' => null, 'ref_texto' => 'Referencia in situ'
        ],
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadUFC, 'metodo' => $idMetodoFilt, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'Coliformes Totales', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 0.0, 'ref_texto' => '0 UFC/100 mL'
        ],
        [
            'norma' => $idNormaAgua, 'unidad' => $idUnidadUFC, 'metodo' => $idMetodoFilt, 'tipo_prod' => null,
            'ambito' => 'AGUA', 'nombre' => 'Escherichia coli', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 0.0, 'ref_texto' => '0 UFC/100 mL'
        ],
    ];

    $stmtParam = $pdo->prepare("INSERT INTO parametros_normativos (id_norma, id_unidad, id_metodo_defecto, id_tipo_producto, ambito_aplicacion, nombre_parametro, tipo_analisis, valor_minimo, valor_maximo, valor_referencia_texto, requiere_evaluacion, vigente)
                                VALUES (:norma, :unidad, :metodo, :tipo_prod, :ambito, :nombre, :tipo_analisis, :min, :max, :ref_texto, 1, 1)
                                ON DUPLICATE KEY UPDATE valor_minimo = VALUES(valor_minimo), valor_maximo = VALUES(valor_maximo), valor_referencia_texto = VALUES(valor_referencia_texto)");
    foreach ($parametrosNormaAgua as $pn) {
        $stmtParam->execute([
            ':norma'         => $pn['norma'],
            ':unidad'        => $pn['unidad'],
            ':metodo'        => $pn['metodo'],
            ':tipo_prod'     => $pn['tipo_prod'],
            ':ambito'        => $pn['ambito'],
            ':nombre'        => $pn['nombre'],
            ':tipo_analisis' => $pn['tipo_analisis'],
            ':min'           => $pn['min'],
            ':max'           => $pn['max'],
            ':ref_texto'     => $pn['ref_texto']
        ]);
    }
    $idNorma1804 = $pdo->query("SELECT id_norma FROM normas_resoluciones WHERE numero_nombre_norma LIKE '%1804%'")->fetchColumn();
    $idUnidadUFCg = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'UFC/g'")->fetchColumn();
    $idUnidadNMPg = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'NMP/g'")->fetchColumn();
    $idUnidadAus  = $pdo->query("SELECT id_unidad FROM unidades_medida WHERE simbolo_unidad = 'Ausencia/25g'")->fetchColumn();

    $idMetodoPlaca = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo = 'Recuento en Placa'")->fetchColumn();
    $idMetodoNMP   = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo LIKE '%NMP%'")->fetchColumn();
    $idMetodoPat   = $pdo->query("SELECT id_metodo FROM metodos_analisis WHERE nombre_metodo LIKE '%Detección%'")->fetchColumn();

    $parametrosNormaAlimentos = [
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadUFCg, 'metodo' => $idMetodoPlaca, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Recuento de Mesófilos Aerobios', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 100000.0, 'ref_texto' => '< 100.000 UFC/g'
        ],
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadNMPg, 'metodo' => $idMetodoNMP, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Coliformes Totales en Alimentos', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 100.0, 'ref_texto' => '< 100 NMP/g'
        ],
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadNMPg, 'metodo' => $idMetodoNMP, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Coliformes Fecales en Alimentos', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 10.0, 'ref_texto' => '< 10 NMP/g'
        ],
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadUFCg, 'metodo' => $idMetodoPlaca, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Staphylococcus aureus coagulasa (+)', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 100.0, 'ref_texto' => '< 100 UFC/g'
        ],
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadAus, 'metodo' => $idMetodoPat, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Salmonella sp.', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 0.0, 'ref_texto' => 'Ausencia en 25g'
        ],
        [
            'norma' => $idNorma1804, 'unidad' => $idUnidadUFCg, 'metodo' => $idMetodoPlaca, 'tipo_prod' => $idLacteos,
            'ambito' => 'ALIMENTO', 'nombre' => 'Mohos y Levaduras', 'tipo_analisis' => 'MICROBIOLOGICO',
            'min' => 0.0, 'max' => 500.0, 'ref_texto' => '< 500 UFC/g'
        ],
    ];

    foreach ($parametrosNormaAlimentos as $pn) {
        $stmtParam->execute([
            ':norma'         => $pn['norma'],
            ':unidad'        => $pn['unidad'],
            ':metodo'        => $pn['metodo'],
            ':tipo_prod'     => $pn['tipo_prod'],
            ':ambito'        => $pn['ambito'],
            ':nombre'        => $pn['nombre'],
            ':tipo_analisis' => $pn['tipo_analisis'],
            ':min'           => $pn['min'],
            ':max'           => $pn['max'],
            ':ref_texto'     => $pn['ref_texto']
        ]);
    }
    echo "✔ Parametrización científica de alimentos (Res. 1804 de 1986) configurada\n";

    echo "✔ Parametrización científica y normativa inicial (Res. 2115 de 2007) configurada\n";

    $pdo->commit();
    echo "\n=== CARGA DE DATOS COMPLETADA EXITOSAMENTE ===\n";

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "ERROR EN SEEDER: " . $e->getMessage() . "\n";
    exit(1);
}
