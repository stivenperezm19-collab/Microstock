<?php
/*
 * ============================================================================
 * MODELO: Laboratorio (HU-21)
 * ============================================================================
 * Administración de los 3 laboratorios del Complejo de Ciencias Básicas
 * como ambientes de formación, asignación de responsables y protección
 * contra eliminación si tienen inventario o registros asociados.
 * ============================================================================
 */

class Laboratorio
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listarTodos(): array
    {
        $sql = "SELECT l.*, u.nombre_completo AS responsable_nombre, u.correo_electronico AS responsable_correo,
                       (SELECT COUNT(*) FROM elementos_inventario e WHERE e.id_laboratorio = l.id_laboratorio AND e.activo = 1) AS total_elementos
                FROM laboratorios l
                INNER JOIN usuarios u ON l.id_usuario_responsable = u.id_usuario
                WHERE l.activo = 1
                ORDER BY l.nombre_laboratorio ASC";

        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $idLaboratorio): ?array
    {
        $sql = "SELECT l.*, u.nombre_completo AS responsable_nombre 
                FROM laboratorios l
                INNER JOIN usuarios u ON l.id_usuario_responsable = u.id_usuario
                WHERE l.id_laboratorio = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idLaboratorio]);
        $lab = $stmt->fetch();
        return $lab ?: null;
    }

    public function existeNombre(string $nombre, ?int $excluirId = null): bool
    {
        $sql = "SELECT id_laboratorio FROM laboratorios WHERE nombre_laboratorio = :nombre";
        if ($excluirId !== null) {
            $sql .= " AND id_laboratorio <> :excluir_id";
        }
        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $params = [':nombre' => trim($nombre)];
        if ($excluirId !== null) {
            $params[':excluir_id'] = $excluirId;
        }

        $stmt->execute($params);
        return (bool)$stmt->fetchColumn();
    }

    public function crear(array $datos): int
    {
        $sql = "INSERT INTO laboratorios (nombre_laboratorio, descripcion_ambiente, id_usuario_responsable, activo)
                VALUES (:nombre, :desc, :resp, 1)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => trim($datos['nombre_laboratorio']),
            ':desc'   => !empty($datos['descripcion_ambiente']) ? trim($datos['descripcion_ambiente']) : null,
            ':resp'   => (int)$datos['id_usuario_responsable'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $idLaboratorio, array $datos): bool
    {
        $sql = "UPDATE laboratorios SET
                    nombre_laboratorio = :nombre,
                    descripcion_ambiente = :desc,
                    id_usuario_responsable = :resp
                WHERE id_laboratorio = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => trim($datos['nombre_laboratorio']),
            ':desc'   => !empty($datos['descripcion_ambiente']) ? trim($datos['descripcion_ambiente']) : null,
            ':resp'   => (int)$datos['id_usuario_responsable'],
            ':id'     => $idLaboratorio,
        ]);
    }

    /**
     * Verifica si el laboratorio tiene elementos de inventario antes de permitir eliminar (HU-21, Escenario 4).
     */
    public function tieneElementosAsociados(int $idLaboratorio): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM elementos_inventario WHERE id_laboratorio = :id");
        $stmt->execute([':id' => $idLaboratorio]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function desactivar(int $idLaboratorio): bool
    {
        $stmt = $this->db->prepare("UPDATE laboratorios SET activo = 0 WHERE id_laboratorio = :id");
        return $stmt->execute([':id' => $idLaboratorio]);
    }
}
