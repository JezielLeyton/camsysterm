<?php

require_once __DIR__ . '/../../core/ActivityLogger.php';

class PromocionController
{
    private PDO $db;
    private ActivityLogger $actividad;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->actividad = new ActivityLogger($db);
    }

    public function index(?string $estado = null): array
    {
        $this->actualizarEstadosAutomaticos();

        $sql = "SELECT
                    o.*,
                    COUNT(DISTINCT om.modalidad_id) AS modalidades_total,
                    COUNT(DISTINCT ao.id) AS alumnos_total
                FROM ofertas o
                LEFT JOIN ofertas_modalidades om
                    ON om.oferta_id = o.id
                LEFT JOIN alumno_ofertas ao
                    ON ao.oferta_id = o.id
                WHERE 1 = 1";

        $params = [];

        if (
            $estado !== null
            && in_array(
                $estado,
                [
                    'borrador',
                    'programada',
                    'activa',
                    'finalizada',
                    'cancelada'
                ],
                true
            )
        ) {
            $sql .= " AND o.estado = ?";
            $params[] = $estado;
        }

        $sql .= " GROUP BY o.id
                  ORDER BY
                    FIELD(
                        o.estado,
                        'activa',
                        'programada',
                        'borrador',
                        'finalizada',
                        'cancelada'
                    ),
                    o.prioridad DESC,
                    o.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resumen(): array
    {
        $this->actualizarEstadosAutomaticos();

        $sql = "SELECT
                    SUM(estado = 'activa') AS activas,
                    SUM(estado = 'programada') AS programadas,
                    SUM(estado = 'borrador') AS borradores,
                    SUM(estado = 'finalizada') AS finalizadas,
                    COUNT(*) AS total
                FROM ofertas";

        $resumen = $this->db
            ->query($sql)
            ->fetch(PDO::FETCH_ASSOC);

        $beneficiados = (int) $this->db
            ->query(
                "SELECT COUNT(DISTINCT alumno_id)
                 FROM alumno_ofertas
                 WHERE activo = 1"
            )
            ->fetchColumn();

        return [
            'activas' => (int) ($resumen['activas'] ?? 0),
            'programadas' => (int) ($resumen['programadas'] ?? 0),
            'borradores' => (int) ($resumen['borradores'] ?? 0),
            'finalizadas' => (int) ($resumen['finalizadas'] ?? 0),
            'total' => (int) ($resumen['total'] ?? 0),
            'beneficiados' => $beneficiados,
        ];
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM ofertas
             WHERE id = ?"
        );

        $stmt->execute([$id]);
        $oferta = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$oferta) {
            return false;
        }

        $oferta['modalidades'] =
            $this->modalidadesAsignadas($id);

        return $oferta;
    }

    public function store(
        array $data,
        ?int $usuarioId = null
    ): int {
        $datos = $this->validar($data);
        $modalidades = $this->normalizarModalidades(
            $data['modalidades'] ?? []
        );

        if (empty($modalidades)) {
            throw new InvalidArgumentException(
                'Debes seleccionar al menos una modalidad.'
            );
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $sql = "INSERT INTO ofertas
                    (
                        nombre,
                        descripcion,
                        estado,
                        prioridad,
                        porcentaje_descuento,
                        meses_duracion,
                        fecha_inicio,
                        fecha_fin,
                        mostrar_web,
                        activo
                    )
                    VALUES
                    (
                        :nombre,
                        :descripcion,
                        :estado,
                        :prioridad,
                        :porcentaje,
                        :meses,
                        :fecha_inicio,
                        :fecha_fin,
                        :mostrar_web,
                        :activo
                    )";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($datos);

            $ofertaId = (int) $this->db->lastInsertId();

            $this->guardarModalidades(
                $ofertaId,
                $modalidades
            );

            $this->actividad->intentar(
                $usuarioId,
                'promociones',
                'Promoción creada',
                'Se creó la promoción "'
                    . $datos['nombre']
                    . '" con '
                    . $datos['porcentaje']
                    . '% de descuento durante '
                    . $datos['meses']
                    . ' meses.',
                $ofertaId,
                '/promociones.php?ver=' . $ofertaId
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $ofertaId;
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

    public function update(
        array $data,
        ?int $usuarioId = null
    ): bool {
        $id = (int) ($data['id'] ?? 0);
        $actual = $this->find($id);

        if (!$actual) {
            throw new RuntimeException(
                'La promoción no existe.'
            );
        }

        $datos = $this->validar($data);
        $modalidades = $this->normalizarModalidades(
            $data['modalidades'] ?? []
        );

        if (empty($modalidades)) {
            throw new InvalidArgumentException(
                'Debes seleccionar al menos una modalidad.'
            );
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $sql = "UPDATE ofertas SET
                        nombre = :nombre,
                        descripcion = :descripcion,
                        estado = :estado,
                        prioridad = :prioridad,
                        porcentaje_descuento = :porcentaje,
                        meses_duracion = :meses,
                        fecha_inicio = :fecha_inicio,
                        fecha_fin = :fecha_fin,
                        mostrar_web = :mostrar_web,
                        activo = :activo
                    WHERE id = :id";

            $datos['id'] = $id;

            $stmt = $this->db->prepare($sql);
            $stmt->execute($datos);

            $stmt = $this->db->prepare(
                "DELETE FROM ofertas_modalidades
                 WHERE oferta_id = ?"
            );

            $stmt->execute([$id]);

            $this->guardarModalidades(
                $id,
                $modalidades
            );

            $this->actividad->intentar(
                $usuarioId,
                'promociones',
                'Promoción actualizada',
                'Se actualizó la promoción "'
                    . $datos['nombre']
                    . '".',
                $id,
                '/promociones.php?ver=' . $id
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

    public function duplicar(
        int $id,
        ?int $usuarioId = null
    ): int {
        $oferta = $this->find($id);

        if (!$oferta) {
            throw new RuntimeException(
                'La promoción no existe.'
            );
        }

        $data = [
            'nombre' => $oferta['nombre'] . ' (copia)',
            'descripcion' => $oferta['descripcion'],
            'estado' => 'borrador',
            'prioridad' => $oferta['prioridad'],
            'porcentaje_descuento' =>
                $oferta['porcentaje_descuento'],
            'meses_duracion' =>
                $oferta['meses_duracion'],
            'fecha_inicio' => null,
            'fecha_fin' => null,
            'mostrar_web' => 0,
            'activo' => 1,
            'modalidades' => array_column(
                $oferta['modalidades'],
                'id'
            ),
        ];

        return $this->store(
            $data,
            $usuarioId
        );
    }

    public function cambiarEstado(
        int $id,
        string $estado,
        ?int $usuarioId = null
    ): bool {
        $permitidos = [
            'borrador',
            'programada',
            'activa',
            'finalizada',
            'cancelada'
        ];

        if (!in_array($estado, $permitidos, true)) {
            throw new InvalidArgumentException(
                'Estado inválido.'
            );
        }

        $oferta = $this->find($id);

        if (!$oferta) {
            throw new RuntimeException(
                'La promoción no existe.'
            );
        }

        $stmt = $this->db->prepare(
            "UPDATE ofertas
             SET estado = ?,
                 activo = ?
             WHERE id = ?"
        );

        $activo = $estado === 'cancelada' ? 0 : 1;

        $ok = $stmt->execute([
            $estado,
            $activo,
            $id
        ]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'promociones',
                'Estado modificado',
                'La promoción "'
                    . $oferta['nombre']
                    . '" cambió a '
                    . $estado
                    . '.',
                $id,
                '/promociones.php?ver=' . $id
            );
        }

        return $ok;
    }

    public function modalidadesDisponibles(): array
    {
        $sql = "SELECT
                    cm.id,
                    cm.curso_id,
                    cm.tipo,
                    cm.frecuencia,
                    cm.activo,
                    cp.titulo AS curso,
                    p.precio
                FROM cursos_publicos_modalidades cm
                INNER JOIN cursos_publicos cp
                    ON cp.id = cm.curso_id
                LEFT JOIN precios p
                    ON p.id = cm.precio_id
                WHERE cp.activo = 1
                  AND cm.activo = 1
                ORDER BY
                    cp.orden ASC,
                    cp.titulo ASC,
                    FIELD(cm.tipo, 'individual', 'grupal'),
                    cm.frecuencia ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function alumnosPromocion(int $ofertaId): array
    {
        $sql = "SELECT
                    ao.*,
                    a.nombre AS alumno,
                    a.rut,
                    cp.titulo AS curso,
                    cm.tipo,
                    cm.frecuencia
                FROM alumno_ofertas ao
                INNER JOIN alumnos a
                    ON a.id = ao.alumno_id
                LEFT JOIN cursos_publicos_modalidades cm
                    ON cm.id = ao.modalidad_id
                LEFT JOIN cursos_publicos cp
                    ON cp.id = cm.curso_id
                WHERE ao.oferta_id = ?
                ORDER BY ao.periodo_inicio DESC, a.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ofertaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function modalidadesAsignadas(
        int $ofertaId
    ): array {
        $sql = "SELECT
                    cm.id,
                    cm.tipo,
                    cm.frecuencia,
                    cp.titulo AS curso,
                    p.precio
                FROM ofertas_modalidades om
                INNER JOIN cursos_publicos_modalidades cm
                    ON cm.id = om.modalidad_id
                INNER JOIN cursos_publicos cp
                    ON cp.id = cm.curso_id
                LEFT JOIN precios p
                    ON p.id = cm.precio_id
                WHERE om.oferta_id = ?
                ORDER BY
                    cp.orden ASC,
                    cp.titulo ASC,
                    cm.orden ASC,
                    cm.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ofertaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function guardarModalidades(
        int $ofertaId,
        array $modalidades
    ): void {
        $stmt = $this->db->prepare(
            "INSERT INTO ofertas_modalidades
                (oferta_id, modalidad_id)
             VALUES
                (?, ?)"
        );

        foreach ($modalidades as $modalidadId) {
            $stmt->execute([
                $ofertaId,
                $modalidadId
            ]);
        }
    }

    private function validar(array $data): array
    {
        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim(
            $data['descripcion'] ?? ''
        );
        $estado = trim(
            $data['estado'] ?? 'borrador'
        );
        $prioridad = (int) (
            $data['prioridad'] ?? 0
        );
        $porcentaje = (float) (
            $data['porcentaje_descuento'] ?? 0
        );
        $meses = (int) (
            $data['meses_duracion'] ?? 0
        );
        $fechaInicio = trim(
            $data['fecha_inicio'] ?? ''
        );
        $fechaFin = trim(
            $data['fecha_fin'] ?? ''
        );

        if ($nombre === '') {
            throw new InvalidArgumentException(
                'El nombre es obligatorio.'
            );
        }

        if (
            $porcentaje <= 0
            || $porcentaje > 100
        ) {
            throw new InvalidArgumentException(
                'El porcentaje debe ser mayor que 0 y menor o igual a 100.'
            );
        }

        if ($meses <= 0) {
            throw new InvalidArgumentException(
                'La duración debe ser de al menos un mes.'
            );
        }

        $estados = [
            'borrador',
            'programada',
            'activa',
            'finalizada',
            'cancelada'
        ];

        if (!in_array($estado, $estados, true)) {
            throw new InvalidArgumentException(
                'El estado seleccionado no es válido.'
            );
        }

        if (
            $fechaInicio !== ''
            && !$this->fechaValida($fechaInicio)
        ) {
            throw new InvalidArgumentException(
                'La fecha de inicio no es válida.'
            );
        }

        if (
            $fechaFin !== ''
            && !$this->fechaValida($fechaFin)
        ) {
            throw new InvalidArgumentException(
                'La fecha de término no es válida.'
            );
        }

        if (
            $fechaInicio !== ''
            && $fechaFin !== ''
            && $fechaFin < $fechaInicio
        ) {
            throw new InvalidArgumentException(
                'La fecha de término no puede ser anterior a la fecha de inicio.'
            );
        }

        return [
            'nombre' => $nombre,
            'descripcion' =>
                $descripcion !== ''
                    ? $descripcion
                    : null,
            'estado' => $estado,
            'prioridad' => $prioridad,
            'porcentaje' => $porcentaje,
            'meses' => $meses,
            'fecha_inicio' =>
                $fechaInicio !== ''
                    ? $fechaInicio
                    : null,
            'fecha_fin' =>
                $fechaFin !== ''
                    ? $fechaFin
                    : null,
            'mostrar_web' =>
                !empty($data['mostrar_web'])
                    ? 1
                    : 0,
            'activo' =>
                !empty($data['activo'])
                    ? 1
                    : 0,
        ];
    }

    private function normalizarModalidades(
        mixed $modalidades
    ): array {
        if (!is_array($modalidades)) {
            return [];
        }

        $resultado = [];

        foreach ($modalidades as $modalidadId) {
            $modalidadId = (int) $modalidadId;

            if ($modalidadId > 0) {
                $resultado[$modalidadId] =
                    $modalidadId;
            }
        }

        return array_values($resultado);
    }

    private function fechaValida(string $fecha): bool
    {
        $objeto = DateTimeImmutable::createFromFormat(
            'Y-m-d',
            $fecha
        );

        return $objeto
            && $objeto->format('Y-m-d') === $fecha;
    }

    private function actualizarEstadosAutomaticos(): void
    {
        $this->db->exec(
            "UPDATE ofertas
             SET estado = 'finalizada'
             WHERE activo = 1
               AND estado IN ('activa', 'programada')
               AND fecha_fin IS NOT NULL
               AND fecha_fin < CURDATE()"
        );

        $this->db->exec(
            "UPDATE ofertas
             SET estado = 'activa'
             WHERE activo = 1
               AND estado = 'programada'
               AND fecha_inicio IS NOT NULL
               AND fecha_inicio <= CURDATE()
               AND (
                    fecha_fin IS NULL
                    OR fecha_fin >= CURDATE()
               )"
        );
    }
}
