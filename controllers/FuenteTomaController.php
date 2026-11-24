<?php
/*
 * ============================================================================
 * CONTROLADOR: FuenteTomaController (HU-23)
 * ============================================================================
 * Administración de fuentes de captación y puntos de toma asociados.
 * ============================================================================
 */

require_once __DIR__ . '/../models/FuenteToma.php';

class FuenteTomaController
{
    private PDO $db;
    private FuenteToma $modelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new FuenteToma($conexion);
    }

    public function index(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_ver');

        $fuentes = $this->modelo->listarTodas();
        $controladorSlug = 'fuentes-toma';
        require_once __DIR__ . '/../views/fuentes_toma/index.php';
    }

    public function crear(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/fuentes-toma/crear');
            }

            $datos = [
                'nombre_fuente' => trim($_POST['nombre_fuente'] ?? ''),
                'descripcion'   => trim($_POST['descripcion'] ?? ''),
            ];

            if (empty($datos['nombre_fuente'])) {
                guardarOld($datos);
                setFlash('danger', 'El nombre de la fuente de captación es obligatorio.');
                redireccionar('/fuentes-toma/crear');
            }

            if ($this->modelo->existeNombreFuente($datos['nombre_fuente'])) {
                guardarOld($datos);
                setFlash('danger', 'Ya existe una fuente de captación registrada con ese nombre.');
                redireccionar('/fuentes-toma/crear');
            }

            try {
                $this->modelo->crear($datos);
                limpiarOld();
                setFlash('success', 'Fuente de captación registrada correctamente.');
                redireccionar('/fuentes-toma');
            } catch (Throwable $e) {
                guardarOld($datos);
                setFlash('danger', 'Error al registrar la fuente: ' . $e->getMessage());
                redireccionar('/fuentes-toma/crear');
            }
        }

        $controladorSlug = 'fuentes-toma';
        require_once __DIR__ . '/../views/fuentes_toma/crear.php';
    }

    public function puntos(int $idFuente = 0): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_ver');

        $fuente = $this->modelo->buscarPorId($idFuente);
        if (!$fuente) {
            setFlash('danger', 'Fuente de captación no encontrada.');
            redireccionar('/fuentes-toma');
        }

        $puntos = $this->modelo->listarPuntosPorFuente($idFuente);
        $controladorSlug = 'fuentes-toma';
        require_once __DIR__ . '/../views/fuentes_toma/puntos.php';
    }

    public function crearPunto(int $idFuente = 0): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        $fuente = $this->modelo->buscarPorId($idFuente);
        if (!$fuente) {
            setFlash('danger', 'Fuente no encontrada.');
            redireccionar('/fuentes-toma');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error CSRF.');
                redireccionar("/fuentes-toma/puntos/{$idFuente}");
            }

            $datos = [
                'id_fuente_toma'            => $idFuente,
                'nombre_punto'              => trim($_POST['nombre_punto'] ?? ''),
                'requiere_oxigeno_disuelto' => !empty($_POST['requiere_oxigeno_disuelto']) ? 1 : 0,
            ];

            if (empty($datos['nombre_punto'])) {
                setFlash('danger', 'El nombre del punto de toma es obligatorio.');
                redireccionar("/fuentes-toma/puntos/{$idFuente}");
            }

            // Escenario 3: Prevención de puntos duplicados en la misma fuente
            if ($this->modelo->existeNombrePunto($idFuente, $datos['nombre_punto'])) {
                setFlash('danger', 'Ya existe un punto de toma con ese nombre dentro de esta fuente.');
                redireccionar("/fuentes-toma/puntos/{$idFuente}");
            }

            try {
                $this->modelo->crearPunto($datos);
                setFlash('success', 'Punto de toma vinculado exitosamente a la fuente.');
                redireccionar("/fuentes-toma/puntos/{$idFuente}");
            } catch (Throwable $e) {
                setFlash('danger', 'Error al crear punto: ' . $e->getMessage());
                redireccionar("/fuentes-toma/puntos/{$idFuente}");
            }
        }
    }

    public function eliminarPunto(int $idPunto = 0): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_eliminar');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCSRF()) {
            setFlash('danger', 'Operación no válida.');
            redireccionar('/fuentes-toma');
        }

        $punto = $this->modelo->buscarPuntoPorId($idPunto);
        if (!$punto) {
            setFlash('danger', 'Punto no encontrado.');
            redireccionar('/fuentes-toma');
        }

        // Escenario 4: Protección de integridad histórica
        if ($this->modelo->puntoTieneMuestreos($idPunto)) {
            setFlash('danger', 'No es posible eliminar el punto de toma porque tiene registros históricos de muestreo en Cadena de Custodia.');
            redireccionar("/fuentes-toma/puntos/{$punto['id_fuente_toma']}");
        }

        $this->modelo->desactivarPunto($idPunto);
        setFlash('success', 'Punto de toma desactivado correctamente.');
        redireccionar("/fuentes-toma/puntos/{$punto['id_fuente_toma']}");
    }
}
