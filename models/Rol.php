<?php
/*
 * ============================================================================
 * MODELO: Rol (HU-01, HU-17)
 * ============================================================================
 * Manejo de roles institucionales y sus matrices de permisos.
 * ============================================================================
 */

class Rol
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listarTodos(): array
    {
        $stmt = $this->db->query("SELECT * FROM roles WHERE activo = 1 ORDER BY id_rol ASC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $idRol): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id_rol = :id LIMIT 1");
        $stmt->execute([':id' => $idRol]);
        $rol = $stmt->fetch();
        return $rol ?: null;
    }

    public function obtenerPermisos(int $idRol): array
    {
        $stmt = $this->db->prepare("SELECT * FROM permisos_rol WHERE id_rol = :id ORDER BY modulo_funcional ASC");
        $stmt->execute([':id' => $idRol]);
        return $stmt->fetchAll();
    }
}
