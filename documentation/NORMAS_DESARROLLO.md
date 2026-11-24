# NORMAS GENERALES DE DESARROLLO DE SOFTWARE - MICROSTOC (CEFA)

Este documento establece el marco de trabajo, estándares de ingeniería y directrices de calidad aplicables a todo el ciclo de vida del software **MICROSTOC CEFA**.

---

## 1. Análisis Previo
- **Inspección integral:** Antes de realizar cualquier cambio, se debe analizar la arquitectura, dependencias y relaciones entre módulos.
- **Comprensión funcional:** No modificar ni crear archivos sin justificación técnica y entendimiento de su impacto en el ecosistema.

## 2. Calidad de Código y Arquitectura
- **Principios rectores:** Aplicación estricta de SOLID, DRY, KISS y YAGNI.
- **Patrón Arquitectónico:** MVC estricto (Modelo - Vista - Controlador) en PHP nativo modular y escalable.
  - **Modelos (`/models`):** Único punto de contacto con la base de datos (PDO con sentencias preparadas). Reglas de integridad de negocio.
  - **Vistas (`/views`):** Presentación HTML5 semántico, componentes reutilizables, sin lógica de negocio ni SQL.
  - **Controladores (`/controllers`):** Orquestación de peticiones, validación de entrada, control de flujo y carga de vistas.
  - **Front Controller (`/public/index.php`):** Punto único de entrada, enrutamiento seguro y gestión centralizada de excepciones.
- **Convenciones:** Nomenclatura descriptiva (PascalCase para Clases, camelCase para métodos/variables, snake_case para base de datos).

## 3. Protección del Proyecto
- Respeto irrestricto de las funcionalidades operativas existentes.
- Prohibida la eliminación o sobreescritura destructiva de configuraciones o archivos sin respaldo o justificación explícita.
- Garantía de compatibilidad regresiva en refactorizaciones.

## 4. Seguridad de Grado Empresarial
- **Protección contra Inyección SQL:** Uso obligatorio de PDO con `PDO::ATTR_EMULATE_PREPARES => false` y consultas preparadas con parámetros vinculados (`bindValue` / `bindParam`).
- **Prevención XSS:** Escapado riguroso de salidas hacia la vista mediante `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Prevención CSRF:** Tokens de verificación en todos los formularios con mutaciones de estado (POST/PUT/DELETE).
- **Control de Acceso Basado en Roles (RBAC):** Alineado con la tabla `permisos_rol` de la base de datos (`SEGURIDAD`, `INVENTARIO`, `PRESTAMOS`, etc.).
- **Almacenamiento de Credenciales:** Hashing criptográfico mediante `password_hash($pass, PASSWORD_BCRYPT)` y verificación con `password_verify()`.

## 5. Base de Datos
- **Consistencia relacional:** Cumplimiento de la Tercera Forma Normal (3FN), llaves primarias y foráneas con restricciones de integridad referencial (`RESTRICT` / `CASCADE` según corresponda).
- **Transacciones ACID:** Uso de `$pdo->beginTransaction()`, `commit()` y `rollBack()` en operaciones multidominio (ej. asignación de préstamos, registros de cadena de custodia y resultados analíticos).
- **Prohibición de consultas N+1:** Optimización de `JOIN`s en los modelos para cargas eficientes de datos relacionales.

## 6. Interfaz de Usuario (UI/UX) y Estilos
- **Framework oficial:** Uso exclusivo de **Bootstrap 5**.
- **Separación estricta de presentación:**
  - Todo el CSS personalizado debe residir obligatoriamente en un archivo externo: `public/css/styles.css`.
  - **Prohibido:** Estilos en línea (`style="..."`) dentro de etiquetas HTML.
  - **Prohibido:** Bloques `<style>` embebidos dentro de las vistas (`.php` / `.html`).
- Componentes modulares reutilizables (`views/layouts/header.php`, `footer.php`, `sidebar.php`, modales, alertas de estado).
- Feedback visual claro para el usuario (estados de carga, confirmación de operaciones, badges semánticos de estado).

## 7. Pruebas y Validaciones
- Verificación funcional manual y/o automatizada de cada flujo antes de declararlo completado.
- Pruebas de límites (entradas nulas, formatos inválidos, desbordamiento de stock, fechas inconsistentes).
- Cero tolerancia a errores no controlados en pantalla o advertencias PHP (Notice / Warning).

## 8. Documentación Continua
- Registro de decisiones de arquitectura y bitácora técnica de cambios.
- Comentarios explicativos en código complejo manteniendo la claridad y limpieza del código base.

## 9. Flujo Obligatorio de Trabajo
1. **Fase 1 (Diagnóstico):** Identificar la necesidad o falla.
2. **Fase 2 (Propuesta):** Plantear la solución técnica y los archivos afectados.
3. **Fase 3 (Implementación):** Realizar cambios modulares y controlados.
4. **Fase 4 (Verificación):** Comprobar que no hay regresiones ni errores colaterales.
5. **Fase 5 (Entrega):** Resumir los cambios y documentar el estado resultante.

---
> **Regla de Oro:** Calidad, seguridad, estabilidad, mantenibilidad y escalabilidad siempre por encima de la rapidez.
