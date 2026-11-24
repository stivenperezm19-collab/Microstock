<?php
/*
 * ============================================================================
 * MODELO: Mantenimiento (HU-14, HU-15, RF-13, RF-14)
 * ============================================================================
 * Gestión del plan de mantenimiento preventivo, correctivo o calibración:
 * - Indicadores y alertas visuales en color rojo (vencidos, próximos, en curso).
 * - Registro de cumplimiento y desactivación de alertas.
 * - Trazabilidad inmutable de cada mantenimiento.
 * ============================================================================
 */

require_once __DIR__ . '/Trazabilidad.php';

class Mantenimiento
{
    private PDO $db;
    private Trazabilidad $trazabilidad;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->trazabilidad = new Trazabilidad($conexion);
    }

    /**
     * Actualiza y sincroniza los estados de alerta antes de consultar.
     * Marca alerta_activa = 1 y estado 'VENCIDO' o 'PROXIMO_A_VENCER'.
     */
    public function actualizarAlertasAutomaticas(): void
    {
        // 1. Mantenimientos vencidos (fecha programada menor a hoy y no realizados)
        $this->db->query("UPDATE mantenimientos_equipos 
                          SET estado_mantenimiento = 'VENCIDO', alerta_activa = 1 
                          WHERE fecha_programada < CURRENT_DATE 
                            AND estado_mantenimiento NOT IN ('REALIZADO', 'CANCELADO')");

        // 2. Mantenimientos próximos a vencer (dentro de los próximos 7 días)
        $this->db->query("UPDATE mantenimientos_equipos 
                          SET estado_mantenimiento = 'PROXIMO_A_VENCER', alerta_activa = 1 
                          WHERE fecha_programada BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY)
                            AND estado_mantenimiento NOT IN ('REALIZADO', 'CANCELADO', 'EN_MANTENIMIENTO')");
    }

    /**
     * Lista mantenimientos con filtros opcionales.
     */
    public function listar(array $filtros = []): array
    {
        $this->actualizarAlertasAutomaticas();

        $sql = "SELECT m.*,
                       e.nombre_elemento, e.codigo_placa_sena, e.codigo_qr, e.categoria_elemento,
                       e.estado_operativo AS elemento_operativo,
                       l.nombre_laboratorio,
                       u.nombre_completo AS usuario_programa_nombre,
                       DATEDIFF(m.fecha_programada, CURRENT_DATE) AS dias_restantes
                FROM mantenimientos_equipos m
                INNER JOIN elementos_inventario e ON m.id_elemento = e.id_elemento
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                INNER JOIN usuarios u ON m.id_usuario_programa = u.id_usuario
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['alerta_roja_solamente'])) {
            $sql .= " AND m.alerta_activa = 1 AND m.estado_mantenimiento IN ('VENCIDO', 'PROXIMO_A_VENCER', 'EN_MANTENIMIENTO')";
        }

        if (!empty($filtros['id_elemento'])) {
            $sql .= " AND m.id_elemento = :id_elem";
            $params[':id_elem'] = (int)$filtros['id_elemento'];
        }

        if (!empty($filtros['id_laboratorio'])) {
            $sql .= " AND e.id_laboratorio = :id_lab";
            $params[':id_lab'] = (int)$filtros['id_laboratorio'];
        }

        if (!empty($filtros['estado'])) {
            $sql .= " AND m.estado_mantenimiento = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        // Ordenar con prioridad: VENCIDOS primero, luego próximos a vencer
        $sql .= " ORDER BY m.alerta_activa DESC, m.fecha_programada ASC, m.id_mantenimiento DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Lista alertas activas en color rojo (HU-14).
     */
    public function listarAlertasRojas(): array
    {
        return $this->listar(['alerta_roja_solamente' => 1]);
    }

    public function buscarPorId(int $idMantenimiento): ?array
    {
        $sql = "SELECT m.*,
                       e.nombre_elemento, e.codigo_placa_sena, e.codigo_qr,
                       l.nombre_laboratorio,
                       u.nombre_completo AS usuario_programa_nombre
                FROM mantenimientos_equipos m
                INNER JOIN elementos_inventario e ON m.id_elemento = e.id_elemento
                INNER JOIN laboratorios l ON e.id_laboratorio = l.id_laboratorio
                INNER JOIN usuarios u ON m.id_usuario_programa = u.id_usuario
                WHERE m.id_mantenimiento = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idMantenimiento]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Programa un nuevo mantenimiento (HU-15, Escenario 1).
     */
    public function programar(array $datos, int $idUsuarioEnSesion): int
    {
        $idElem = (int)$datos['id_elemento'];

        // Verificar que el equipo esté activo y no dado de baja (HU-15 Escenario 3)
        $stmtElem = $this->db->prepare("SELECT activo, estado_operativo, nombre_elemento FROM elementos_inventario WHERE id_elemento = :id");
        $stmtElem->execute([':id' => $idElem]);
        $elem = $stmtElem->fetch();

        if (!$elem || !$elem['activo'] || $elem['estado_operativo'] === 'DADO_DE_BAJA') {
            throw new RuntimeException("No es posible programar mantenimiento sobre un equipo inactivo o dado de baja.");
        }

        $tipo      = $datos['tipo_mantenimiento'];
        $fechaProg = $datos['fecha_programada'];
        $descrip   = trim($datos['descripcion_mantenimiento']);
        $tecnico   = !empty($datos['responsable_tecnico']) ? trim($datos['responsable_tecnico']) : null;

        // Evaluar alerta inicial
        $alerta = ($fechaProg <= date('Y-m-d', strtotime('+7 days'))) ? 1 : 0;
        $estado = ($fechaProg < date('Y-m-d')) ? 'VENCIDO' : (($alerta) ? 'PROXIMO_A_VENCER' : 'PROGRAMADO');

        $this->db->beginTransaction();

        try {
            $sql = "INSERT INTO mantenimientos_equipos (
                        id_elemento, id_usuario_programa, tipo_mantenimiento,
                        fecha_programada, estado_mantenimiento, alerta_activa,
                        descripcion_mantenimiento, responsable_tecnico
                    ) VALUES (
                        :id_elem, :id_user, :tipo,
                        :f_prog, :estado, :alerta,
                        :descrip, :tecnico
                    )";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_elem' => $idElem,
                ':id_user' => $idUsuarioEnSesion,
                ':tipo'    => $tipo,
                ':f_prog'  => $fechaProg,
                ':estado'  => $estado,
                ':alerta'  => $alerta,
                ':descrip' => $descrip,
                ':tecnico' => $tecnico,
            ]);

            $idMantenimiento = (int)$this->db->lastInsertId();

            // Trazabilidad
            $this->trazabilidad->registrar(
                $idElem,
                $idUsuarioEnSesion,
                'MANTENIMIENTO',
                "Programación de mantenimiento {$tipo} para la fecha {$fechaProg}. Responsable: {$tecnico}.",
                1,
                null
            );

            $this->db->commit();
            return $idMantenimiento;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Registra el cumplimiento / realización de un mantenimiento y desactiva la alerta roja (HU-15, Escenario 2).
     */
    public function registrarCumplimiento(
        int $idMantenimiento,
        string $fechaRealizacion,
        string $observacionesCierre,
        int $idUsuarioEnSesion
    ): bool {
        $mantenimiento = $this->buscarPorId($idMantenimiento);
        if (!$mantenimiento) {
            throw new RuntimeException("Mantenimiento no encontrado.");
        }

        $this->db->beginTransaction();

        try {
            // Cumplir con chk_mantenimientos_cierre: estado = 'REALIZADO' -> fecha_realizacion IS NOT NULL AND alerta_activa = FALSE
            $sql = "UPDATE mantenimientos_equipos SET
                        fecha_realizacion = :f_real,
                        estado_mantenimiento = 'REALIZADO',
                        alerta_activa = 0,
                        observaciones_cierre = :obs
                    WHERE id_mantenimiento = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':f_real' => $fechaRealizacion,
                ':obs'    => trim($observacionesCierre),
                ':id'     => $idMantenimiento,
            ]);

            // Si el equipo estaba EN_MANTENIMIENTO, restablecer a DISPONIBLE
            $stmtElem = $this->db->prepare("UPDATE elementos_inventario 
                                            SET estado_operativo = 'DISPONIBLE' 
                                            WHERE id_elemento = :id AND estado_operativo = 'EN_MANTENIMIENTO'");
            $stmtElem->execute([':id' => $mantenimiento['id_elemento']]);

            // Trazabilidad
            $this->trazabilidad->registrar(
                (int)$mantenimiento['id_elemento'],
                $idUsuarioEnSesion,
                'MANTENIMIENTO',
                "Cierre y cumplimiento de mantenimiento {$mantenimiento['tipo_mantenimiento']}. Fecha real: {$fechaRealizacion}. Obs: {$observacionesCierre}. Alerta desactivada.",
                1,
                'BUENO'
            );

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
