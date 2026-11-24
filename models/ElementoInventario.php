<?php
/*
 * ============================================================================
 * MODELO: ElementoInventario (HU-03, HU-04, HU-05, HU-09, HU-11, HU-20, HU-22)
 * ============================================================================
 * Manejo de inventario multi-laboratorio:
 * - Equipos con placa SENA y ficha técnica integrada (1:1).
 * - Vidriería, cajas Petri y envases controlados por cantidad.
 * - Códigos QR únicos para identificación y escaneo móvil.
 * - Validación y actualización de estado físico (Bueno, Regular, Malo).
 * - Baja de equipos con justificación obligatoria y bloqueo si hay préstamos.
 * - Trazabilidad automática inmutable en cada mutación.
 * ============================================================================
 */

require_once __DIR__ . '/Trazabilidad.php';

class ElementoInventario
{
    private PDO $db;
    private Trazabilidad $trazabilidad;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->trazabilidad = new Trazabilidad($conexion);
    }

    /**
     * Lista elementos con filtros dinámicos (laboratorio, categoría, estado operativo, estado físico, búsqueda).
     */
    public function listar(array $filtros = []): array
    {
        $sql = "SELECT e.*, l.nombre_laboratorio,
                       ft.marca, ft.modelo, ft.numero_serie,
                       (SELECT COUNT(*) FROM prestamos_equipos p WHERE p.id_elemento = e.id_elemento AND p.estado_prestamo = 'ACTIVO') AS prestamos_activos,
                       (SELECT COUNT(*) FROM mantenimientos_equipos m WHERE m.id_elemento = e.id_elemento AND m.alerta_activa = 1) AS alertas_mantenimiento
                FROM elementos_inventario e
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                LEFT JOIN fichas_tecnicas_equipos ft ON e.id_elemento = ft.id_elemento
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['id_laboratorio'])) {
            $sql .= " AND e.id_laboratorio = :id_lab";
            $params[':id_lab'] = (int)$filtros['id_laboratorio'];
        }

        if (!empty($filtros['categoria_elemento'])) {
            $sql .= " AND e.categoria_elemento = :categoria";
            $params[':categoria'] = $filtros['categoria_elemento'];
        }

        if (!empty($filtros['estado_operativo'])) {
            $sql .= " AND e.estado_operativo = :est_op";
            $params[':est_op'] = $filtros['estado_operativo'];
        }

        if (!empty($filtros['estado_fisico'])) {
            $sql .= " AND e.estado_fisico_actual = :est_fis";
            $params[':est_fis'] = $filtros['estado_fisico'];
        }

        if (isset($filtros['activo']) && $filtros['activo'] !== '') {
            $sql .= " AND e.activo = :activo";
            $params[':activo'] = (int)$filtros['activo'];
        } else {
            // Por defecto solo activos a menos que se pidan todos
            if (empty($filtros['incluir_bajas'])) {
                $sql .= " AND e.activo = 1";
            }
        }

        if (!empty($filtros['buscar'])) {
            $sql .= " AND (e.nombre_elemento LIKE :buscar 
                       OR e.codigo_placa_sena LIKE :buscar 
                       OR e.codigo_qr LIKE :buscar 
                       OR ft.marca LIKE :buscar 
                       OR ft.modelo LIKE :buscar 
                       OR ft.numero_serie LIKE :buscar)";
            $params[':buscar'] = '%' . $filtros['buscar'] . '%';
        }

        $sql .= " ORDER BY e.id_elemento DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Consulta ficha técnica integrada de un elemento (HU-03).
     */
    public function obtenerFichaTecnica(int $idElemento): ?array
    {
        $sql = "SELECT e.*, l.nombre_laboratorio, l.descripcion_ambiente,
                       u.nombre_completo AS responsable_laboratorio,
                       ft.marca, ft.modelo, ft.numero_serie, ft.fecha_adquisicion,
                       ft.especificaciones_operacion, ft.condiciones_conservacion, ft.actualizado_en
                FROM elementos_inventario e
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                INNER JOIN usuarios u ON l.id_usuario_responsable = u.id_usuario
                LEFT JOIN fichas_tecnicas_equipos ft ON e.id_elemento = ft.id_elemento
                WHERE e.id_elemento = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idElemento]);

        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Búsqueda rápida por placa SENA o código QR (HU-03 Escenario 2, HU-09).
     */
    public function buscarPorCodigo(string $codigo): ?array
    {
        $codigoLimpio = trim($codigo);
        $sql = "SELECT e.*, l.nombre_laboratorio,
                       ft.marca, ft.modelo, ft.numero_serie, ft.especificaciones_operacion, ft.condiciones_conservacion
                FROM elementos_inventario e
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                LEFT JOIN fichas_tecnicas_equipos ft ON e.id_elemento = ft.id_elemento
                WHERE e.codigo_qr = :cod_qr OR e.codigo_placa_sena = :cod_placa
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cod_qr'    => $codigoLimpio,
            ':cod_placa' => $codigoLimpio,
        ]);

        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Valida si una placa SENA ya existe en otro equipo (HU-04, Escenario 3).
     */
    public function existePlacaSena(string $placa, ?int $excluirId = null): bool
    {
        $placaLimpia = trim($placa);
        if ($placaLimpia === '') {
            return false;
        }

        $sql = "SELECT id_elemento FROM elementos_inventario WHERE codigo_placa_sena = :placa";
        if ($excluirId !== null) {
            $sql .= " AND id_elemento <> :excluir";
        }
        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $params = [':placa' => $placaLimpia];
        if ($excluirId !== null) {
            $params[':excluir'] = $excluirId;
        }
        $stmt->execute($params);

        return (bool)$stmt->fetchColumn();
    }

    /**
     * Genera un código QR único alfanumérico para el elemento (HU-05).
     */
    public function generarCodigoQRUnico(int $idLaboratorio, string $categoria): string
    {
        $prefijo = match ($categoria) {
            'EQUIPO_DEVOLUTIVO' => 'EQ',
            'MOBILIARIO'        => 'MB',
            'VIDRIERIA'         => 'VD',
            'CAJA_PETRI'        => 'CP',
            'RECIPIENTE_ENVASE' => 'RC',
            default             => 'EL'
        };

        do {
            $aleatorio = strtoupper(bin2hex(random_bytes(4)));
            $codigoQR = "CEFA-L{$idLaboratorio}-{$prefijo}-{$aleatorio}";

            $stmt = $this->db->prepare("SELECT id_elemento FROM elementos_inventario WHERE codigo_qr = :qr LIMIT 1");
            $stmt->execute([':qr' => $codigoQR]);
            $existe = (bool)$stmt->fetchColumn();
        } while ($existe);

        return $codigoQR;
    }

    /**
     * Registra un nuevo equipo o material en el inventario con trazabilidad (HU-04).
     */
    public function registrar(array $datos, int $idUsuarioEnSesion): int
    {
        $this->db->beginTransaction();

        try {
            $idLab      = (int)$datos['id_laboratorio'];
            $categoria  = $datos['categoria_elemento'];
            $nombre     = trim($datos['nombre_elemento']);
            $placaSena  = !empty($datos['codigo_placa_sena']) ? trim($datos['codigo_placa_sena']) : null;
            $codigoQR   = !empty($datos['codigo_qr']) ? trim($datos['codigo_qr']) : $this->generarCodigoQRUnico($idLab, $categoria);
            $cantTotal  = max(0, (int)($datos['cantidad_total'] ?? 1));
            $cantDisp   = $cantTotal; // Al registrar, cantidad disponible es igual a total
            $estadoFis  = $datos['estado_fisico_actual'] ?? 'BUENO';
            $observ     = !empty($datos['observaciones']) ? trim($datos['observaciones']) : null;

            // Para equipos devolutivos la cantidad total es 1 por placa institucional
            if ($categoria === 'EQUIPO_DEVOLUTIVO') {
                $cantTotal = 1;
                $cantDisp  = 1;
            }

            $sql = "INSERT INTO elementos_inventario (
                        id_laboratorio, codigo_placa_sena, codigo_qr, nombre_elemento,
                        categoria_elemento, cantidad_total, cantidad_disponible,
                        estado_fisico_actual, estado_operativo, activo, observaciones
                    ) VALUES (
                        :id_lab, :placa, :qr, :nombre,
                        :cat, :cant_tot, :cant_disp,
                        :est_fis, 'DISPONIBLE', 1, :obs
                    )";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_lab'    => $idLab,
                ':placa'     => $placaSena,
                ':qr'        => $codigoQR,
                ':nombre'    => $nombre,
                ':cat'       => $categoria,
                ':cant_tot'  => $cantTotal,
                ':cant_disp' => $cantDisp,
                ':est_fis'   => $estadoFis,
                ':obs'       => $observ,
            ]);

            $idElemento = (int)$this->db->lastInsertId();

            // Si es equipo, registrar su ficha técnica obligatoria
            if ($categoria === 'EQUIPO_DEVOLUTIVO') {
                $sqlFicha = "INSERT INTO fichas_tecnicas_equipos (
                                id_elemento, marca, modelo, numero_serie,
                                fecha_adquisicion, especificaciones_operacion, condiciones_conservacion
                             ) VALUES (
                                :id_elem, :marca, :modelo, :serie,
                                :fecha_adq, :espec, :cond
                             )";

                $stmtFicha = $this->db->prepare($sqlFicha);
                $stmtFicha->execute([
                    ':id_elem'   => $idElemento,
                    ':marca'     => trim($datos['marca'] ?? 'GENÉRICA'),
                    ':modelo'    => !empty($datos['modelo']) ? trim($datos['modelo']) : null,
                    ':serie'     => !empty($datos['numero_serie']) ? trim($datos['numero_serie']) : null,
                    ':fecha_adq' => !empty($datos['fecha_adquisicion']) ? $datos['fecha_adquisicion'] : null,
                    ':espec'     => trim($datos['especificaciones_operacion'] ?? 'Operación estándar según manual de laboratorio CEFA.'),
                    ':cond'      => !empty($datos['condiciones_conservacion']) ? trim($datos['condiciones_conservacion']) : null,
                ]);
            }

            // Registrar ALTA en trazabilidad inmutable (HU-04, Escenario 1 y 2)
            $detalleTrazabilidad = "Alta de elemento en inventario. Categoría: {$categoria}. Cantidad: {$cantTotal}. Estado inicial: {$estadoFis}.";
            if ($placaSena) {
                $detalleTrazabilidad .= " Placa SENA: {$placaSena}.";
            }

            $this->trazabilidad->registrar(
                $idElemento,
                $idUsuarioEnSesion,
                'ALTA',
                $detalleTrazabilidad,
                $cantTotal,
                $estadoFis
            );

            $this->db->commit();
            return $idElemento;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza información de un elemento e incorpora evento en trazabilidad (HU-04, Escenario 4).
     */
    public function actualizar(int $idElemento, array $datos, int $idUsuarioEnSesion): bool
    {
        $this->db->beginTransaction();

        try {
            $anterior = $this->obtenerFichaTecnica($idElemento);
            if (!$anterior) {
                throw new Exception("El elemento a actualizar no existe.");
            }

            $idLab     = (int)$datos['id_laboratorio'];
            $nombre    = trim($datos['nombre_elemento']);
            $placaSena = !empty($datos['codigo_placa_sena']) ? trim($datos['codigo_placa_sena']) : null;
            $cantTotal = max(0, (int)($datos['cantidad_total'] ?? $anterior['cantidad_total']));
            $observ    = !empty($datos['observaciones']) ? trim($datos['observaciones']) : null;

            // Recalcular cantidad disponible respetando la diferencia de stock total
            $diferencia = $cantTotal - (int)$anterior['cantidad_total'];
            $cantDisp   = max(0, (int)$anterior['cantidad_disponible'] + $diferencia);
            if ($cantDisp > $cantTotal) {
                $cantDisp = $cantTotal;
            }

            $sql = "UPDATE elementos_inventario SET
                        id_laboratorio = :id_lab,
                        codigo_placa_sena = :placa,
                        nombre_elemento = :nombre,
                        cantidad_total = :cant_tot,
                        cantidad_disponible = :cant_disp,
                        observaciones = :obs
                    WHERE id_elemento = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_lab'    => $idLab,
                ':placa'     => $placaSena,
                ':nombre'    => $nombre,
                ':cant_tot'  => $cantTotal,
                ':cant_disp' => $cantDisp,
                ':obs'       => $observ,
                ':id'        => $idElemento,
            ]);

            // Actualizar ficha técnica si aplica
            if ($anterior['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO') {
                $sqlFicha = "INSERT INTO fichas_tecnicas_equipos (
                                id_elemento, marca, modelo, numero_serie, fecha_adquisicion,
                                especificaciones_operacion, condiciones_conservacion
                             ) VALUES (
                                :id, :marca, :modelo, :serie, :fecha_adq, :espec, :cond
                             ) ON DUPLICATE KEY UPDATE
                                marca = VALUES(marca), modelo = VALUES(modelo), numero_serie = VALUES(numero_serie),
                                fecha_adquisicion = VALUES(fecha_adquisicion), especificaciones_operacion = VALUES(especificaciones_operacion),
                                condiciones_conservacion = VALUES(condiciones_conservacion)";

                $stmtFicha = $this->db->prepare($sqlFicha);
                $stmtFicha->execute([
                    ':id'        => $idElemento,
                    ':marca'     => trim($datos['marca'] ?? $anterior['marca'] ?? 'GENÉRICA'),
                    ':modelo'    => !empty($datos['modelo']) ? trim($datos['modelo']) : null,
                    ':serie'     => !empty($datos['numero_serie']) ? trim($datos['numero_serie']) : null,
                    ':fecha_adq' => !empty($datos['fecha_adquisicion']) ? $datos['fecha_adquisicion'] : null,
                    ':espec'     => trim($datos['especificaciones_operacion'] ?? 'Estándar'),
                    ':cond'      => !empty($datos['condiciones_conservacion']) ? trim($datos['condiciones_conservacion']) : null,
                ]);
            }

            // Trazabilidad de MODIFICACION
            $this->trazabilidad->registrar(
                $idElemento,
                $idUsuarioEnSesion,
                'MODIFICACION',
                "Actualización de datos generales/técnicos del elemento por usuario en sesión.",
                $cantTotal,
                $anterior['estado_fisico_actual']
            );

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza el estado físico de un equipo (Bueno, Regular, Malo) (HU-08, HU-20).
     */
    public function actualizarEstadoFisico(
        int $idElemento,
        string $nuevoEstadoFisico,
        string $observacionNovedad,
        int $idUsuarioEnSesion
    ): bool {
        if (!in_array($nuevoEstadoFisico, ['BUENO', 'REGULAR', 'MALO'])) {
            throw new InvalidArgumentException("Estado físico inválido. Debe ser BUENO, REGULAR o MALO.");
        }

        // Si es regular o malo, la observación es obligatoria (HU-08 Escenario 2, HU-20 Escenario 3)
        if (in_array($nuevoEstadoFisico, ['REGULAR', 'MALO']) && empty(trim($observacionNovedad))) {
            throw new InvalidArgumentException("La descripción de la novedad es obligatoria cuando el estado es Regular o Malo.");
        }

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("UPDATE elementos_inventario SET estado_fisico_actual = :estado WHERE id_elemento = :id");
            $stmt->execute([
                ':estado' => $nuevoEstadoFisico,
                ':id'     => $idElemento,
            ]);

            $detalle = "Validación física registrada: {$nuevoEstadoFisico}.";
            if (!empty($observacionNovedad)) {
                $detalle .= " Detalle de novedad: " . trim($observacionNovedad);
            }

            $this->trazabilidad->registrar(
                $idElemento,
                $idUsuarioEnSesion,
                'VALIDACION_FISICA',
                $detalle,
                1,
                $nuevoEstadoFisico
            );

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Da de baja un equipo por daño irreparable o fin de vida útil (HU-22).
     * Reglas:
     * 1. Impedimento de baja si hay préstamos activos (Escenario 2).
     * 2. Motivo obligatorio (Escenario 3).
     * 3. Cambia estado_operativo a 'DADO_DE_BAJA', activo = 0, cantidad_disponible = 0 (Escenario 1).
     * 4. Registro inmutable en trazabilidad.
     */
    public function darDeBaja(int $idElemento, string $motivoBaja, int $idUsuarioEnSesion): bool
    {
        $motivoLimpio = trim($motivoBaja);
        if (empty($motivoLimpio)) {
            throw new InvalidArgumentException("El motivo de la baja es obligatorio antes de proceder.");
        }

        // Verificar si tiene préstamos activos pendientes
        $stmtPrestamos = $this->db->prepare("SELECT COUNT(*) FROM prestamos_equipos WHERE id_elemento = :id AND estado_prestamo = 'ACTIVO'");
        $stmtPrestamos->execute([':id' => $idElemento]);
        if ((int)$stmtPrestamos->fetchColumn() > 0) {
            throw new RuntimeException("No es posible dar de baja el equipo porque tiene un préstamo activo sin devolver. Registre primero la devolución.");
        }

        $this->db->beginTransaction();

        try {
            // Cumplir con chk_elementos_baja_consistente: estado_operativo = 'DADO_DE_BAJA' AND activo = FALSE AND cantidad_disponible = 0
            $sql = "UPDATE elementos_inventario SET
                        estado_operativo = 'DADO_DE_BAJA',
                        activo = 0,
                        cantidad_disponible = 0,
                        observaciones = CONCAT(COALESCE(observaciones, ''), '\n[BAJA]: ', :motivo)
                    WHERE id_elemento = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':motivo' => $motivoLimpio,
                ':id'     => $idElemento,
            ]);

            $this->trazabilidad->registrar(
                $idElemento,
                $idUsuarioEnSesion,
                'BAJA',
                "Baja definitiva del elemento por: {$motivoLimpio}",
                0,
                'MALO'
            );

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
