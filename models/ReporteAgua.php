<?php
/*
 * ============================================================================
 * MODELO: ReporteAgua (HU-26, HU-27, RF-20, RF-21)
 * ============================================================================
 * Consolidación oficial del informe de calidad del agua para consumo humano:
 * - Formato institucional LCB-AP-003.
 * - Precarga de fisicoquímicos in situ desde Cadena de Custodia.
 * - Registro microbiológico a las 48 horas (UFC/100 mL).
 * - Evaluación de cumplimiento bajo la Resolución 2115 de 2007.
 * - Determinación de concepto técnico: APTA o NO APTA.
 * - Emisión flexible: Solo Fisicoquímico o Completo con firmas técnicas.
 * ============================================================================
 */

class ReporteAgua
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT ra.*,
                       m.numero_radicacion, m.fecha_muestreo, m.hora_muestreo,
                       pt.nombre_punto, ft.nombre_fuente,
                       ec.nombre_empresa, ec.nit AS empresa_nit,
                       uq.nombre_completo AS ing_quimico_nombre,
                       um.nombre_completo AS microbiologo_nombre,
                       (SELECT COUNT(*) FROM resultados_agua r 
                        WHERE r.id_muestreo = ra.id_muestreo AND r.etapa_captura = 'LABORATORIO_48H') AS total_microbiologia
                FROM reportes_agua ra
                INNER JOIN muestreos_cadena_custodia m ON ra.id_muestreo = m.id_muestreo
                INNER JOIN puntos_toma pt ON m.id_punto_toma = pt.id_punto_toma
                INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                INNER JOIN empresas_clientes ec ON ra.id_empresa = ec.id_empresa
                LEFT JOIN usuarios uq ON ra.id_usuario_ing_quimico = uq.id_usuario
                LEFT JOIN usuarios um ON ra.id_usuario_microbiologo = um.id_usuario
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['concepto'])) {
            $sql .= " AND ra.concepto_aptitud = :concepto";
            $params[':concepto'] = $filtros['concepto'];
        }

        if (!empty($filtros['mes']) && !empty($filtros['anio'])) {
            $sql .= " AND MONTH(ra.fecha_reporte) = :mes AND YEAR(ra.fecha_reporte) = :anio";
            $params[':mes']  = (int)$filtros['mes'];
            $params[':anio'] = (int)$filtros['anio'];
        }

        $sql .= " ORDER BY ra.fecha_reporte DESC, ra.id_reporte_agua DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $idReporte): ?array
    {
        $sql = "SELECT ra.*,
                       m.numero_radicacion, m.fecha_muestreo, m.hora_muestreo, m.temperatura_ambiente_c,
                       m.olor_detectado, m.observaciones_campo,
                       pt.nombre_punto, pt.requiere_oxigeno_disuelto,
                       ft.nombre_fuente,
                       ec.nombre_empresa, ec.nit AS empresa_nit, ec.municipio AS empresa_municipio, ec.direccion AS empresa_direccion,
                       uq.nombre_completo AS ing_quimico_nombre, uq.titulo_cargo AS ing_quimico_cargo,
                       um.nombre_completo AS microbiologo_nombre, um.titulo_cargo AS microbiologo_cargo
                FROM reportes_agua ra
                INNER JOIN muestreos_cadena_custodia m ON ra.id_muestreo = m.id_muestreo
                INNER JOIN puntos_toma pt ON m.id_punto_toma = pt.id_punto_toma
                INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                INNER JOIN empresas_clientes ec ON ra.id_empresa = ec.id_empresa
                LEFT JOIN usuarios uq ON ra.id_usuario_ing_quimico = uq.id_usuario
                LEFT JOIN usuarios um ON ra.id_usuario_microbiologo = um.id_usuario
                WHERE ra.id_reporte_agua = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idReporte]);
        $reporte = $stmt->fetch();

        if (!$reporte) {
            return null;
        }

        // Obtener todos los resultados (Físico-químicos in situ y Microbiológicos 48h)
        $sqlRes = "SELECT r.*, pn.nombre_parametro, pn.tipo_analisis, pn.valor_referencia_texto,
                          pn.valor_minimo, pn.valor_maximo,
                          um.simbolo_unidad, ma.nombre_metodo
                   FROM resultados_agua r
                   INNER JOIN parametros_normativos pn ON r.id_parametro_normativo = pn.id_parametro_normativo
                   INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                   INNER JOIN metodos_analisis ma ON r.id_metodo = ma.id_metodo
                   WHERE r.id_muestreo = :id_mues
                   ORDER BY pn.tipo_analisis ASC, r.etapa_captura ASC, pn.nombre_parametro ASC";

        $stmtRes = $this->db->prepare($sqlRes);
        $stmtRes->execute([':id_mues' => $reporte['id_muestreo']]);
        $resultados = $stmtRes->fetchAll();

        $reporte['resultados_fq'] = [];
        $reporte['resultados_mb'] = [];

        foreach ($resultados as $r) {
            if ($r['tipo_analisis'] === 'FISICOQUIMICO') {
                $reporte['resultados_fq'][] = $r;
            } else {
                $reporte['resultados_mb'][] = $r;
            }
        }

        return $reporte;
    }

    /**
     * Inicia un Reporte de Agua vinculando una toma in situ de Cadena de Custodia (HU-26, Escenario 1).
     */
    public function crearReporte(array $datos, int $idUsuarioFirmante): int
    {
        $idMuestreo = (int)$datos['id_muestreo'];
        $idEmpresa  = (int)$datos['id_empresa'];
        $incluyeFQ  = !empty($datos['incluye_fisicoquimico']) ? 1 : 0;
        $incluyeMB  = !empty($datos['incluye_microbiologico']) ? 1 : 0;
        $obsFQ      = !empty($datos['observaciones_fisicoquimico']) ? trim($datos['observaciones_fisicoquimico']) : null;

        // Comprobar si ya existe reporte para este muestreo
        $stmtCheck = $this->db->prepare("SELECT id_reporte_agua FROM reportes_agua WHERE id_muestreo = :id");
        $stmtCheck->execute([':id' => $idMuestreo]);
        if ($stmtCheck->fetchColumn()) {
            throw new RuntimeException("Ya existe un reporte de agua asociado a este número de radicación / muestreo.");
        }

        $sql = "INSERT INTO reportes_agua (
                    id_muestreo, id_empresa, id_usuario_ing_quimico,
                    fecha_analisis, fecha_reporte, incluye_fisicoquimico, incluye_microbiologico,
                    concepto_aptitud, observaciones_fisicoquimico
                ) VALUES (
                    :id_mues, :id_emp, :ing_q,
                    CURRENT_DATE, CURRENT_DATE, :ifq, :imb,
                    'PENDIENTE', :obs_fq
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_mues' => $idMuestreo,
            ':id_emp'  => $idEmpresa,
            ':ing_q'   => $idUsuarioFirmante,
            ':ifq'     => $incluyeFQ,
            ':imb'     => $incluyeMB,
            ':obs_fq'  => $obsFQ,
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Registra los resultados microbiológicos a las 48 horas y recalcula concepto de aptitud (HU-26, Escenarios 2 y 3).
     */
    public function registrarMicrobiologia48h(
        int $idReporte,
        array $resultadosMicro,
        int $idMicrobiologo,
        string $observacionesMicro = ''
    ): bool {
        $reporte = $this->buscarPorId($idReporte);
        if (!$reporte) {
            throw new RuntimeException("Reporte de agua no encontrado.");
        }

        $this->db->beginTransaction();

        try {
            $sqlIns = "INSERT INTO resultados_agua (
                            id_muestreo, id_parametro_normativo, id_metodo, id_usuario_registro,
                            etapa_captura, resultado_numerico, resultado_texto, cumple_norma
                       ) VALUES (
                            :id_mues, :id_param, :id_metodo, :id_user,
                            'LABORATORIO_48H', :val_num, :val_txt, :cumple
                       ) ON DUPLICATE KEY UPDATE
                            resultado_numerico = VALUES(resultado_numerico),
                            resultado_texto = VALUES(resultado_texto),
                            cumple_norma = VALUES(cumple_norma)";

            $stmtIns = $this->db->prepare($sqlIns);

            $hayIncumplimiento = false;

            foreach ($resultadosMicro as $m) {
                $valorNum = (float)$m['valor_numerico'];
                // Bajo Res. 2115/2007: Coliformes Totales y E. coli deben ser 0 UFC/100 mL. Si >= 1, incumple.
                $cumple = ($valorNum < 1.0);
                if (!$cumple) {
                    $hayIncumplimiento = true;
                }

                $stmtIns->execute([
                    ':id_mues'   => $reporte['id_muestreo'],
                    ':id_param'  => (int)$m['id_parametro_normativo'],
                    ':id_metodo' => (int)$m['id_metodo'],
                    ':id_user'   => $idMicrobiologo,
                    ':val_num'   => $valorNum,
                    ':val_txt'   => (string)$valorNum,
                    ':cumple'    => $cumple ? 1 : 0,
                ]);
            }

            // Evaluar también si algún resultado fisicoquímico in situ ya incumplía norma
            $stmtCheckFQ = $this->db->prepare("SELECT COUNT(*) FROM resultados_agua WHERE id_muestreo = :id AND cumple_norma = 0");
            $stmtCheckFQ->execute([':id' => $reporte['id_muestreo']]);
            if ((int)$stmtCheckFQ->fetchColumn() > 0) {
                $hayIncumplimiento = true;
            }

            $conceptoFinal = $hayIncumplimiento ? 'NO_APTA' : 'APTA';

            // Actualizar reporte con concepto y profesional microbiólogo
            $sqlUpd = "UPDATE reportes_agua SET
                        id_usuario_microbiologo = :id_micro,
                        incluye_microbiologico = 1,
                        concepto_aptitud = :concepto,
                        observaciones_microbiologico = :obs_mb
                       WHERE id_reporte_agua = :id";

            $stmtUpd = $this->db->prepare($sqlUpd);
            $stmtUpd->execute([
                ':id_micro' => $idMicrobiologo,
                ':concepto' => $conceptoFinal,
                ':obs_mb'   => !empty($observacionesMicro) ? trim($observacionesMicro) : null,
                ':id'       => $idReporte,
            ]);

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
