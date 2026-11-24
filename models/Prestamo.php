<?php
/*
 * ============================================================================
 * MODELO: Prestamo (HU-06, HU-07, HU-08, HU-18)
 * ============================================================================
 * Gestión de préstamos individuales y múltiples, control de stock disponible,
 * validación obligatoria de estado físico (Bueno, Regular, Malo),
 * registro de devoluciones con evidencia auditable y detección de préstamos vencidos.
 * ============================================================================
 */

require_once __DIR__ . '/Trazabilidad.php';

class Prestamo
{
    private PDO $db;
    private Trazabilidad $trazabilidad;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->trazabilidad = new Trazabilidad($conexion);
    }

    /**
     * Lista préstamos con filtros (estado: ACTIVO, DEVUELTO, VENCIDO).
     */
    public function listar(array $filtros = []): array
    {
        $sql = "SELECT p.*,
                       e.nombre_elemento, e.codigo_placa_sena, e.codigo_qr, e.categoria_elemento,
                       l.nombre_laboratorio,
                       us.nombre_completo AS solicitante_nombre, us.documento_identidad AS solicitante_doc,
                       ue.nombre_completo AS entrega_nombre,
                       ur.nombre_completo AS recibe_nombre,
                       CASE 
                           WHEN p.estado_prestamo = 'ACTIVO' AND p.fecha_compromiso_devolucion < NOW() THEN 'VENCIDO'
                           ELSE p.estado_prestamo 
                       END AS estado_calculado,
                       TIMESTAMPDIFF(MINUTE, p.fecha_compromiso_devolucion, NOW()) AS minutos_retraso
                FROM prestamos_equipos p
                INNER JOIN elementos_inventario e ON p.id_elemento = e.id_elemento
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                INNER JOIN usuarios us ON p.id_usuario_solicitante = us.id_usuario
                INNER JOIN usuarios ue ON p.id_usuario_entrega = ue.id_usuario
                LEFT JOIN usuarios ur ON p.id_usuario_recibe_devolucion = ur.id_usuario
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['estado'])) {
            if ($filtros['estado'] === 'VENCIDOS') {
                $sql .= " AND p.estado_prestamo = 'ACTIVO' AND p.fecha_compromiso_devolucion < NOW()";
            } elseif ($filtros['estado'] === 'ACTIVOS_VIGENTES') {
                $sql .= " AND p.estado_prestamo = 'ACTIVO' AND p.fecha_compromiso_devolucion >= NOW()";
            } else {
                $sql .= " AND p.estado_prestamo = :estado";
                $params[':estado'] = $filtros['estado'];
            }
        }

        if (!empty($filtros['id_elemento'])) {
            $sql .= " AND p.id_elemento = :id_elem";
            $params[':id_elem'] = (int)$filtros['id_elemento'];
        }

        if (!empty($filtros['id_laboratorio'])) {
            $sql .= " AND e.id_laboratorio = :id_lab";
            $params[':id_lab'] = (int)$filtros['id_laboratorio'];
        }

        $sql .= " ORDER BY p.id_prestamo DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Consulta préstamos vencidos (HU-18).
     */
    public function listarVencidos(): array
    {
        return $this->listar(['estado' => 'VENCIDOS']);
    }

    /**
     * Busca un préstamo por su ID.
     */
    public function buscarPorId(int $idPrestamo): ?array
    {
        $sql = "SELECT p.*,
                       e.nombre_elemento, e.codigo_placa_sena, e.codigo_qr, e.categoria_elemento,
                       e.estado_fisico_actual, e.cantidad_disponible,
                       l.nombre_laboratorio,
                       us.nombre_completo AS solicitante_nombre,
                       ue.nombre_completo AS entrega_nombre,
                       ur.nombre_completo AS recibe_nombre
                FROM prestamos_equipos p
                INNER JOIN elementos_inventario e ON p.id_elemento = e.id_elemento
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                INNER JOIN usuarios us ON p.id_usuario_solicitante = us.id_usuario
                INNER JOIN usuarios ue ON p.id_usuario_entrega = ue.id_usuario
                LEFT JOIN usuarios ur ON p.id_usuario_recibe_devolucion = ur.id_usuario
                WHERE p.id_prestamo = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idPrestamo]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Registra un préstamo individual o conjunto (HU-06).
     *
     * @param array $items Array de ['id_elemento' => X, 'cantidad' => Y, 'estado_fisico' => Z, 'obs' => W]
     * @param int   $idSolicitante ID del usuario solicitante
     * @param int   $idEntrega ID del usuario en sesión que entrega
     * @param string $fechaCompromiso Fecha y hora límite de devolución
     */
    public function registrarPrestamoMultiple(
        array $items,
        int $idSolicitante,
        int $idEntrega,
        string $fechaCompromiso
    ): string {
        if (empty($items)) {
            throw new InvalidArgumentException("Debe seleccionar al menos un elemento para el préstamo.");
        }

        $codigoGrupo = strtoupper(bin2hex(random_bytes(8))); // Código agrupador UUID/Hex

        $this->db->beginTransaction();

        try {
            foreach ($items as $item) {
                $idElem    = (int)$item['id_elemento'];
                $cant      = max(1, (int)($item['cantidad'] ?? 1));
                $estadoFis = $item['estado_fisico_entrega'] ?? 'BUENO';
                $obs       = !empty($item['observacion_validacion_entrega']) ? trim($item['observacion_validacion_entrega']) : null;

                // 1. Verificar existencia y stock disponible
                $stmtElem = $this->db->prepare("SELECT * FROM elementos_inventario WHERE id_elemento = :id FOR UPDATE");
                $stmtElem->execute([':id' => $idElem]);
                $elemento = $stmtElem->fetch();

                if (!$elemento) {
                    throw new RuntimeException("Elemento #{$idElem} no existe.");
                }

                if (!$elemento['activo'] || $elemento['estado_operativo'] === 'DADO_DE_BAJA') {
                    throw new RuntimeException("El elemento '{$elemento['nombre_elemento']}' está dado de baja o inactivo.");
                }

                if ($elemento['estado_operativo'] === 'EN_MANTENIMIENTO') {
                    throw new RuntimeException("El elemento '{$elemento['nombre_elemento']}' se encuentra en mantenimiento bloqueante.");
                }

                if ($elemento['cantidad_disponible'] < $cant) {
                    throw new RuntimeException("Stock insuficiente para '{$elemento['nombre_elemento']}'. Disponible: {$elemento['cantidad_disponible']}, Solicitado: {$cant}.");
                }

                // 2. Insertar préstamo individual
                $sqlInsert = "INSERT INTO prestamos_equipos (
                                codigo_grupo_prestamo, id_elemento, id_usuario_solicitante,
                                id_usuario_entrega, cantidad_prestada, fecha_hora_prestamo,
                                fecha_compromiso_devolucion, estado_fisico_entrega,
                                observacion_validacion_entrega, estado_prestamo
                              ) VALUES (
                                :grupo, :id_elem, :solicitante,
                                :entrega, :cant, CURRENT_TIMESTAMP,
                                :f_comp, :est_fis,
                                :obs, 'ACTIVO'
                              )";

                $stmtInsert = $this->db->prepare($sqlInsert);
                $stmtInsert->execute([
                    ':grupo'       => $codigoGrupo,
                    ':id_elem'     => $idElem,
                    ':solicitante' => $idSolicitante,
                    ':entrega'     => $idEntrega,
                    ':cant'        => $cant,
                    ':f_comp'      => $fechaCompromiso,
                    ':est_fis'     => $estadoFis,
                    ':obs'         => $obs,
                ]);

                // 3. Descontar cantidad disponible del elemento
                $nuevoDisp = $elemento['cantidad_disponible'] - $cant;
                $nuevoEstadoOp = ($elemento['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO') ? 'PRESTADO' : $elemento['estado_operativo'];

                $stmtUpdateElem = $this->db->prepare("UPDATE elementos_inventario SET 
                                                        cantidad_disponible = :cant_disp,
                                                        estado_operativo = :est_op,
                                                        estado_fisico_actual = :est_fis
                                                      WHERE id_elemento = :id");
                $stmtUpdateElem->execute([
                    ':cant_disp' => $nuevoDisp,
                    ':est_op'    => $nuevoEstadoOp,
                    ':est_fis'   => $estadoFis,
                    ':id'        => $idElem,
                ]);

                // 4. Registrar en trazabilidad inmutable (HU-06 Escenario 1)
                $detalleTraz = "Préstamo de {$cant} unidad(es). Solicitante ID: {$idSolicitante}. Estado de entrega: {$estadoFis}. Límite: {$fechaCompromiso}.";
                if ($obs) {
                    $detalleTraz .= " Novedad entrega: {$obs}";
                }

                $this->trazabilidad->registrar(
                    $idElem,
                    $idEntrega,
                    'PRESTAMO',
                    $detalleTraz,
                    $cant,
                    $estadoFis
                );
            }

            $this->db->commit();
            return $codigoGrupo;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Registra la devolución de un préstamo (HU-07, HU-08).
     *
     * @param int    $idPrestamo ID del préstamo
     * @param int    $idReceptor ID del usuario en sesión que recibe
     * @param string $estadoFisicoDevolucion BUENO, REGULAR, MALO
     * @param string $observacionDevolucion Obligatoria si es Regular o Malo
     */
    public function registrarDevolucion(
        int $idPrestamo,
        int $idReceptor,
        string $estadoFisicoDevolucion,
        string $observacionDevolucion = ''
    ): bool {
        $prestamo = $this->buscarPorId($idPrestamo);
        if (!$prestamo) {
            throw new RuntimeException("Préstamo no encontrado.");
        }

        if ($prestamo['estado_prestamo'] !== 'ACTIVO') {
            throw new RuntimeException("El préstamo ya se encuentra cerrado / devuelto.");
        }

        if (!in_array($estadoFisicoDevolucion, ['BUENO', 'REGULAR', 'MALO'])) {
            throw new InvalidArgumentException("Debe seleccionar un estado físico válido (Bueno, Regular o Malo).");
        }

        // Observación obligatoria ante falla o daño (HU-08 Escenario 2)
        if (in_array($estadoFisicoDevolucion, ['REGULAR', 'MALO']) && empty(trim($observacionDevolucion))) {
            throw new InvalidArgumentException("La observación es obligatoria cuando el estado de devolución es Regular o Malo.");
        }

        $this->db->beginTransaction();

        try {
            // 1. Cerrar préstamo con datos del receptor y fecha real
            $sqlPrestamo = "UPDATE prestamos_equipos SET
                                id_usuario_recibe_devolucion = :id_receptor,
                                fecha_hora_devolucion_real = CURRENT_TIMESTAMP,
                                estado_fisico_devolucion = :est_fis,
                                observacion_validacion_devolucion = :obs,
                                estado_prestamo = 'DEVUELTO'
                            WHERE id_prestamo = :id";

            $stmtP = $this->db->prepare($sqlPrestamo);
            $stmtP->execute([
                ':id_receptor' => $idReceptor,
                ':est_fis'     => $estadoFisicoDevolucion,
                ':obs'         => !empty($observacionDevolucion) ? trim($observacionDevolucion) : null,
                ':id'          => $idPrestamo,
            ]);

            // 2. Restablecer cantidad disponible
            $idElem = (int)$prestamo['id_elemento'];
            $stmtElem = $this->db->prepare("SELECT * FROM elementos_inventario WHERE id_elemento = :id FOR UPDATE");
            $stmtElem->execute([':id' => $idElem]);
            $elem = $stmtElem->fetch();

            $nuevaCantDisp = min((int)$elem['cantidad_total'], (int)$elem['cantidad_disponible'] + (int)$prestamo['cantidad_prestada']);

            // Si el equipo se devuelve en estado MALO con daño que impide operación (HU-07, Escenario 4):
            // restringir operatividad a EN_MANTENIMIENTO
            $nuevoEstadoOp = 'DISPONIBLE';
            if ($estadoFisicoDevolucion === 'MALO') {
                $nuevoEstadoOp = 'EN_MANTENIMIENTO';
            }

            $stmtUpd = $this->db->prepare("UPDATE elementos_inventario SET
                                            cantidad_disponible = :cant_disp,
                                            estado_fisico_actual = :est_fis,
                                            estado_operativo = :est_op
                                           WHERE id_elemento = :id");
            $stmtUpd->execute([
                ':cant_disp' => $nuevaCantDisp,
                ':est_fis'   => $estadoFisicoDevolucion,
                ':est_op'    => $nuevoEstadoOp,
                ':id'        => $idElem,
            ]);

            // 3. Trazabilidad con comparación entre entrega y devolución (HU-08 Escenario 4)
            $detalleTraz = "Devolución registrada por {$idReceptor}. Cantidad devuelta: {$prestamo['cantidad_prestada']}. "
                         . "Estado entrega: {$prestamo['estado_fisico_entrega']} → Estado devolución: {$estadoFisicoDevolucion}.";
            if (!empty($observacionDevolucion)) {
                $detalleTraz .= " Observación de recepción: " . trim($observacionDevolucion);
            }

            // Marcar si hubo retraso en la entrega (HU-07 Escenario 3)
            if ($prestamo['fecha_compromiso_devolucion'] < date('Y-m-d H:i:s')) {
                $detalleTraz .= " [ALERTA: Devolución tardía fuera del plazo establecido].";
            }

            $this->trazabilidad->registrar(
                $idElem,
                $idReceptor,
                'DEVOLUCION',
                $detalleTraz,
                (int)$prestamo['cantidad_prestada'],
                $estadoFisicoDevolucion
            );

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
