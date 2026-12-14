<?php

class ClaseController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /* =========================
    LISTAR CLASES
    ========================= */
    public function index($pagina = 1, $porPagina = 20, $profesor_id = null, $especialidad_id = null)
    {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT c.*, 
               p.nombre AS profesor,
               s.nombre AS sala,
               COALESCE(e.nombre, 'Sin especialidad') AS especialidad
        FROM clases c
        INNER JOIN profesores p ON c.profesor_id = p.id
        INNER JOIN salas s ON c.sala_id = s.id
        LEFT JOIN especialidades e ON c.especialidad_id = e.id
        WHERE 1=1";

        $params = [];

        if ($profesor_id) {
            $sql .= " AND c.profesor_id = ?";
            $params[] = (int) $profesor_id;
        }

        if ($especialidad_id) {
            $sql .= " AND c.especialidad_id = ?";
            $params[] = (int) $especialidad_id;
        }

        $porPagina = (int) $porPagina;
        $offset = (int) $offset;

        $sql .= " ORDER BY c.id DESC
              LIMIT $porPagina OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public function totalClases($profesor_id = null, $especialidad_id = null)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM clases c
            WHERE 1=1";

        $params = [];

        if ($profesor_id) {
            $sql .= " AND c.profesor_id = ?";
            $params[] = (int) $profesor_id;
        }

        if ($especialidad_id) {
            $sql .= " AND c.especialidad_id = ?";
            $params[] = (int) $especialidad_id;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /* =========================
    VALIDACIÓN PRO REAL
    ========================= */
    public function verificarConflicto($profesor_id, $sala_id, $dia, $inicio, $fin, $excluir_id = null)
    {

        // 🔵 1. CONFLICTO PROFESOR
        $sqlProfesor = "SELECT COUNT(*) 
                        FROM clases
                        WHERE profesor_id = :profesor_id
                        AND dia_semana = :dia
                        AND (:inicio < hora_fin AND :fin > hora_inicio)";

        if ($excluir_id) {
            $sqlProfesor .= " AND id != :id";
        }

        $stmt = $this->db->prepare($sqlProfesor);

        $params = [
            'profesor_id' => $profesor_id,
            'dia' => $dia,
            'inicio' => $inicio,
            'fin' => $fin
        ];

        if ($excluir_id) {
            $params['id'] = $excluir_id;
        }

        $stmt->execute($params);

        if ($stmt->fetchColumn() > 0) {
            return "PROFESOR_OCUPADO";
        }

        // 🔴 2. CONFLICTO SALA
        $sqlSala = "SELECT COUNT(*) 
                    FROM clases
                    WHERE sala_id = :sala_id
                    AND dia_semana = :dia
                    AND (:inicio < hora_fin AND :fin > hora_inicio)";

        if ($excluir_id) {
            $sqlSala .= " AND id != :id";
        }

        $stmt = $this->db->prepare($sqlSala);

        $params = [
            'sala_id' => $sala_id,
            'dia' => $dia,
            'inicio' => $inicio,
            'fin' => $fin
        ];

        if ($excluir_id) {
            $params['id'] = $excluir_id;
        }

        $stmt->execute($params);

        if ($stmt->fetchColumn() > 0) {
            return "SALA_OCUPADA";
        }

        return null;
    }

    /* =========================
    CREAR CLASE
    ========================= */
    public function store($data)
    {

        $conflicto = $this->verificarConflicto(
            $data['profesor_id'],
            $data['sala_id'],
            $data['dia_semana'],
            $data['hora_inicio'],
            $data['hora_fin']
        );

        if ($conflicto) {
            die("❌ Conflicto detectado: " . $conflicto);
        }

        // ✅ CAPACIDAD AUTOMÁTICA
        $capacidad = ($data['tipo'] === 'individual') ? 1 : 4;

        $sql = "INSERT INTO clases 
    (tipo, profesor_id, sala_id, especialidad_id, dia_semana, hora_inicio, hora_fin, capacidad)
    VALUES 
    (:tipo, :profesor_id, :sala_id, :especialidad_id, :dia_semana, :hora_inicio, :hora_fin, :capacidad)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'tipo' => $data['tipo'],
            'profesor_id' => $data['profesor_id'],
            'sala_id' => $data['sala_id'],
            'especialidad_id' => $data['especialidad_id'] ?? null,
            'dia_semana' => $data['dia_semana'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'capacidad' => $capacidad
        ]);
    }

    /* =========================
    ACTUALIZAR CLASE
    ========================= */
    public function update($data)
    {
        $conflicto = $this->verificarConflicto(
            $data['profesor_id'],
            $data['sala_id'],
            $data['dia_semana'],
            $data['hora_inicio'],
            $data['hora_fin'],
            $data['id']
        );

        if ($conflicto) {
            die("❌ Conflicto detectado: " . $conflicto);
        }

        // Capacidad automática
        $capacidad = (
            $data['tipo'] === 'individual'
        ) ? 1 : 4;

        $sql = "UPDATE clases SET
                tipo = :tipo,
                profesor_id = :profesor_id,
                sala_id = :sala_id,
                especialidad_id = :especialidad_id,
                dia_semana = :dia_semana,
                hora_inicio = :hora_inicio,
                hora_fin = :hora_fin,
                capacidad = :capacidad
            WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $actualizada = $stmt->execute([
            'id' => $data['id'],
            'tipo' => $data['tipo'],
            'profesor_id' => $data['profesor_id'],
            'sala_id' => $data['sala_id'],
            'especialidad_id' =>
            $data['especialidad_id'] ?? null,
            'dia_semana' => $data['dia_semana'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'capacidad' => $capacidad
        ]);

        if ($actualizada) {
            $this->sincronizarPromocionesDeClase(
                (int) $data['id']
            );
        }

        return $actualizada;
    }

    /* =========================
    ELIMINAR
    ========================= */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM clases WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /* =========================
    ALUMNOS POR CLASE
    ========================= */
    public function alumnosPorClase($clase_id)
    {

        $sql = "SELECT a.*
                FROM alumnos a
                INNER JOIN clase_alumnos ca ON ca.alumno_id = a.id
                WHERE ca.clase_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clase_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function quitarAlumno(
        $clase_id,
        $alumno_id
    ) {
        $inicioTransaccion =
            !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            /*
         * Elimina todas las filas repetidas que pudieran existir
         * para esa combinación.
         */
            $stmt = $this->db->prepare(
                "DELETE FROM clase_alumnos
             WHERE clase_id = ?
               AND alumno_id = ?"
            );

            $stmt->execute([
                $clase_id,
                $alumno_id
            ]);

            $eliminadas = $stmt->rowCount();

            /*
         * Recalcula la promoción del alumno, porque al quitar una
         * clase puede cambiar su frecuencia semanal.
         */
            if ($eliminadas > 0) {
                $this->sincronizarPromocionAlumno(
                    (int) $alumno_id
                );
            }

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $eliminadas > 0;
        } catch (Throwable $e) {
            if (
                $inicioTransaccion
                && $this->db->inTransaction()
            ) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function asignarAlumno($clase_id, $alumno_id)
    {
        /* CONTAR ALUMNOS ACTUALES */
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
         FROM clase_alumnos
         WHERE clase_id = ?"
        );

        $stmt->execute([$clase_id]);

        $actual = (int) $stmt->fetchColumn();

        /* OBTENER CAPACIDAD */
        $stmt = $this->db->prepare(
            "SELECT capacidad
         FROM clases
         WHERE id = ?"
        );

        $stmt->execute([$clase_id]);

        $capacidad = (int) $stmt->fetchColumn();

        if ($capacidad <= 0) {
            die('❌ La clase no existe o no tiene capacidad configurada.');
        }

        if ($actual >= $capacidad) {
            die('❌ Esta clase ya está llena.');
        }

        /* EVITAR DUPLICADOS */
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
         FROM clase_alumnos
         WHERE clase_id = ?
           AND alumno_id = ?"
        );

        $stmt->execute([
            $clase_id,
            $alumno_id
        ]);

        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $insert = $this->db->prepare(
                "INSERT INTO clase_alumnos
                (clase_id, alumno_id)
             VALUES
                (?, ?)"
            );

            $insert->execute([
                $clase_id,
                $alumno_id
            ]);

            /*
         * Después de asignar la clase ya conocemos:
         *
         * - especialidad;
         * - modalidad individual o grupal;
         * - frecuencia semanal;
         * - fecha de ingreso del alumno.
         */
            $this->sincronizarPromocionAlumno(
                (int) $alumno_id
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return true;
        } catch (Throwable $e) {
            if (
                $inicioTransaccion
                && $this->db->inTransaction()
            ) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
    private function sincronizarPromocionAlumno(
        int $alumnoId
    ): ?int {
        $alumno = $this->buscarAlumnoParaPromocion(
            $alumnoId
        );

        if (
            !$alumno
            || empty($alumno['fecha_inicio'])
        ) {
            return null;
        }

        $fechaInscripcion = $alumno['fecha_inicio'];
        $periodoInicio = date(
            'Y-m',
            strtotime($fechaInscripcion)
        );

        /*
     * Una promoción asignada manualmente tiene prioridad.
     * No debe reemplazarse automáticamente.
     */
        $stmt = $this->db->prepare(
            "SELECT id
         FROM alumno_ofertas
         WHERE alumno_id = ?
           AND activo = 1
           AND (
                observacion IS NULL
                OR observacion NOT LIKE
                    'Asignación automática al asignar clase.%'
           )
           AND ? BETWEEN periodo_inicio AND periodo_fin
         ORDER BY id DESC
         LIMIT 1"
        );

        $stmt->execute([
            $alumnoId,
            $periodoInicio
        ]);

        $asignacionManual = $stmt->fetchColumn();

        if ($asignacionManual) {
            return (int) $asignacionManual;
        }

        $promocion = $this->buscarPromocionParaAlumno(
            $alumnoId,
            $fechaInscripcion
        );

        $asignacionAutomatica =
            $this->buscarAsignacionAutomatica(
                $alumnoId
            );

        /*
     * Todavía puede no existir una modalidad coincidente.
     *
     * Ejemplo: una promoción exige dos clases grupales y
     * solamente se ha asignado la primera.
     */
        if (!$promocion) {
            if (
                $asignacionAutomatica
                && !$this->asignacionUsadaEnCuenta(
                    (int) $asignacionAutomatica['id']
                )
            ) {
                $stmt = $this->db->prepare(
                    "DELETE FROM alumno_ofertas
                 WHERE id = ?"
                );

                $stmt->execute([
                    $asignacionAutomatica['id']
                ]);
            }

            return null;
        }

        $mesesDuracion =
            (int) $promocion['meses_duracion'];

        $precioNormal =
            (int) $promocion['precio_normal'];

        if (
            $mesesDuracion <= 0
            || $precioNormal <= 0
        ) {
            return null;
        }

        $periodoFin = $this->calcularPeriodoFinPromocion(
            $periodoInicio,
            $mesesDuracion
        );

        $observacion =
            'Asignación automática al asignar clase. '
            . 'Inscripción: '
            . $fechaInscripcion
            . '. Curso: '
            . $promocion['curso']
            . '. Modalidad: '
            . $promocion['tipo']
            . '. Frecuencia: '
            . $promocion['frecuencia']
            . '.';

        /*
     * Si la clase recién asignada cambió la frecuencia
     * de 1 a 2, actualizamos la asignación automática,
     * siempre que aún no haya sido usada por una cuenta.
     */
        if (
            $asignacionAutomatica
            && !$this->asignacionUsadaEnCuenta(
                (int) $asignacionAutomatica['id']
            )
        ) {
            $sql = "UPDATE alumno_ofertas SET
                    oferta_id = :oferta_id,
                    modalidad_id = :modalidad_id,
                    porcentaje_descuento =
                        :porcentaje_descuento,
                    meses_duracion =
                        :meses_duracion,
                    periodo_inicio =
                        :periodo_inicio,
                    periodo_fin =
                        :periodo_fin,
                    precio_normal =
                        :precio_normal,
                    activo = 1,
                    observacion =
                        :observacion
                WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id' =>
                (int) $asignacionAutomatica['id'],

                'oferta_id' =>
                (int) $promocion['oferta_id'],

                'modalidad_id' =>
                (int) $promocion['modalidad_id'],

                'porcentaje_descuento' =>
                (float) $promocion['porcentaje_descuento'],

                'meses_duracion' =>
                $mesesDuracion,

                'periodo_inicio' =>
                $periodoInicio,

                'periodo_fin' =>
                $periodoFin,

                'precio_normal' =>
                $precioNormal,

                'observacion' =>
                $observacion
            ]);

            return (int) $asignacionAutomatica['id'];
        }

        /*
     * Si una asignación automática ya fue usada en una
     * mensualidad, queda congelada y no la modificamos.
     */
        if ($asignacionAutomatica) {
            return (int) $asignacionAutomatica['id'];
        }

        $sql = "INSERT INTO alumno_ofertas
            (
                alumno_id,
                oferta_id,
                modalidad_id,
                porcentaje_descuento,
                meses_duracion,
                periodo_inicio,
                periodo_fin,
                precio_normal,
                activo,
                observacion
            )
            VALUES
            (
                :alumno_id,
                :oferta_id,
                :modalidad_id,
                :porcentaje_descuento,
                :meses_duracion,
                :periodo_inicio,
                :periodo_fin,
                :precio_normal,
                1,
                :observacion
            )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'alumno_id' =>
            $alumnoId,

            'oferta_id' =>
            (int) $promocion['oferta_id'],

            'modalidad_id' =>
            (int) $promocion['modalidad_id'],

            'porcentaje_descuento' =>
            (float) $promocion['porcentaje_descuento'],

            'meses_duracion' =>
            $mesesDuracion,

            'periodo_inicio' =>
            $periodoInicio,

            'periodo_fin' =>
            $periodoFin,

            'precio_normal' =>
            $precioNormal,

            'observacion' =>
            $observacion
        ]);

        return (int) $this->db->lastInsertId();
    }
    private function sincronizarPromocionesDeClase(
        int $claseId
    ): void {
        $stmt = $this->db->prepare(
            "SELECT DISTINCT alumno_id
         FROM clase_alumnos
         WHERE clase_id = ?"
        );

        $stmt->execute([$claseId]);

        $alumnos = $stmt->fetchAll(
            PDO::FETCH_COLUMN
        );

        foreach ($alumnos as $alumnoId) {
            $this->sincronizarPromocionAlumno(
                (int) $alumnoId
            );
        }
    }
    private function buscarPromocionParaAlumno(
        int $alumnoId,
        string $fechaInscripcion
    ): array|false {
        $sql = "SELECT
                o.id AS oferta_id,
                o.nombre AS promocion,
                o.porcentaje_descuento,
                o.meses_duracion,
                o.prioridad,

                cm.id AS modalidad_id,
                cm.tipo,
                cm.frecuencia,

                cp.titulo AS curso,

                p.precio AS precio_normal

            FROM (
                SELECT
                    c.especialidad_id,
                    c.tipo,

                    CASE
                        WHEN COUNT(*) >= 2 THEN 2
                        ELSE COUNT(*)
                    END AS frecuencia

                FROM clase_alumnos ca

                INNER JOIN clases c
                    ON c.id = ca.clase_id

                WHERE ca.alumno_id = :alumno_id

                GROUP BY
                    c.especialidad_id,
                    c.tipo
            ) AS modalidad_alumno

            INNER JOIN cursos_publicos cp
                ON cp.especialidad_id =
                    modalidad_alumno.especialidad_id
               AND cp.activo = 1

            INNER JOIN cursos_publicos_modalidades cm
                ON cm.curso_id = cp.id
               AND cm.tipo =
                    modalidad_alumno.tipo
               AND cm.frecuencia =
                    modalidad_alumno.frecuencia
               AND cm.activo = 1

            INNER JOIN ofertas_modalidades om
                ON om.modalidad_id = cm.id

            INNER JOIN ofertas o
                ON o.id = om.oferta_id
               AND o.activo = 1
               AND o.estado IN (
                    'programada',
                    'activa',
                    'finalizada'
               )

               AND (
                    o.fecha_inicio IS NULL
                    OR :fecha_inicio
                        >= o.fecha_inicio
               )

               AND (
                    o.fecha_fin IS NULL
                    OR :fecha_fin
                        <= o.fecha_fin
               )

            LEFT JOIN precios p
                ON p.id = cm.precio_id

            ORDER BY
                o.prioridad DESC,
                o.id DESC

            LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'alumno_id' =>
            $alumnoId,

            'fecha_inicio' =>
            $fechaInscripcion,

            'fecha_fin' =>
            $fechaInscripcion
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    private function buscarAlumnoParaPromocion(
        int $alumnoId
    ): array|false {
        $stmt = $this->db->prepare(
            "SELECT id, fecha_inicio
         FROM alumnos
         WHERE id = ?"
        );

        $stmt->execute([$alumnoId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function buscarAsignacionAutomatica(
        int $alumnoId
    ): array|false {
        $stmt = $this->db->prepare(
            "SELECT *
         FROM alumno_ofertas
         WHERE alumno_id = ?
           AND observacion LIKE
                'Asignación automática al asignar clase.%'
         ORDER BY id DESC
         LIMIT 1"
        );

        $stmt->execute([$alumnoId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function asignacionUsadaEnCuenta(
        int $asignacionId
    ): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
         FROM cuentas
         WHERE oferta_alumno_id = ?"
        );

        $stmt->execute([$asignacionId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    private function calcularPeriodoFinPromocion(
        string $periodoInicio,
        int $mesesDuracion
    ): string {
        $inicio = DateTimeImmutable::createFromFormat(
            '!Y-m',
            $periodoInicio
        );

        if (!$inicio) {
            throw new InvalidArgumentException(
                'El período de inicio no es válido.'
            );
        }

        return $inicio
            ->modify(
                '+'
                    . ($mesesDuracion - 1)
                    . ' months'
            )
            ->format('Y-m');
    }

    /* =========================
    LISTAS AUXILIARES
    ========================= */
    public function listarProfesores()
    {
        return $this->db->query("SELECT * FROM profesores ORDER BY nombre");
    }

    public function listarSalas()
    {
        return $this->db->query("SELECT * FROM salas ORDER BY nombre");
    }

    public function listarEspecialidades()
    {
        return $this->db->query("SELECT * FROM especialidades ORDER BY nombre");
    }

    public function listarAlumnos()
    {
        return $this->db->query("SELECT * FROM alumnos ORDER BY nombre");
    }

    public function profesoresPorEspecialidad($especialidad_id)
    {

        $sql = "SELECT p.id, p.nombre
                FROM profesores p
                INNER JOIN profesor_especialidad pe 
                    ON pe.profesor_id = p.id
                WHERE pe.especialidad_id = ?
                ORDER BY p.nombre";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$especialidad_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function clasesPorSala($sala_id)
    {

        $sql = "SELECT c.*, 
                       p.nombre AS profesor,
                       e.nombre AS especialidad
                FROM clases c
                INNER JOIN profesores p ON c.profesor_id = p.id
                INNER JOIN especialidades e ON c.especialidad_id = e.id
                WHERE c.sala_id = ?
                ORDER BY c.dia_semana, c.hora_inicio";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$sala_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find($id)
    {

        $sql = "SELECT * FROM clases WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function especialidadesPorProfesor($profesor_id)
    {
        $sql = "SELECT e.id, e.nombre
            FROM especialidades e
            INNER JOIN profesor_especialidad pe
                ON pe.especialidad_id = e.id
            WHERE pe.profesor_id = ?
            ORDER BY e.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $profesor_id]);

        return $stmt;
    }
    public function listarDiasActivos()
    {
        return $this->db->query(
            "SELECT *
         FROM dias_clases
         WHERE activo = 1
         ORDER BY orden ASC"
        );
    }
    /* =========================
HORARIO POR PROFESOR
========================= */

    public function clasesPorProfesor($profesorId)
    {
        $sql = "
        SELECT
            c.*,
            s.nombre AS sala,
            e.nombre AS especialidad,
            p.nombre AS profesor
        FROM clases c
        INNER JOIN salas s
            ON s.id = c.sala_id
        LEFT JOIN especialidades e
            ON e.id = c.especialidad_id
        INNER JOIN profesores p
            ON p.id = c.profesor_id
        WHERE c.profesor_id = ?
        ORDER BY
            FIELD(
                c.dia_semana,
                'lunes',
                'martes',
                'miercoles',
                'jueves',
                'viernes',
                'sabado',
                'domingo'
            ),
            c.hora_inicio
    ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$profesorId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function profesor($id)
    {
        $stmt = $this->db->prepare("
        SELECT *
        FROM profesores
        WHERE id = ?
        LIMIT 1
    ");

        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function resumenProfesor($profesorId)
    {
        $sql = "
        SELECT
            COUNT(*) AS clases,
            SUM(
                TIME_TO_SEC(
                    TIMEDIFF(hora_fin,hora_inicio)
                ) / 3600
            ) AS horas
        FROM clases
        WHERE profesor_id = ?
    ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$profesorId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
