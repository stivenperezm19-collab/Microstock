<?php
/*
 * ============================================================================
 * MODELO: DashboardDocumental (HU-19, HU-13, RF-24)
 * ============================================================================
 * Repositorio centralizado de consulta documental técnica:
 * - Informes de Calidad del Agua (LCB-AP-003).
 * - Informes de Microbiología de Alimentos (LCB-AMA-001).
 * - Actas Diarias de Cadena de Custodia.
 * - Estadísticas consolidadas para auditorías internas/externas.
 * ============================================================================
 */

class DashboardDocumental
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Retorna indicadores globales de expedición documental.
     */
    public function obtenerEstadisticas(): array
    {
        $stats = [];

        // Reportes de Agua
        $stmtAgua = $this->db->query("SELECT 
                                        COUNT(*) AS total,
                                        SUM(CASE WHEN concepto_aptitud = 'APTA' THEN 1 ELSE 0 END) AS aptas,
                                        SUM(CASE WHEN concepto_aptitud = 'NO_APTA' THEN 1 ELSE 0 END) AS no_aptas
                                      FROM reportes_agua");
        $resAgua = $stmtAgua->fetch();
        $stats['agua_total']    = (int)($resAgua['total'] ?? 0);
        $stats['agua_aptas']    = (int)($resAgua['aptas'] ?? 0);
        $stats['agua_no_aptas'] = (int)($resAgua['no_aptas'] ?? 0);

        // Muestras de Alimentos
        $stmtAlim = $this->db->query("SELECT 
                                        COUNT(*) AS total,
                                        SUM(CASE WHEN concepto_aptitud = 'APTA' THEN 1 ELSE 0 END) AS aptas,
                                        SUM(CASE WHEN concepto_aptitud = 'NO_APTA' THEN 1 ELSE 0 END) AS no_aptas
                                      FROM muestras_alimentos");
        $resAlim = $stmtAlim->fetch();
        $stats['alim_total']    = (int)($resAlim['total'] ?? 0);
        $stats['alim_aptas']    = (int)($resAlim['aptas'] ?? 0);
        $stats['alim_no_aptas'] = (int)($resAlim['no_aptas'] ?? 0);

        // Actas Diarias de Cadena de Custodia
        $stmtCust = $this->db->query("SELECT COUNT(DISTINCT fecha_muestreo) FROM muestreos_cadena_custodia");
        $stats['custodia_dias'] = (int)$stmtCust->fetchColumn();

        $stats['total_documentos'] = $stats['agua_total'] + $stats['alim_total'] + $stats['custodia_dias'];

        return $stats;
    }

    /**
     * Lista cronológicamente todos los documentos oficiales generados con filtros multidimensionales.
     */
    public function listarDocumentos(array $filtros = []): array
    {
        $documentos = [];
        $categoria = trim($filtros['categoria'] ?? '');
        $anio = trim($filtros['anio'] ?? '');
        $mes = trim($filtros['mes'] ?? '');
        $busqueda = trim($filtros['busqueda'] ?? '');

        // 1. REPORTES DE AGUA (LCB-AP-003)
        if (empty($categoria) || $categoria === 'AGUA') {
            $sqlAgua = "SELECT ra.id_reporte_agua, ra.fecha_reporte, ra.concepto_aptitud,
                               ec.nombre_empresa, pt.nombre_punto, ft.nombre_fuente,
                               mc.numero_radicacion
                        FROM reportes_agua ra
                        INNER JOIN empresas_clientes ec ON ra.id_empresa = ec.id_empresa
                        INNER JOIN muestreos_cadena_custodia mc ON ra.id_muestreo = mc.id_muestreo
                        INNER JOIN puntos_toma pt ON mc.id_punto_toma = pt.id_punto_toma
                        INNER JOIN fuentes_toma ft ON pt.id_fuente_toma = ft.id_fuente_toma
                        WHERE 1=1";
            $pAgua = [];

            if ($anio !== '') {
                $sqlAgua .= " AND YEAR(ra.fecha_reporte) = :anio";
                $pAgua[':anio'] = $anio;
            }
            if ($mes !== '') {
                $sqlAgua .= " AND MONTH(ra.fecha_reporte) = :mes";
                $pAgua[':mes'] = $mes;
            }
            if ($busqueda !== '') {
                $sqlAgua .= " AND (ec.nombre_empresa LIKE :q OR pt.nombre_punto LIKE :q OR mc.numero_radicacion LIKE :q)";
                $pAgua[':q'] = "%{$busqueda}%";
            }

            $stmtAgua = $this->db->prepare($sqlAgua);
            $stmtAgua->execute($pAgua);

            foreach ($stmtAgua->fetchAll() as $r) {
                $documentos[] = [
                    'id_referencia'   => $r['id_reporte_agua'],
                    'tipo_documento'  => 'AGUA',
                    'codigo_formato'  => 'LCB-AP-' . str_pad($r['id_reporte_agua'], 4, '0', STR_PAD_LEFT),
                    'titulo'          => 'Informe de Calidad del Agua Potable',
                    'subtitulo'       => $r['nombre_punto'] . ' · ' . $r['nombre_fuente'] . ' (Rad: #' . str_pad($r['numero_radicacion'], 4, '0', STR_PAD_LEFT) . ')',
                    'cliente'         => $r['nombre_empresa'],
                    'fecha_emision'   => $r['fecha_reporte'],
                    'concepto'        => $r['concepto_aptitud'],
                    'enlace_pdf'      => '/reportes-agua/ver-pdf/' . $r['id_reporte_agua'] . '/completo',
                    'enlace_parcial'  => '/reportes-agua/ver-pdf/' . $r['id_reporte_agua'] . '/solo_fq',
                ];
            }
        }

        // 2. REPORTES DE ALIMENTOS (LCB-AMA-001)
        if (empty($categoria) || $categoria === 'ALIMENTO') {
            $sqlAlim = "SELECT ma.id_muestra_alimento, ma.fecha_recepcion, ma.fecha_analisis, ma.concepto_aptitud,
                               ma.lote, ma.marca, p.nombre_producto, ec.nombre_empresa, ff.numero_ficha
                        FROM muestras_alimentos ma
                        INNER JOIN productos p ON ma.id_producto = p.id_producto
                        INNER JOIN empresas_clientes ec ON ma.id_empresa = ec.id_empresa
                        LEFT JOIN fichas_formacion ff ON ma.id_ficha = ff.id_ficha
                        WHERE 1=1";
            $pAlim = [];

            if ($anio !== '') {
                $sqlAlim .= " AND YEAR(ma.fecha_analisis) = :anio";
                $pAlim[':anio'] = $anio;
            }
            if ($mes !== '') {
                $sqlAlim .= " AND MONTH(ma.fecha_analisis) = :mes";
                $pAlim[':mes'] = $mes;
            }
            if ($busqueda !== '') {
                $sqlAlim .= " AND (ec.nombre_empresa LIKE :q OR p.nombre_producto LIKE :q OR ma.lote LIKE :q)";
                $pAlim[':q'] = "%{$busqueda}%";
            }

            $stmtAlim = $this->db->prepare($sqlAlim);
            $stmtAlim->execute($pAlim);

            foreach ($stmtAlim->fetchAll() as $r) {
                $sub = "Lote: " . $r['lote'] . " · Marca: " . $r['marca'];
                if (!empty($r['numero_ficha'])) {
                    $sub .= " · Ficha: " . $r['numero_ficha'];
                }

                $documentos[] = [
                    'id_referencia'   => $r['id_muestra_alimento'],
                    'tipo_documento'  => 'ALIMENTO',
                    'codigo_formato'  => 'LCB-AMA-' . str_pad($r['id_muestra_alimento'], 4, '0', STR_PAD_LEFT),
                    'titulo'          => 'Informe Microbiológico: ' . $r['nombre_producto'],
                    'subtitulo'       => $sub,
                    'cliente'         => $r['nombre_empresa'],
                    'fecha_emision'   => $r['fecha_analisis'],
                    'concepto'        => $r['concepto_aptitud'],
                    'enlace_pdf'      => '/alimentos/ver-pdf/' . $r['id_muestra_alimento'],
                    'enlace_parcial'  => null,
                ];
            }
        }

        // 3. ACTAS DIARIAS DE CADENA DE CUSTODIA
        if (empty($categoria) || $categoria === 'CUSTODIA') {
            $sqlCust = "SELECT mc.fecha_muestreo, COUNT(*) AS tomas_dia,
                               GROUP_CONCAT(DISTINCT pt.nombre_punto SEPARATOR ', ') AS puntos_cubiertos
                        FROM muestreos_cadena_custodia mc
                        INNER JOIN puntos_toma pt ON mc.id_punto_toma = pt.id_punto_toma
                        WHERE 1=1";
            $pCust = [];

            if ($anio !== '') {
                $sqlCust .= " AND YEAR(mc.fecha_muestreo) = :anio";
                $pCust[':anio'] = $anio;
            }
            if ($mes !== '') {
                $sqlCust .= " AND MONTH(mc.fecha_muestreo) = :mes";
                $pCust[':mes'] = $mes;
            }
            if ($busqueda !== '') {
                $sqlCust .= " AND pt.nombre_punto LIKE :q";
                $pCust[':q'] = "%{$busqueda}%";
            }

            $sqlCust .= " GROUP BY mc.fecha_muestreo ORDER BY mc.fecha_muestreo DESC";

            $stmtCust = $this->db->prepare($sqlCust);
            $stmtCust->execute($pCust);

            foreach ($stmtCust->fetchAll() as $r) {
                $documentos[] = [
                    'id_referencia'   => $r['fecha_muestreo'],
                    'tipo_documento'  => 'CUSTODIA',
                    'codigo_formato'  => 'ACTA-' . date('Ymd', strtotime($r['fecha_muestreo'])),
                    'titulo'          => 'Acta Diaria de Cadena de Custodia (In Situ)',
                    'subtitulo'       => $r['tomas_dia'] . ' Tomas in situ (' . substr($r['puntos_cubiertos'], 0, 60) . '...)',
                    'cliente'         => 'CEFA SENA Regional Huila',
                    'fecha_emision'   => $r['fecha_muestreo'],
                    'concepto'        => 'CONSOLIDADO',
                    'enlace_pdf'      => '/cadena-custodia/diaria-pdf/' . $r['fecha_muestreo'],
                    'enlace_parcial'  => null,
                ];
            }
        }

        // Ordenar cronológicamente descendente por fecha de emisión
        usort($documentos, fn($a, $b) => strcmp($b['fecha_emision'], $a['fecha_emision']));

        return $documentos;
    }
}
