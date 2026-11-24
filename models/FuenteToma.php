<?php
/*
 * ============================================================================
 * MODELO: FuenteToma (HU-23)
 * ============================================================================
 * Gestión de fuentes de captación (Aljibe por defecto) y puntos de toma dependientes
 * (Cocina, PTAT, Panadería, Geomembranas con OD) con protección histórica de muestreos.
 * ============================================================================
 */

class FuenteToma
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listarTodas(): array
    {
        $sql = "SELECT f.*, 
                       (SELECT COUNT(*) FROM puntos_toma p WHERE p.id_fuente_toma = f.id_fuente_toma AND p.activo = 1) AS total_puntos
                FROM fuentes_toma f
                WHERE f.activo = 1
                ORDER BY f.nombre_fuente ASC";

        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $idFuente): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM fuentes_toma WHERE id_fuente_toma = :id LIMIT 1");
        $stmt->execute([':id' => $idFuente]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function existeNombreFuente(string $nombre, ?int $excluirId = null): bool
    {
        $sql = "SELECT id_fuente_toma FROM fuentes_toma WHERE nombre_fuente = :nom";
        if ($excluirId !== null) {
            $sql .= " AND id_fuente_toma <> :excluir";
        }
        $stmt = $this->db->prepare($sql);
        $params = [':nom' => trim($nombre)];
        if ($excluirId !== null) {
            $params[':excluir'] = $excluirId;
        }
        $stmt->execute($params);
        return (bool)$stmt->fetchColumn();
    }

    public function crear(array $datos): int
    {
        $sql = "INSERT INTO fuentes_toma (nombre_fuente, descripcion, activo) VALUES (:nom, :desc, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nom'  => trim($datos['nombre_fuente']),
            ':desc' => !empty($datos['descripcion']) ? trim($datos['descripcion']) : null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $idFuente, array $datos): bool
    {
        $sql = "UPDATE fuentes_toma SET nombre_fuente = :nom, descripcion = :desc WHERE id_fuente_toma = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom'  => trim($datos['nombre_fuente']),
            ':desc' => !empty($datos['descripcion']) ? trim($datos['descripcion']) : null,
            ':id'   => $idFuente,
        ]);
    }

    // --- PUNTOS DE TOMA ---

    public function listarPuntosPorFuente(int $idFuente): array
    {
        $sql = "SELECT p.*,
                       (SELECT COUNT(*) FROM muestreos_cadena_custodia m WHERE m.id_punto_toma = p.id_punto_toma) AS total_muestreos
                FROM puntos_toma p
                WHERE p.id_fuente_toma = :id_fuente AND p.activo = 1
                ORDER BY p.nombre_punto ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_fuente' => $idFuente]);
        return $stmt->fetchAll();
    }

    public function buscarPuntoPorId(int $idPunto): ?array
    {
        $stmt = $this->db->prepare("SELECT p.*, f.nombre_fuente 
                                   FROM puntos_toma p
                                   INNER JOIN fuentes_toma f ON p.id_fuente_toma = f.id_fuente_toma
                                   WHERE p.id_punto_toma = :id LIMIT 1");
        $stmt->execute([':id' => $idPunto]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function existeNombrePunto(int $idFuente, string $nombrePunto, ?int $excluirId = null): bool
    {
        $sql = "SELECT id_punto_toma FROM puntos_toma WHERE id_fuente_toma = :fuente AND nombre_punto = :nom";
        if ($excluirId !== null) {
            $sql .= " AND id_punto_toma <> :excluir";
        }
        $stmt = $this->db->prepare($sql);
        $params = [
            ':fuente' => $idFuente,
            ':nom'    => trim($nombrePunto),
        ];
        if ($excluirId !== null) {
            $params[':excluir'] = $excluirId;
        }
        $stmt->execute($params);
        return (bool)$stmt->fetchColumn();
    }

    public function crearPunto(array $datos): int
    {
        $sql = "INSERT INTO puntos_toma (id_fuente_toma, nombre_punto, requiere_oxigeno_disuelto, activo)
                VALUES (:fuente, :nom, :od, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':fuente' => (int)$datos['id_fuente_toma'],
            ':nom'    => trim($datos['nombre_punto']),
            ':od'     => !empty($datos['requiere_oxigeno_disuelto']) ? 1 : 0,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizarPunto(int $idPunto, array $datos): bool
    {
        $sql = "UPDATE puntos_toma SET
                    nombre_punto = :nom,
                    requiere_oxigeno_disuelto = :od
                WHERE id_punto_toma = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => trim($datos['nombre_punto']),
            ':od'  => !empty($datos['requiere_oxigeno_disuelto']) ? 1 : 0,
            ':id'  => $idPunto,
        ]);
    }

    /**
     * HU-23, Escenario 4: Protección de integridad histórica (no eliminar si tiene muestreos).
     */
    public function puntoTieneMuestreos(int $idPunto): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM muestreos_cadena_custodia WHERE id_punto_toma = :id");
        $stmt->execute([':id' => $idPunto]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function desactivarPunto(int $idPunto): bool
    {
        $stmt = $this->db->prepare("UPDATE puntos_toma SET activo = 0 WHERE id_punto_toma = :id");
        return $stmt->execute([':id' => $idPunto]);
    }
}
