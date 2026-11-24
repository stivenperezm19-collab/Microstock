<?php
/*
 * ============================================================================
 * MODELO: MuestraAlimento (HU-28, RF-22)
 * ============================================================================
 * Recepción y análisis microbiológico de muestras de alimentos:
 * - Formato oficial LCB-AMA-001.
 * - Reglas exactas de fechas: Fecha de Análisis automática (hoy), sin fecha de siembra.
 * - Parámetros normativos seleccionados de catálogo (sin escritura libre).
 * - Comparación contra límites de la norma (Res. 1804/1986, Res. 12186, etc.).
 * - Emisión del informe técnico con firmas y concepto de aptitud.
 * ============================================================================
 */

class MuestraAlimento
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT ma.*,
                       p.nombre_producto, tp.nombre_tipo_producto,
                       ec.nombre_empresa, ec.nit AS empresa_nit,
                       ff.numero_ficha, pf.nombre_programa,
                       ua.nombre_completo AS analista_nombre,
                       ui.nombre_completo AS instructor_nombre,
                       (SELECT COUNT(*) FROM resultados_alimentos ra WHERE ra.id_muestra_alimento = ma.id_muestra_alimento) AS total_ensayos
                FROM muestras_alimentos ma
                INNER JOIN productos p ON ma.id_producto = p.id_producto
                INNER JOIN tipos_producto tp ON p.id_tipo_producto = tp.id_tipo_producto
                INNER JOIN empresas_clientes ec ON ma.id_empresa = ec.id_empresa
                LEFT JOIN fichas_formacion ff ON ma.id_ficha = ff.id_ficha
                LEFT JOIN programas_formacion pf ON ff.id_programa = pf.id_programa
                INNER JOIN usuarios ua ON ma.id_usuario_analista = ua.id_usuario
                LEFT JOIN usuarios ui ON ma.id_usuario_instructor = ui.id_usuario
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['concepto'])) {
            $sql .= " AND ma.concepto_aptitud = :concepto";
            $params[':concepto'] = $filtros['concepto'];
        }

        if (!empty($filtros['id_producto'])) {
            $sql .= " AND ma.id_producto = :prod";
            $params[':prod'] = (int)$filtros['id_producto'];
        }

        $sql .= " ORDER BY ma.fecha_recepcion DESC, ma.id_muestra_alimento DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $idMuestra): ?array
    {
        $sql = "SELECT ma.*,
                       p.nombre_producto, tp.id_tipo_producto, tp.nombre_tipo_producto,
                       ec.nombre_empresa, ec.nit AS empresa_nit, ec.municipio AS empresa_municipio,
                       ff.numero_ficha, pf.nombre_programa,
                       ua.nombre_completo AS analista_nombre, ua.titulo_cargo AS analista_cargo,
                       ui.nombre_completo AS instructor_nombre, ui.titulo_cargo AS instructor_cargo
                FROM muestras_alimentos ma
                INNER JOIN productos p ON ma.id_producto = p.id_producto
                INNER JOIN tipos_producto tp ON p.id_tipo_producto = tp.id_tipo_producto
                INNER JOIN empresas_clientes ec ON ma.id_empresa = ec.id_empresa
                LEFT JOIN fichas_formacion ff ON ma.id_ficha = ff.id_ficha
                LEFT JOIN programas_formacion pf ON ff.id_programa = pf.id_programa
                INNER JOIN usuarios ua ON ma.id_usuario_analista = ua.id_usuario
                LEFT JOIN usuarios ui ON ma.id_usuario_instructor = ui.id_usuario
                WHERE ma.id_muestra_alimento = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idMuestra]);
        $muestra = $stmt->fetch();

        if (!$muestra) {
            return null;
        }

        // Obtener resultados analíticos registrados para esta muestra
        $sqlRes = "SELECT ra.*, pn.nombre_parametro, pn.valor_referencia_texto,
                          pn.valor_minimo, pn.valor_maximo,
                          um.simbolo_unidad, m.nombre_metodo,
                          nr.numero_nombre_norma
                   FROM resultados_alimentos ra
                   INNER JOIN parametros_normativos pn ON ra.id_parametro_normativo = pn.id_parametro_normativo
                   INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                   INNER JOIN metodos_analisis m ON ra.id_metodo = m.id_metodo
                   INNER JOIN normas_resoluciones nr ON pn.id_norma = nr.id_norma
                   WHERE ra.id_muestra_alimento = :id
                   ORDER BY pn.nombre_parametro ASC";

        $stmtRes = $this->db->prepare($sqlRes);
        $stmtRes->execute([':id' => $idMuestra]);
        $muestra['resultados'] = $stmtRes->fetchAll();

        return $muestra;
    }

    /**
     * Registra la recepción de una muestra de alimento (HU-28, Escenario 1).
     */
    public function registrarRecepcion(array $datos, int $idAnalista): int
    {
        $idProd   = (int)$datos['id_producto'];
        $idEmp    = (int)$datos['id_empresa'];
        $idFicha  = !empty($datos['id_ficha']) ? (int)$datos['id_ficha'] : null;
        $idInst   = !empty($datos['id_usuario_instructor']) ? (int)$datos['id_usuario_instructor'] : null;
        $marca    = trim($datos['marca'] ?? 'CEFA');
        $lote     = trim($datos['lote'] ?? '');
        $fProd    = !empty($datos['fecha_produccion']) ? $datos['fecha_produccion'] : null;
        $fVenc    = !empty($datos['fecha_vencimiento']) ? $datos['fecha_vencimiento'] : null;
        $fRecep   = !empty($datos['fecha_recepcion']) ? $datos['fecha_recepcion'] : date('Y-m-d');
        $fAnal    = date('Y-m-d'); // Asignación automática de fecha de análisis
        $analisis = trim($datos['analisis_solicitados'] ?? 'Microbiología completa');
        $obs      = !empty($datos['observaciones']) ? trim($datos['observaciones']) : null;

        if (empty($lote)) {
            throw new InvalidArgumentException("El número de lote es obligatorio.");
        }

        // Validar coherencia de fechas (chk_alimentos_produccion_vencimiento)
        if ($fVenc && $fProd && $fVenc < $fProd) {
            throw new InvalidArgumentException("La fecha de vencimiento no puede ser anterior a la fecha de producción.");
        }

        $sql = "INSERT INTO muestras_alimentos (
                    id_ficha, id_producto, id_empresa, id_usuario_analista, id_usuario_instructor,
                    marca, lote, fecha_produccion, fecha_vencimiento, fecha_recepcion, fecha_analisis,
                    analisis_solicitados, concepto_aptitud, observaciones
                ) VALUES (
                    :ficha, :prod, :emp, :analista, :inst,
                    :marca, :lote, :f_prod, :f_venc, :f_recep, :f_anal,
                    :analisis, 'PENDIENTE', :obs
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':ficha'    => $idFicha,
            ':prod'     => $idProd,
            ':emp'      => $idEmp,
            ':analista' => $idAnalista,
            ':inst'     => $idInst,
            ':marca'    => $marca,
            ':lote'     => $lote,
            ':f_prod'   => $fProd,
            ':f_venc'   => $fVenc,
            ':f_recep'  => $fRecep,
            ':f_anal'   => $fAnal,
            ':analisis' => $analisis,
            ':obs'      => $obs,
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Registra un resultado microbiológico y evalúa cumplimiento contra la norma del producto (HU-28, Escenarios 2 y 3).
     */
    public function registrarResultado(
        int $idMuestra,
        int $idParametroNormativo,
        int $idMetodo,
        ?float $resultadoNumerico,
        string $resultadoTexto,
        int $idUsuario
    ): int {
        // Consultar parámetro normativo para comparar límites
        $stmtParam = $this->db->prepare("SELECT valor_minimo, valor_maximo FROM parametros_normativos WHERE id_parametro_normativo = :id");
        $stmtParam->execute([':id' => $idParametroNormativo]);
        $param = $stmtParam->fetch();

        $cumple = true;
        if ($param && $resultadoNumerico !== null) {
            if ($param['valor_minimo'] !== null && $resultadoNumerico < (float)$param['valor_minimo']) {
                $cumple = false;
            }
            if ($param['valor_maximo'] !== null && $resultadoNumerico > (float)$param['valor_maximo']) {
                $cumple = false;
            }
        }

        $sql = "INSERT INTO resultados_alimentos (
                    id_muestra_alimento, id_parametro_normativo, id_metodo, id_usuario_registro,
                    resultado_numerico, resultado_texto, cumple_norma
                ) VALUES (
                    :muestra, :param, :metodo, :user,
                    :res_num, :res_txt, :cumple
                ) ON DUPLICATE KEY UPDATE
                    id_metodo = VALUES(id_metodo),
                    resultado_numerico = VALUES(resultado_numerico),
                    resultado_texto = VALUES(resultado_texto),
                    cumple_norma = VALUES(cumple_norma)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':muestra' => $idMuestra,
            ':param'   => $idParametroNormativo,
            ':metodo'  => $idMetodo,
            ':user'    => $idUsuario,
            ':res_num' => $resultadoNumerico,
            ':res_txt' => trim($resultadoTexto),
            ':cumple'  => $cumple ? 1 : 0,
        ]);

        // Actualizar concepto de la muestra si hay algún incumplimiento
        $stmtCheck = $this->db->prepare("SELECT COUNT(*) FROM resultados_alimentos WHERE id_muestra_alimento = :id AND cumple_norma = 0");
        $stmtCheck->execute([':id' => $idMuestra]);
        $incumplimientos = (int)$stmtCheck->fetchColumn();

        $nuevoConcepto = ($incumplimientos > 0) ? 'NO_APTA' : 'APTA';

        $stmtUpd = $this->db->prepare("UPDATE muestras_alimentos SET concepto_aptitud = :concepto WHERE id_muestra_alimento = :id");
        $stmtUpd->execute([
            ':concepto' => $nuevoConcepto,
            ':id'       => $idMuestra
        ]);

        return (int)$this->db->lastInsertId();
    }
}
