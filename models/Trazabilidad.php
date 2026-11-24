<?php
/*
 * ============================================================================
 * MODELO: Trazabilidad (HU-10, RF-15)
 * ============================================================================
 * Bitácora automática, cronológica e INMUTABLE de cada equipo/elemento del inventario.
 * Registra: ALTA, MODIFICACION, PRESTAMO, DEVOLUCION, VALIDACION_FISICA, MANTENIMIENTO, BAJA.
 * REGLA: No existen métodos de edición ni eliminación (solo INSERT y SELECT).
 * ============================================================================
 */

class Trazabilidad
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Registra un nuevo evento inmutable en la bitácora (HU-10, HU-04, HU-06, HU-07, HU-15, HU-22).
     */
    public function registrar(
        int $idElemento,
        int $idUsuarioEjecutor,
        string $tipoOperacion,
        string $motivoDetalle,
        int $cantidadAfectada = 1,
        ?string $estadoFisico = null
    ): int {
        $sql = "INSERT INTO trazabilidad_equipos (
                    id_elemento, id_usuario_ejecutor, tipo_operacion, 
                    fecha_hora_operacion, cantidad_afectada, estado_fisico_registrado, 
                    motivo_detalle, notificacion_enviada
                ) VALUES (
                    :id_elem, :id_user, :tipo_op, 
                    CURRENT_TIMESTAMP, :cant, :estado_fis, 
                    :motivo, 0
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_elem'    => $idElemento,
            ':id_user'    => $idUsuarioEjecutor,
            ':tipo_op'    => $tipoOperacion,
            ':cant'       => max(0, $cantidadAfectada),
            ':estado_fis' => $estadoFisico,
            ':motivo'     => trim($motivoDetalle),
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Consulta cronológica completa de eventos de un equipo (HU-10, Escenarios 1 y 2).
     */
    public function listarPorElemento(int $idElemento, array $filtros = []): array
    {
        $sql = "SELECT t.*, u.nombre_completo AS ejecutor_nombre, u.titulo_cargo AS ejecutor_cargo,
                       e.nombre_elemento, e.codigo_placa_sena, e.codigo_qr
                FROM trazabilidad_equipos t
                INNER JOIN usuarios u ON t.id_usuario_ejecutor = u.id_usuario
                INNER JOIN elementos_inventario e ON t.id_elemento = e.id_elemento
                WHERE t.id_elemento = :id_elem";

        $params = [':id_elem' => $idElemento];

        if (!empty($filtros['tipo_operacion'])) {
            $sql .= " AND t.tipo_operacion = :tipo_op";
            $params[':tipo_op'] = $filtros['tipo_operacion'];
        }

        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND DATE(t.fecha_hora_operacion) >= :fecha_desde";
            $params[':fecha_desde'] = $filtros['fecha_desde'];
        }

        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND DATE(t.fecha_hora_operacion) <= :fecha_hasta";
            $params[':fecha_hasta'] = $filtros['fecha_hasta'];
        }

        $sql .= " ORDER BY t.fecha_hora_operacion DESC, t.id_trazabilidad DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Listado general de auditoría para todo el inventario (para Gestor, Administrador y Auditor Externo).
     */
    public function listarGeneral(int $limite = 100): array
    {
        $sql = "SELECT t.*, u.nombre_completo AS ejecutor_nombre,
                       e.nombre_elemento, e.codigo_placa_sena, e.categoria_elemento,
                       l.nombre_laboratorio
                FROM trazabilidad_equipos t
                INNER JOIN usuarios u ON t.id_usuario_ejecutor = u.id_usuario
                INNER JOIN elementos_inventario e ON t.id_elemento = e.id_elemento
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                ORDER BY t.fecha_hora_operacion DESC, t.id_trazabilidad DESC
                LIMIT :limite";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
