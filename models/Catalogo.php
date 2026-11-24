<?php
/*
 * ============================================================================
 * MODELO: Catalogo (HU-24)
 * ============================================================================
 * Gestión centralizada de catálogos:
 * - Programas de formación y fichas
 * - Empresas y clientes solicitantes (NIT único)
 * - Familias normativas / tipos de producto y alimentos
 * ============================================================================
 */

class Catalogo
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // --- PROGRAMAS Y FICHAS ---

    public function listarProgramas(): array
    {
        return $this->db->query("SELECT * FROM programas_formacion WHERE activo = 1 ORDER BY nombre_programa ASC")->fetchAll();
    }

    public function listarFichas(): array
    {
        $sql = "SELECT f.*, p.nombre_programa 
                FROM fichas_formacion f
                INNER JOIN programas_formacion p ON f.id_programa = p.id_programa
                WHERE f.activo = 1
                ORDER BY p.nombre_programa ASC, f.numero_ficha ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function crearPrograma(string $nombre): int
    {
        $stmt = $this->db->prepare("INSERT INTO programas_formacion (nombre_programa, activo) VALUES (:nom, 1)");
        $stmt->execute([':nom' => trim($nombre)]);
        return (int)$this->db->lastInsertId();
    }

    public function crearFicha(int $idPrograma, string $numeroFicha): int
    {
        $stmt = $this->db->prepare("INSERT INTO fichas_formacion (id_programa, numero_ficha, activo) VALUES (:prog, :ficha, 1)");
        $stmt->execute([
            ':prog'  => $idPrograma,
            ':ficha' => trim($numeroFicha)
        ]);
        return (int)$this->db->lastInsertId();
    }

    // --- EMPRESAS / CLIENTES ---

    public function listarEmpresas(): array
    {
        return $this->db->query("SELECT * FROM empresas_clientes WHERE activo = 1 ORDER BY es_interno_cefa DESC, nombre_empresa ASC")->fetchAll();
    }

    public function existeNit(string $nit, ?int $excluirId = null): bool
    {
        $sql = "SELECT id_empresa FROM empresas_clientes WHERE nit = :nit";
        if ($excluirId !== null) {
            $sql .= " AND id_empresa <> :excluir";
        }
        $stmt = $this->db->prepare($sql);
        $params = [':nit' => trim($nit)];
        if ($excluirId !== null) {
            $params[':excluir'] = $excluirId;
        }
        $stmt->execute($params);
        return (bool)$stmt->fetchColumn();
    }

    public function crearEmpresa(array $datos): int
    {
        $sql = "INSERT INTO empresas_clientes (nombre_empresa, nit, municipio, direccion, es_interno_cefa, activo)
                VALUES (:nom, :nit, :mun, :dir, :interno, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nom'     => trim($datos['nombre_empresa']),
            ':nit'     => trim($datos['nit']),
            ':mun'     => trim($datos['municipio']),
            ':dir'     => !empty($datos['direccion']) ? trim($datos['direccion']) : null,
            ':interno' => !empty($datos['es_interno_cefa']) ? 1 : 0,
        ]);
        return (int)$this->db->lastInsertId();
    }

    // --- TIPOS DE PRODUCTO Y PRODUCTOS ---

    public function listarTiposProducto(): array
    {
        return $this->db->query("SELECT * FROM tipos_producto WHERE activo = 1 ORDER BY nombre_tipo_producto ASC")->fetchAll();
    }

    public function listarProductos(): array
    {
        $sql = "SELECT p.*, tp.nombre_tipo_producto 
                FROM productos p
                INNER JOIN tipos_producto tp ON p.id_tipo_producto = tp.id_tipo_producto
                WHERE p.activo = 1
                ORDER BY tp.nombre_tipo_producto ASC, p.nombre_producto ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function crearTipoProducto(string $nombre): int
    {
        $stmt = $this->db->prepare("INSERT INTO tipos_producto (nombre_tipo_producto, activo) VALUES (:nom, 1)");
        $stmt->execute([':nom' => trim($nombre)]);
        return (int)$this->db->lastInsertId();
    }

    public function crearProducto(int $idTipo, string $nombre): int
    {
        $stmt = $this->db->prepare("INSERT INTO productos (id_tipo_producto, nombre_producto, activo) VALUES (:tipo, :nom, 1)");
        $stmt->execute([
            ':tipo' => $idTipo,
            ':nom'  => trim($nombre),
        ]);
        return (int)$this->db->lastInsertId();
    }
}
