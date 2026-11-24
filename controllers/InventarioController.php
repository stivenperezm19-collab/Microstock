<?php
/*
 * ============================================================================
 * CONTROLADOR: InventarioController
 * ============================================================================
 * Historias de Usuario cubiertas:
 * - HU-03: Ficha técnica y consulta (modo auditor solo lectura)
 * - HU-04: Registro y actualización de equipos vs vidriería/recipientes
 * - HU-05: Generación y reimpresión de etiquetas con código QR
 * - HU-08, HU-20: Validación y actualización de estado físico
 * - HU-09: Escáner QR desde móvil y búsqueda alternativa por placa
 * - HU-11: Exportación de inventario en formato descargable (CSV)
 * - HU-22: Baja de equipo con justificación obligatoria y comprobación de préstamos
 * ============================================================================
 */

require_once __DIR__ . '/../models/ElementoInventario.php';
require_once __DIR__ . '/../models/Laboratorio.php';

class InventarioController
{
    private PDO $db;
    private ElementoInventario $modelo;
    private Laboratorio $laboratorioModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new ElementoInventario($conexion);
        $this->laboratorioModelo = new Laboratorio($conexion);
    }

    public function index(): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $filtros = [
            'id_laboratorio'     => trim($_GET['id_laboratorio'] ?? ''),
            'categoria_elemento' => trim($_GET['categoria_elemento'] ?? ''),
            'estado_operativo'   => trim($_GET['estado_operativo'] ?? ''),
            'estado_fisico'      => trim($_GET['estado_fisico'] ?? ''),
            'buscar'             => trim($_GET['buscar'] ?? ''),
            'incluir_bajas'      => !empty($_GET['incluir_bajas']) ? 1 : 0,
        ];

        $elementos    = $this->modelo->listar($filtros);
        $laboratorios = $this->laboratorioModelo->listarTodos();
        $controladorSlug = 'inventario';

        require_once __DIR__ . '/../views/inventario/index.php';
    }

    public function crear(): void
    {
        requierePermiso('INVENTARIO', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/inventario/crear');
            }

            $datos = [
                'id_laboratorio'             => trim($_POST['id_laboratorio'] ?? ''),
                'categoria_elemento'         => trim($_POST['categoria_elemento'] ?? 'EQUIPO_DEVOLUTIVO'),
                'nombre_elemento'            => trim($_POST['nombre_elemento'] ?? ''),
                'codigo_placa_sena'          => trim($_POST['codigo_placa_sena'] ?? ''),
                'cantidad_total'             => (int)($_POST['cantidad_total'] ?? 1),
                'estado_fisico_actual'       => trim($_POST['estado_fisico_actual'] ?? 'BUENO'),
                'observaciones'              => trim($_POST['observaciones'] ?? ''),
                // Ficha técnica (si es equipo)
                'marca'                      => trim($_POST['marca'] ?? ''),
                'modelo'                     => trim($_POST['modelo'] ?? ''),
                'numero_serie'               => trim($_POST['numero_serie'] ?? ''),
                'fecha_adquisicion'          => trim($_POST['fecha_adquisicion'] ?? ''),
                'especificaciones_operacion' => trim($_POST['especificaciones_operacion'] ?? ''),
                'condiciones_conservacion'   => trim($_POST['condiciones_conservacion'] ?? ''),
            ];

            // Validaciones
            if (empty($datos['id_laboratorio']) || empty($datos['nombre_elemento']) || empty($datos['categoria_elemento'])) {
                guardarOld($datos);
                setFlash('danger', 'Laboratorio, nombre y categoría son campos obligatorios.');
                redireccionar('/inventario/crear');
            }

            // Si es equipo, verificar placa SENA no duplicada
            if ($datos['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO') {
                if (!empty($datos['codigo_placa_sena']) && $this->modelo->existePlacaSena($datos['codigo_placa_sena'])) {
                    guardarOld($datos);
                    setFlash('danger', "La placa institucional SENA '{$datos['codigo_placa_sena']}' ya existe en otro equipo.");
                    redireccionar('/inventario/crear');
                }
            } else {
                // Vidriería, cajas Petri y recipientes no exigen placa SENA (HU-04, Escenario 2)
                $datos['codigo_placa_sena'] = null;
                if ($datos['cantidad_total'] < 0) {
                    guardarOld($datos);
                    setFlash('danger', 'La cantidad no puede ser negativa.');
                    redireccionar('/inventario/crear');
                }
            }

            try {
                $idNuevo = $this->modelo->registrar($datos, (int)$_SESSION['usuario_id']);
                limpiarOld();
                setFlash('success', 'Elemento incorporado exitosamente al inventario con código QR asignado.');
                redireccionar("/inventario/ficha/{$idNuevo}");
            } catch (Throwable $e) {
                guardarOld($datos);
                setFlash('danger', 'Error al registrar elemento: ' . $e->getMessage());
                redireccionar('/inventario/crear');
            }
        }

        $laboratorios = $this->laboratorioModelo->listarTodos();
        $controladorSlug = 'inventario';
        require_once __DIR__ . '/../views/inventario/crear.php';
    }

    public function editar(int $idElemento = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_editar');

        $elemento = $this->modelo->obtenerFichaTecnica($idElemento);
        if (!$elemento) {
            setFlash('danger', 'Elemento no encontrado.');
            redireccionar('/inventario');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar("/inventario/editar/{$idElemento}");
            }

            $datos = [
                'id_laboratorio'             => trim($_POST['id_laboratorio'] ?? ''),
                'nombre_elemento'            => trim($_POST['nombre_elemento'] ?? ''),
                'codigo_placa_sena'          => trim($_POST['codigo_placa_sena'] ?? ''),
                'cantidad_total'             => (int)($_POST['cantidad_total'] ?? $elemento['cantidad_total']),
                'observaciones'              => trim($_POST['observaciones'] ?? ''),
                'marca'                      => trim($_POST['marca'] ?? ''),
                'modelo'                     => trim($_POST['modelo'] ?? ''),
                'numero_serie'               => trim($_POST['numero_serie'] ?? ''),
                'fecha_adquisicion'          => trim($_POST['fecha_adquisicion'] ?? ''),
                'especificaciones_operacion' => trim($_POST['especificaciones_operacion'] ?? ''),
                'condiciones_conservacion'   => trim($_POST['condiciones_conservacion'] ?? ''),
            ];

            if (!empty($datos['codigo_placa_sena']) && $this->modelo->existePlacaSena($datos['codigo_placa_sena'], $idElemento)) {
                setFlash('danger', "La placa SENA '{$datos['codigo_placa_sena']}' ya pertenece a otro elemento.");
                redireccionar("/inventario/editar/{$idElemento}");
            }

            try {
                $this->modelo->actualizar($idElemento, $datos, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Elemento actualizado y registrado en trazabilidad.');
                redireccionar("/inventario/ficha/{$idElemento}");
            } catch (Throwable $e) {
                setFlash('danger', 'Error al actualizar: ' . $e->getMessage());
                redireccionar("/inventario/editar/{$idElemento}");
            }
        }

        $laboratorios = $this->laboratorioModelo->listarTodos();
        $controladorSlug = 'inventario';
        require_once __DIR__ . '/../views/inventario/editar.php';
    }

    /**
     * Consulta de ficha técnica integrada (HU-03).
     * Escenario 4: Auditor Externo en modo solo lectura estricto.
     */
    public function ficha(int $idElemento = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $elemento = $this->modelo->obtenerFichaTecnica($idElemento);
        if (!$elemento) {
            setFlash('danger', 'Elemento de inventario no encontrado.');
            redireccionar('/inventario');
        }

        // Determinar si es auditor externo (modo solo lectura estricto)
        $esAuditor = ((int)$_SESSION['id_rol'] === 5 || str_contains(strtolower($_SESSION['nombre_rol'] ?? ''), 'auditor'));

        $controladorSlug = 'inventario';
        require_once __DIR__ . '/../views/inventario/ficha.php';
    }

    /**
     * Etiqueta descargable / imprimible con código QR y placa SENA (HU-05).
     */
    public function etiquetaQr(int $idElemento = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $elemento = $this->modelo->obtenerFichaTecnica($idElemento);
        if (!$elemento) {
            setFlash('danger', 'Elemento no encontrado.');
            redireccionar('/inventario');
        }

        require_once __DIR__ . '/../views/inventario/etiqueta_qr.php';
    }

    /**
     * Escáner QR móvil y búsqueda alternativa por placa (HU-09).
     */
    public function escanear(): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo = trim($_POST['codigo'] ?? '');
            if (!empty($codigo)) {
                $elemento = $this->modelo->buscarPorCodigo($codigo);
                if ($elemento) {
                    redireccionar("/inventario/ficha/{$elemento['id_elemento']}");
                } else {
                    setFlash('warning', "No existe ningún elemento asociado al código o placa ingresada: '{$codigo}'.");
                    redireccionar('/inventario/escanear');
                }
            }
        }

        $controladorSlug = 'inventario';
        require_once __DIR__ . '/../views/inventario/escanear.php';
    }

    /**
     * Actualiza el estado físico desde móvil tras escaneo (HU-08, HU-20).
     */
    public function actualizarEstadoFisico(int $idElemento = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_editar');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $nuevoEstado = trim($_POST['nuevo_estado_fisico'] ?? '');
            $observacion = trim($_POST['observacion_novedad'] ?? '');

            try {
                $this->modelo->actualizarEstadoFisico($idElemento, $nuevoEstado, $observacion, (int)$_SESSION['usuario_id']);
                setFlash('success', "Estado físico actualizado a {$nuevoEstado} y registrado en trazabilidad.");
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
            }
        }

        redireccionar("/inventario/ficha/{$idElemento}");
    }

    /**
     * Baja de equipo con justificación obligatoria (HU-22).
     */
    public function baja(int $idElemento = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_eliminar');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $motivo = trim($_POST['motivo_baja'] ?? '');

            try {
                $this->modelo->darDeBaja($idElemento, $motivo, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Equipo dado de baja exitosamente. Disponibilidad descontada y evento registrado en trazabilidad.');
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
            }
        }

        redireccionar("/inventario/ficha/{$idElemento}");
    }

    /**
     * Exporta el inventario en formato CSV descargable respetando filtros (HU-11).
     */
    public function exportar(): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $filtros = [
            'id_laboratorio'     => trim($_GET['id_laboratorio'] ?? ''),
            'categoria_elemento' => trim($_GET['categoria_elemento'] ?? ''),
            'estado_operativo'   => trim($_GET['estado_operativo'] ?? ''),
            'estado_fisico'      => trim($_GET['estado_fisico'] ?? ''),
            'buscar'             => trim($_GET['buscar'] ?? ''),
            'incluir_bajas'      => !empty($_GET['incluir_bajas']) ? 1 : 0,
        ];

        $elementos = $this->modelo->listar($filtros);

        if (empty($elementos)) {
            setFlash('info', 'No existen registros coincidentes con los filtros para exportar.');
            redireccionar('/inventario');
        }

        $filename = 'Inventario_CEFA_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 para Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Encabezados
        fputcsv($output, [
            'ID', 'Laboratorio', 'Categoría', 'Placa SENA', 'Código QR',
            'Nombre del Elemento', 'Marca', 'Modelo', 'No. Serie',
            'Cantidad Total', 'Cantidad Disponible', 'Estado Físico', 'Estado Operativo'
        ]);

        foreach ($elementos as $e) {
            fputcsv($output, [
                $e['id_elemento'],
                $e['nombre_laboratorio'],
                $e['categoria_elemento'],
                $e['codigo_placa_sena'] ?? 'N/A',
                $e['codigo_qr'],
                $e['nombre_elemento'],
                $e['marca'] ?? 'N/A',
                $e['modelo'] ?? 'N/A',
                $e['numero_serie'] ?? 'N/A',
                $e['cantidad_total'],
                $e['cantidad_disponible'],
                $e['estado_fisico_actual'],
                $e['estado_operativo']
            ]);
        }

        fclose($output);
        exit;
    }
}
