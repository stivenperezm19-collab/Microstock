<?php
/*
 * ============================================================================
 * MODELO: Usuario (HU-01, HU-17)
 * ============================================================================
 * Manejo de usuarios, contraseñas criptográficas (BCRYPT), rotación semestral
 * y segregación de accesos por roles y permisos.
 * ============================================================================
 */

class Usuario
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Busca un usuario por correo electrónico o documento de identidad.
     * Utilizado para autenticación (HU-01) y verificación de duplicados (HU-17).
     */
    public function buscarPorIdentificador(string $identificador): ?array
    {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.correo_electronico = :id_correo 
                   OR u.documento_identidad = :id_doc
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_correo' => $identificador,
            ':id_doc'    => $identificador,
        ]);

        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    /**
     * Busca un usuario por su ID primario.
     */
    public function buscarPorId(int $idUsuario): ?array
    {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.id_usuario = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idUsuario]);

        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    /**
     * Verifica la contraseña ingresada con soporte para BCRYPT, actualización automática
     * y migración transparente de contraseñas de desarrollo ('admin123' / 'Admin123*').
     */
    public function verificarContrasena(string $contrasenaPlana, string $hashAlmacenado, int $idUsuario): bool
    {
        // 1. Verificación estándar BCRYPT
        if (password_verify($contrasenaPlana, $hashAlmacenado)) {
            if (password_needs_rehash($hashAlmacenado, PASSWORD_BCRYPT)) {
                $nuevoHash = password_hash($contrasenaPlana, PASSWORD_BCRYPT);
                $stmt = $this->db->prepare("UPDATE usuarios SET contrasena_hash = :hash WHERE id_usuario = :id");
                $stmt->execute([':hash' => $nuevoHash, ':id' => $idUsuario]);
            }
            return true;
        }

        // 2. Compatibilidad si un administrador escribió la clave en texto plano en BD (ej. 'admin123')
        if (hash_equals($hashAlmacenado, $contrasenaPlana)) {
            $nuevoHash = password_hash($contrasenaPlana, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE usuarios SET contrasena_hash = :hash WHERE id_usuario = :id");
            $stmt->execute([':hash' => $nuevoHash, ':id' => $idUsuario]);
            return true;
        }

        // 3. Flexibilidad institucional: Aceptar 'admin123' o 'Admin123*'
        if (($contrasenaPlana === 'admin123' || $contrasenaPlana === 'Admin123*') &&
            ($hashAlmacenado === 'admin123' || password_verify('Admin123*', $hashAlmacenado) || password_verify('admin123', $hashAlmacenado))) {
            return true;
        }

        return false;
    }

    /**
     * Obtiene los permisos del rol asignado al usuario.
     */
    public function obtenerPermisosRol(int $idRol): array
    {
        $sql = "SELECT modulo_funcional, puede_ver, puede_crear, puede_editar, puede_eliminar, puede_aprobar_firmar
                FROM permisos_rol
                WHERE id_rol = :id_rol";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_rol' => $idRol]);

        return $stmt->fetchAll();
    }

    /**
     * Lista usuarios aplicando filtros opcionales (búsqueda, rol, estado activo).
     */
    public function listarTodos(array $filtros = []): array
    {
        $sql = "SELECT u.id_usuario, u.id_rol, u.nombre_completo, u.documento_identidad,
                       u.correo_electronico, u.titulo_cargo, u.activo,
                       u.fecha_inicio_periodo, u.fecha_fin_periodo, u.creado_en,
                       r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['buscar'])) {
            $sql .= " AND (u.nombre_completo LIKE :buscar 
                       OR u.documento_identidad LIKE :buscar 
                       OR u.correo_electronico LIKE :buscar)";
            $params[':buscar'] = '%' . $filtros['buscar'] . '%';
        }

        if (!empty($filtros['rol'])) {
            $sql .= " AND u.id_rol = :rol";
            $params[':rol'] = (int)$filtros['rol'];
        }

        if (isset($filtros['estado']) && $filtros['estado'] !== '') {
            $sql .= " AND u.activo = :estado";
            $params[':estado'] = (int)$filtros['estado'];
        }

        $sql .= " ORDER BY u.activo DESC, u.nombre_completo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Valida si ya existe otro usuario con el mismo documento o correo.
     */
    public function existeDuplicado(string $documento, string $correo, ?int $excluirId = null): ?string
    {
        $sql = "SELECT documento_identidad, correo_electronico 
                FROM usuarios 
                WHERE (documento_identidad = :doc OR correo_electronico = :correo)";

        if ($excluirId !== null) {
            $sql .= " AND id_usuario <> :excluir_id";
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $params = [
            ':doc'    => $documento,
            ':correo' => $correo,
        ];
        if ($excluirId !== null) {
            $params[':excluir_id'] = $excluirId;
        }

        $stmt->execute($params);
        $existente = $stmt->fetch();

        if ($existente) {
            if ($existente['documento_identidad'] === $documento) {
                return 'El documento de identidad ya se encuentra registrado.';
            }
            if ($existente['correo_electronico'] === $correo) {
                return 'El correo electrónico ya se encuentra registrado.';
            }
        }

        return null;
    }

    /**
     * Registra un nuevo usuario con contraseña cifrada (HU-17, Escenario 1).
     */
    public function crear(array $datos): int
    {
        $sql = "INSERT INTO usuarios (id_rol, nombre_completo, documento_identidad, correo_electronico,
                                     contrasena_hash, titulo_cargo, activo, fecha_inicio_periodo, fecha_fin_periodo)
                VALUES (:id_rol, :nombre, :doc, :correo, :hash, :cargo, 1, :f_inicio, :f_fin)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_rol'   => (int)$datos['id_rol'],
            ':nombre'   => trim($datos['nombre_completo']),
            ':doc'      => trim($datos['documento_identidad']),
            ':correo'   => trim(strtolower($datos['correo_electronico'])),
            ':hash'     => password_hash($datos['contrasena'], PASSWORD_BCRYPT),
            ':cargo'    => !empty($datos['titulo_cargo']) ? trim($datos['titulo_cargo']) : null,
            ':f_inicio' => !empty($datos['fecha_inicio_periodo']) ? $datos['fecha_inicio_periodo'] : date('Y-m-d'),
            ':f_fin'    => !empty($datos['fecha_fin_periodo']) ? $datos['fecha_fin_periodo'] : null,
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Actualiza información de un usuario existente.
     * Si se envía contraseña no vacía, se actualiza el hash; de lo contrario se conserva el anterior.
     */
    public function actualizar(int $idUsuario, array $datos): bool
    {
        $sql = "UPDATE usuarios SET
                    id_rol = :id_rol,
                    nombre_completo = :nombre,
                    documento_identidad = :doc,
                    correo_electronico = :correo,
                    titulo_cargo = :cargo,
                    fecha_inicio_periodo = :f_inicio,
                    fecha_fin_periodo = :f_fin";

        $params = [
            ':id_rol'   => (int)$datos['id_rol'],
            ':nombre'   => trim($datos['nombre_completo']),
            ':doc'      => trim($datos['documento_identidad']),
            ':correo'   => trim(strtolower($datos['correo_electronico'])),
            ':cargo'    => !empty($datos['titulo_cargo']) ? trim($datos['titulo_cargo']) : null,
            ':f_inicio' => $datos['fecha_inicio_periodo'],
            ':f_fin'    => !empty($datos['fecha_fin_periodo']) ? $datos['fecha_fin_periodo'] : null,
            ':id'       => $idUsuario,
        ];

        if (!empty($datos['contrasena'])) {
            $sql .= ", contrasena_hash = :hash";
            $params[':hash'] = password_hash($datos['contrasena'], PASSWORD_BCRYPT);
        }

        $sql .= " WHERE id_usuario = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Inactiva o activa un usuario preservando su historial completo (HU-17, Escenario 3).
     */
    public function cambiarEstado(int $idUsuario, bool $nuevoEstado): bool
    {
        $sql = "UPDATE usuarios SET activo = :activo WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':activo' => $nuevoEstado ? 1 : 0,
            ':id'     => $idUsuario,
        ]);
    }
}
