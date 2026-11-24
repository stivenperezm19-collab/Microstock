<?php
/*
 * ============================================================================
 * MODELO: CadenaCustodia (HU-16, RF-19, HU-27)
 * ============================================================================
 * Gestión de tomas individuales de agua in situ:
 * - Asignación automática de consecutivo continuo de radicación.
 * - Captura automática de fecha actual, hora exacta y muestreador en sesión.
 * - Validación estrictamente numérica de temperaturas y parámetros in situ.
 * - Registro de resultados in situ (pH, Cloro residual, T° muestra, Color UPC, etc.).
 * - Oxígeno Disuelto (OD) opcional en agua potable y requerido en geomembranas.
 * - Exclusión definitiva de columnas obsoletas (Caudal, GYA, Metales pesados).
 * - Consolidación diaria de tomas para reporte institucional.
 * ============================================================================
 */

class CadenaCustodia
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Obtiene el siguiente número de radicación continuo.
     */
    public function obtenerSiguienteRadicacion(): int
    {
        $stmt = $this->db->query("SELECT COALESCE(MAX(numero_radicacion), 0) + 1 FROM muestreos_cadena_custodia");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Lista tomas in situ con filtros de fecha y punto de toma.
     */
    public function listar(array $filtros = []): array
    {
        $sql = "SELECT m.*, 
                       pt.nombre_punto, pt.requiere_oxigeno_disuelto,
                       ft.nombre_fuente,
                       u.nombre_completo AS muestreador_nombre, u.titulo_cargo AS muestreador_cargo,
                       (SELECT COUNT(*) FROM reportes_agua ra WHERE ra.id_muestreo = m.id_muestreo) AS tiene_reporte
                FROM muestreos_cadena_custodia m
                INNER JOIN puntos_toma pt ON m.id_punto_toma = pt.id_punto_toma
                INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                INNER JOIN usuarios u ON m.id_usuario_muestreador = u.id_usuario
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['fecha'])) {
            $sql .= " AND m.fecha_muestreo = :fecha";
            $params[':fecha'] = $filtros['fecha'];
        }

        if (!empty($filtros['id_punto_toma'])) {
            $sql .= " AND m.id_punto_toma = :punto";
            $params[':punto'] = (int)$filtros['id_punto_toma'];
        }

        $sql .= " ORDER BY m.numero_radicacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una toma in situ por su ID con todos sus resultados fisicoquímicos in situ asociados.
     */
    public function buscarPorId(int $idMuestreo): ?array
    {
        $sql = "SELECT m.*, 
                       pt.nombre_punto, pt.requiere_oxigeno_disuelto,
                       ft.id_fuente_toma, ft.nombre_fuente,
                       u.nombre_completo AS muestreador_nombre, u.documento_identidad AS muestreador_doc
                FROM muestreos_cadena_custodia m
                INNER JOIN puntos_toma pt ON m.id_punto_toma = pt.id_punto_toma
                INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                INNER JOIN usuarios u ON m.id_usuario_muestreador = u.id_usuario
                WHERE m.id_muestreo = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idMuestreo]);
        $muestreo = $stmt->fetch();

        if (!$muestreo) {
            return null;
        }

        // Obtener resultados in situ guardados para esta toma
        $sqlRes = "SELECT r.*, pn.nombre_parametro, um.simbolo_unidad, ma.nombre_metodo,
                          pn.valor_referencia_texto, pn.valor_minimo, pn.valor_maximo
                   FROM resultados_agua r
                   INNER JOIN parametros_normativos pn ON r.id_parametro_normativo = pn.id_parametro_normativo
                   INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                   INNER JOIN metodos_analisis ma ON r.id_metodo = ma.id_metodo
                   WHERE r.id_muestreo = :id
                   ORDER BY r.id_resultado_agua ASC";

        $stmtRes = $this->db->prepare($sqlRes);
        $stmtRes->execute([':id' => $idMuestreo]);
        $muestreo['resultados_in_situ'] = $stmtRes->fetchAll();

        return $muestreo;
    }

    /**
     * Registra una toma in situ individual en Cadena de Custodia con sus parámetros cuantitativos (HU-16).
     */
    public function registrarTomaInSitu(array $datosToma, array $parametrosInSitu, int $idMuestreador): int
    {
        $this->db->beginTransaction();

        try {
            $idPunto     = (int)$datosToma['id_punto_toma'];
            $tempAmb     = (float)$datosToma['temperatura_ambiente_c'];
            $olor        = !empty($datosToma['olor_detectado']) ? 1 : 0;
            $aplicaFQ    = !empty($datosToma['aplica_fq']) ? 1 : 0;
            $aplicaMB    = !empty($datosToma['aplica_mb']) ? 1 : 0;
            $tipoMuestra = !empty($datosToma['tipo_muestra']) ? trim($datosToma['tipo_muestra']) : 'PUNTUAL';
            $metodoMues  = !empty($datosToma['metodo_muestreo']) ? trim($datosToma['metodo_muestreo']) : 'MANUAL';
            $obsCampo    = !empty($datosToma['observaciones_campo']) ? trim($datosToma['observaciones_campo']) : null;

            // Validación: Al menos un tipo de recipiente (FQ o MB) debe ser seleccionado
            if (!$aplicaFQ && !$aplicaMB) {
                throw new InvalidArgumentException("Debe seleccionar al menos un tipo de recipiente / análisis (FQ o MB).");
            }

            // Validación estricta de temperatura ambiente (-10 a 60 °C según constraint chk_muestreos_temp_ambiente)
            if ($tempAmb < -10.00 || $tempAmb > 60.00) {
                throw new InvalidArgumentException("La temperatura ambiente ({$tempAmb} °C) está fuera del rango físico admisible (-10.00 a 60.00 °C).");
            }

            $siguienteRadicacion = $this->obtenerSiguienteRadicacion();

            $fMuestreo   = !empty($datosToma['fecha_muestreo']) ? $datosToma['fecha_muestreo'] : date('Y-m-d');
            $hMuestreo   = !empty($datosToma['hora_muestreo']) ? $datosToma['hora_muestreo'] : date('H:i:s');

            $sqlMuestreo = "INSERT INTO muestreos_cadena_custodia (
                                numero_radicacion, id_punto_toma, id_usuario_muestreador,
                                fecha_muestreo, hora_muestreo, tipo_muestra, metodo_muestreo,
                                temperatura_ambiente_c, olor_detectado, aplica_fq, aplica_mb, observaciones_campo
                            ) VALUES (
                                :rad, :punto, :muestreador,
                                :fecha_mues, :hora_mues, :tipo, :metodo,
                                :temp_amb, :olor, :afq, :amb, :obs
                            )";

            $stmtM = $this->db->prepare($sqlMuestreo);
            $stmtM->execute([
                ':rad'         => $siguienteRadicacion,
                ':punto'       => $idPunto,
                ':muestreador' => $idMuestreador,
                ':fecha_mues'  => $fMuestreo,
                ':hora_mues'   => $hMuestreo,
                ':tipo'        => $tipoMuestra,
                ':metodo'      => $metodoMues,
                ':temp_amb'    => $tempAmb,
                ':olor'        => $olor,
                ':afq'         => $aplicaFQ,
                ':amb'         => $aplicaMB,
                ':obs'         => $obsCampo,
            ]);

            $idMuestreo = (int)$this->db->lastInsertId();

            // Guardar parámetros in situ cuantificados (pH, cloro libre, conductividad, temperatura, etc.)
            $sqlResultado = "INSERT INTO resultados_agua (
                                id_muestreo, id_parametro_normativo, id_metodo, id_usuario_registro,
                                etapa_captura, resultado_numerico, resultado_texto, cumple_norma
                             ) VALUES (
                                :id_mues, :id_param, :id_metodo, :id_user,
                                'IN_SITU', :valor_num, :valor_txt, :cumple
                             )";
            $stmtRes = $this->db->prepare($sqlResultado);

            foreach ($parametrosInSitu as $p) {
                if ($p['valor_numerico'] !== null && $p['valor_numerico'] !== '') {
                    $valorNum = (float)$p['valor_numerico'];
                    $min = $p['valor_minimo'] !== null ? (float)$p['valor_minimo'] : null;
                    $max = $p['valor_maximo'] !== null ? (float)$p['valor_maximo'] : null;

                    // Evaluar cumplimiento automático de norma
                    $cumple = true;
                    if ($min !== null && $valorNum < $min) {
                        $cumple = false;
                    }
                    if ($max !== null && $valorNum > $max) {
                        $cumple = false;
                    }

                    $stmtRes->execute([
                        ':id_mues'   => $idMuestreo,
                        ':id_param'  => (int)$p['id_parametro_normativo'],
                        ':id_metodo' => (int)$p['id_metodo'],
                        ':id_user'   => $idMuestreador,
                        ':valor_num' => $valorNum,
                        ':valor_txt' => (string)$valorNum,
                        ':cumple'    => $cumple ? 1 : 0,
                    ]);
                }
            }

            $this->db->commit();
            return $idMuestreo;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene tomas consolidadas de una fecha para exportación de Cadena de Custodia diaria (HU-27, Escenario 1).
     */
    public function obtenerConsolidadoDiario(string $fecha): array
    {
        $sql = "SELECT m.*, 
                       pt.nombre_punto, ft.nombre_fuente,
                       u.nombre_completo AS muestreador_nombre
                FROM muestreos_cadena_custodia m
                INNER JOIN puntos_toma pt ON m.id_punto_toma = pt.id_punto_toma
                INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                INNER JOIN usuarios u ON m.id_usuario_muestreador = u.id_usuario
                WHERE m.fecha_muestreo = :fecha
                ORDER BY m.numero_radicacion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':fecha' => $fecha]);
        $tomas = $stmt->fetchAll();

        foreach ($tomas as &$toma) {
            $sqlParams = "SELECT r.resultado_numerico, pn.nombre_parametro, um.simbolo_unidad
                          FROM resultados_agua r
                          INNER JOIN parametros_normativos pn ON r.id_parametro_normativo = pn.id_parametro_normativo
                          INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                          WHERE r.id_muestreo = :id";
            $stmtP = $this->db->prepare($sqlParams);
            $stmtP->execute([':id' => $toma['id_muestreo']]);
            $toma['parametros_map'] = [];
            foreach ($stmtP->fetchAll() as $res) {
                $toma['parametros_map'][$res['nombre_parametro']] = $res['resultado_numerico'];
            }
        }

        return $tomas;
    }
}
