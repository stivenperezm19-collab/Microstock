<?php
/*
 * ============================================================================
 * MODELO: SolicitudEdicion (HU-29, RF-23)
 * ============================================================================
 * Flujo de solicitud y autorización de edición de resultados ya consolidados:
 * - Evita edición directa no autorizada por analistas.
 * - Registro auditado de valor anterior vs. valor nuevo propuesto.
 * - Validación y aprobación exclusiva por usuarios con permiso de firma/aprobación.
 * - Recálculo automático de norma y concepto de aptitud tras aprobación.
 * ============================================================================
 */

class SolicitudEdicion
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Lista todas las solicitudes de edición con filtros de estado y tipo.
     */
    public function listar(array $filtros = []): array
    {
        $sql = "SELECT s.*,
                       us.nombre_completo AS solicitante_nombre, us.correo_electronico AS solicitante_correo,
                       ua.nombre_completo AS autorizador_nombre,
                       -- Datos contextuales si es agua
                       pn_a.nombre_parametro AS parametro_agua, ra.id_muestreo,
                       -- Datos contextuales si es alimento
                       pn_alim.nombre_parametro AS parametro_alimento, ralim.id_muestra_alimento
                FROM solicitudes_edicion_resultados s
                INNER JOIN usuarios us ON s.id_usuario_solicitante = us.id_usuario
                LEFT JOIN usuarios ua ON s.id_usuario_autorizador = ua.id_usuario
                LEFT JOIN resultados_agua ra ON s.id_resultado_agua = ra.id_resultado_agua
                LEFT JOIN parametros_normativos pn_a ON ra.id_parametro_normativo = pn_a.id_parametro_normativo
                LEFT JOIN resultados_alimentos ralim ON s.id_resultado_alimento = ralim.id_resultado_alimento
                LEFT JOIN parametros_normativos pn_alim ON ralim.id_parametro_normativo = pn_alim.id_parametro_normativo
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['estado'])) {
            $sql .= " AND s.estado_solicitud = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        if (!empty($filtros['tipo'])) {
            $sql .= " AND s.tipo_registro = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }

        $sql .= " ORDER BY FIELD(s.estado_solicitud, 'PENDIENTE', 'APROBADA', 'RECHAZADA'), s.fecha_solicitud DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Cuenta solicitudes pendientes para mostrar indicador/badge en el menú.
     */
    public function contarPendientes(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM solicitudes_edicion_resultados WHERE estado_solicitud = 'PENDIENTE'");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Obtiene una solicitud por su ID.
     */
    public function buscarPorId(int $idSolicitud): ?array
    {
        $sql = "SELECT s.*,
                       us.nombre_completo AS solicitante_nombre,
                       ua.nombre_completo AS autorizador_nombre,
                       pn_a.nombre_parametro AS parametro_agua, ra.id_muestreo,
                       pn_alim.nombre_parametro AS parametro_alimento, ralim.id_muestra_alimento
                FROM solicitudes_edicion_resultados s
                INNER JOIN usuarios us ON s.id_usuario_solicitante = us.id_usuario
                LEFT JOIN usuarios ua ON s.id_usuario_autorizador = ua.id_usuario
                LEFT JOIN resultados_agua ra ON s.id_resultado_agua = ra.id_resultado_agua
                LEFT JOIN parametros_normativos pn_a ON ra.id_parametro_normativo = pn_a.id_parametro_normativo
                LEFT JOIN resultados_alimentos ralim ON s.id_resultado_alimento = ralim.id_resultado_alimento
                LEFT JOIN parametros_normativos pn_alim ON ralim.id_parametro_normativo = pn_alim.id_parametro_normativo
                WHERE s.id_solicitud_edicion = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idSolicitud]);
        $solicitud = $stmt->fetch();

        return $solicitud ?: null;
    }

    /**
     * Registra una solicitud de edición para un resultado de agua (HU-29, Escenario 1).
     */
    public function solicitarEdicionAgua(
        int $idResultadoAgua,
        string $valorNuevoPropuesto,
        string $motivo,
        int $idSolicitante
    ): int {
        // Obtener valor actual
        $stmtVal = $this->db->prepare("SELECT resultado_texto, resultado_numerico FROM resultados_agua WHERE id_resultado_agua = :id");
        $stmtVal->execute([':id' => $idResultadoAgua]);
        $res = $stmtVal->fetch();

        if (!$res) {
            throw new InvalidArgumentException("El resultado de agua especificado no existe.");
        }

        $valorAnterior = $res['resultado_texto'] ?: (string)$res['resultado_numerico'];

        $sql = "INSERT INTO solicitudes_edicion_resultados (
                    tipo_registro, id_resultado_agua, id_resultado_alimento,
                    id_usuario_solicitante, valor_anterior, valor_nuevo_propuesto,
                    motivo_solicitud, estado_solicitud
                ) VALUES (
                    'AGUA', :id_res, NULL,
                    :solicitante, :anterior, :nuevo,
                    :motivo, 'PENDIENTE'
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_res'       => $idResultadoAgua,
            ':solicitante'  => $idSolicitante,
            ':anterior'     => $valorAnterior,
            ':nuevo'        => trim($valorNuevoPropuesto),
            ':motivo'       => trim($motivo),
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Registra una solicitud de edición para un resultado de alimentos (HU-29, Escenario 1).
     */
    public function solicitarEdicionAlimento(
        int $idResultadoAlimento,
        string $valorNuevoPropuesto,
        string $motivo,
        int $idSolicitante
    ): int {
        // Obtener valor actual
        $stmtVal = $this->db->prepare("SELECT resultado_texto, resultado_numerico FROM resultados_alimentos WHERE id_resultado_alimento = :id");
        $stmtVal->execute([':id' => $idResultadoAlimento]);
        $res = $stmtVal->fetch();

        if (!$res) {
            throw new InvalidArgumentException("El resultado de alimento especificado no existe.");
        }

        $valorAnterior = $res['resultado_texto'] ?: (string)$res['resultado_numerico'];

        $sql = "INSERT INTO solicitudes_edicion_resultados (
                    tipo_registro, id_resultado_agua, id_resultado_alimento,
                    id_usuario_solicitante, valor_anterior, valor_nuevo_propuesto,
                    motivo_solicitud, estado_solicitud
                ) VALUES (
                    'ALIMENTO', NULL, :id_res,
                    :solicitante, :anterior, :nuevo,
                    :motivo, 'PENDIENTE'
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_res'       => $idResultadoAlimento,
            ':solicitante'  => $idSolicitante,
            ':anterior'     => $valorAnterior,
            ':nuevo'        => trim($valorNuevoPropuesto),
            ':motivo'       => trim($motivo),
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Resuelve una solicitud (APROBADA o RECHAZADA) con actualización atómica y recálculo normativo (HU-29, Escenarios 2 y 3).
     */
    public function resolver(
        int $idSolicitud,
        string $nuevoEstado,
        int $idAutorizador,
        string $observacion
    ): bool {
        if (!in_array($nuevoEstado, ['APROBADA', 'RECHAZADA'])) {
            throw new InvalidArgumentException("Estado de resolución no válido.");
        }

        $solicitud = $this->buscarPorId($idSolicitud);
        if (!$solicitud) {
            throw new RuntimeException("Solicitud de edición no encontrada.");
        }

        if ($solicitud['estado_solicitud'] !== 'PENDIENTE') {
            throw new RuntimeException("La solicitud ya fue resuelta previamente.");
        }

        $this->db->beginTransaction();

        try {
            // Si es aprobada, aplicar el cambio en la tabla correspondiente
            if ($nuevoEstado === 'APROBADA') {
                $nuevoValorTxt = $solicitud['valor_nuevo_propuesto'];
                $nuevoValorNum = is_numeric($nuevoValorTxt) ? (float)$nuevoValorTxt : null;

                if ($solicitud['tipo_registro'] === 'AGUA') {
                    // 1. Obtener parámetro normativo asociado para evaluar límites
                    $stmtInfo = $this->db->prepare("SELECT ra.id_muestreo, pn.valor_minimo, pn.valor_maximo
                                                    FROM resultados_agua ra
                                                    INNER JOIN parametros_normativos pn ON ra.id_parametro_normativo = pn.id_parametro_normativo
                                                    WHERE ra.id_resultado_agua = :id");
                    $stmtInfo->execute([':id' => $solicitud['id_resultado_agua']]);
                    $info = $stmtInfo->fetch();

                    $cumple = true;
                    if ($info && $nuevoValorNum !== null) {
                        if ($info['valor_minimo'] !== null && $nuevoValorNum < (float)$info['valor_minimo']) {
                            $cumple = false;
                        }
                        if ($info['valor_maximo'] !== null && $nuevoValorNum > (float)$info['valor_maximo']) {
                            $cumple = false;
                        }
                    }

                    // 2. Actualizar el resultado en resultados_agua
                    $stmtUpdRes = $this->db->prepare("UPDATE resultados_agua
                                                      SET resultado_numerico = :num,
                                                          resultado_texto = :txt,
                                                          cumple_norma = :cumple
                                                      WHERE id_resultado_agua = :id");
                    $stmtUpdRes->execute([
                        ':num'    => $nuevoValorNum,
                        ':txt'    => $nuevoValorTxt,
                        ':cumple' => $cumple ? 1 : 0,
                        ':id'     => $solicitud['id_resultado_agua'],
                    ]);

                    // 3. Recalcular concepto del reporte de agua si existe
                    if ($info && !empty($info['id_muestreo'])) {
                        $stmtCheck = $this->db->prepare("SELECT COUNT(*) FROM resultados_agua WHERE id_muestreo = :id_mues AND cumple_norma = 0");
                        $stmtCheck->execute([':id_mues' => $info['id_muestreo']]);
                        $noConformes = (int)$stmtCheck->fetchColumn();

                        $nuevoConcepto = ($noConformes > 0) ? 'NO_APTA' : 'APTA';

                        $stmtUpdRep = $this->db->prepare("UPDATE reportes_agua SET concepto_aptitud = :concepto WHERE id_muestreo = :id_mues");
                        $stmtUpdRep->execute([
                            ':concepto' => $nuevoConcepto,
                            ':id_mues'  => $info['id_muestreo'],
                        ]);
                    }

                } else {
                    // ALIMENTO
                    $stmtInfo = $this->db->prepare("SELECT ra.id_muestra_alimento, pn.valor_minimo, pn.valor_maximo
                                                    FROM resultados_alimentos ra
                                                    INNER JOIN parametros_normativos pn ON ra.id_parametro_normativo = pn.id_parametro_normativo
                                                    WHERE ra.id_resultado_alimento = :id");
                    $stmtInfo->execute([':id' => $solicitud['id_resultado_alimento']]);
                    $info = $stmtInfo->fetch();

                    $cumple = true;
                    if ($info && $nuevoValorNum !== null) {
                        if ($info['valor_minimo'] !== null && $nuevoValorNum < (float)$info['valor_minimo']) {
                            $cumple = false;
                        }
                        if ($info['valor_maximo'] !== null && $nuevoValorNum > (float)$info['valor_maximo']) {
                            $cumple = false;
                        }
                    }

                    $stmtUpdRes = $this->db->prepare("UPDATE resultados_alimentos
                                                      SET resultado_numerico = :num,
                                                          resultado_texto = :txt,
                                                          cumple_norma = :cumple
                                                      WHERE id_resultado_alimento = :id");
                    $stmtUpdRes->execute([
                        ':num'    => $nuevoValorNum,
                        ':txt'    => $nuevoValorTxt,
                        ':cumple' => $cumple ? 1 : 0,
                        ':id'     => $solicitud['id_resultado_alimento'],
                    ]);

                    // Recalcular concepto de la muestra de alimento
                    if ($info && !empty($info['id_muestra_alimento'])) {
                        $stmtCheck = $this->db->prepare("SELECT COUNT(*) FROM resultados_alimentos WHERE id_muestra_alimento = :id_mues AND cumple_norma = 0");
                        $stmtCheck->execute([':id_mues' => $info['id_muestra_alimento']]);
                        $noConformes = (int)$stmtCheck->fetchColumn();

                        $nuevoConcepto = ($noConformes > 0) ? 'NO_APTA' : 'APTA';

                        $stmtUpdMues = $this->db->prepare("UPDATE muestras_alimentos SET concepto_aptitud = :concepto WHERE id_muestra_alimento = :id_mues");
                        $stmtUpdMues->execute([
                            ':concepto' => $nuevoConcepto,
                            ':id_mues'  => $info['id_muestra_alimento'],
                        ]);
                    }
                }
            }

            // Actualizar la solicitud
            $sqlUpdSol = "UPDATE solicitudes_edicion_resultados
                          SET estado_solicitud = :estado,
                              id_usuario_autorizador = :autorizador,
                              fecha_resolucion = CURRENT_TIMESTAMP,
                              observacion_autorizador = :obs
                          WHERE id_solicitud_edicion = :id";

            $stmtUpdSol = $this->db->prepare($sqlUpdSol);
            $stmtUpdSol->execute([
                ':estado'      => $nuevoEstado,
                ':autorizador' => $idAutorizador,
                ':obs'         => trim($observacion) ?: null,
                ':id'          => $idSolicitud,
            ]);

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
