<?php
/*
 * ============================================================================
 * MODELO: Parametrizacion (HU-25)
 * ============================================================================
 * Gestión de resoluciones normativas, unidades de medida, métodos analíticos
 * y parámetros normativos con control de vigencia e historial.
 * ============================================================================
 */

class Parametrizacion
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listarNormas(): array
    {
        return $this->db->query("SELECT * FROM normas_resoluciones ORDER BY vigente DESC, anio_emision DESC")->fetchAll();
    }

    public function listarUnidades(): array
    {
        return $this->db->query("SELECT * FROM unidades_medida ORDER BY simbolo_unidad ASC")->fetchAll();
    }

    public function listarMetodos(): array
    {
        return $this->db->query("SELECT * FROM metodos_analisis WHERE activo = 1 ORDER BY nombre_metodo ASC")->fetchAll();
    }

    public function listarParametrosNormativos(?string $ambito = null): array
    {
        $sql = "SELECT pn.*, 
                       nr.numero_nombre_norma,
                       um.simbolo_unidad,
                       ma.nombre_metodo,
                       tp.nombre_tipo_producto
                FROM parametros_normativos pn
                INNER JOIN normas_resoluciones nr ON pn.id_norma = nr.id_norma
                INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                INNER JOIN metodos_analisis ma ON pn.id_metodo_defecto = ma.id_metodo
                LEFT JOIN tipos_producto tp ON pn.id_tipo_producto = tp.id_tipo_producto
                WHERE 1=1";

        $params = [];
        if ($ambito) {
            $sql .= " AND pn.ambito_aplicacion = :ambito";
            $params[':ambito'] = $ambito;
        }

        $sql .= " ORDER BY pn.vigente DESC, pn.ambito_aplicacion ASC, pn.nombre_parametro ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function crearNorma(string $nombre, int $anio): int
    {
        $stmt = $this->db->prepare("INSERT INTO normas_resoluciones (numero_nombre_norma, anio_emision, vigente)
                                    VALUES (:nom, :anio, 1)");
        $stmt->execute([':nom' => trim($nombre), ':anio' => $anio]);
        return (int)$this->db->lastInsertId();
    }

    public function crearParametroNormativo(array $datos): int
    {
        $sql = "INSERT INTO parametros_normativos 
                (id_norma, id_unidad, id_metodo_defecto, id_tipo_producto, ambito_aplicacion,
                 nombre_parametro, tipo_analisis, valor_minimo, valor_maximo, valor_referencia_texto,
                 requiere_evaluacion, vigente, fecha_inicio_vigencia)
                VALUES 
                (:norma, :unidad, :metodo, :tipo_prod, :ambito,
                 :nombre, :tipo_analisis, :min, :max, :ref_texto,
                 1, 1, :f_inicio)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':norma'         => (int)$datos['id_norma'],
            ':unidad'        => (int)$datos['id_unidad'],
            ':metodo'        => (int)$datos['id_metodo_defecto'],
            ':tipo_prod'     => !empty($datos['id_tipo_producto']) ? (int)$datos['id_tipo_producto'] : null,
            ':ambito'        => $datos['ambito_aplicacion'],
            ':nombre'        => trim($datos['nombre_parametro']),
            ':tipo_analisis' => $datos['tipo_analisis'],
            ':min'           => $datos['valor_minimo'] !== '' ? $datos['valor_minimo'] : null,
            ':max'           => $datos['valor_maximo'] !== '' ? $datos['valor_maximo'] : null,
            ':ref_texto'     => trim($datos['valor_referencia_texto']),
            ':f_inicio'      => !empty($datos['fecha_inicio_vigencia']) ? $datos['fecha_inicio_vigencia'] : date('Y-m-d'),
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * HU-25, Escenario 3: Actualización normativa con preservación histórica.
     * Marca como inactivo el parámetro normativo anterior fijando su fecha fin.
     */
    public function inactivarVigenciaParametro(int $idParametro): bool
    {
        $sql = "UPDATE parametros_normativos 
                SET vigente = 0, fecha_fin_vigencia = CURRENT_DATE 
                WHERE id_parametro_normativo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $idParametro]);
    }
}
