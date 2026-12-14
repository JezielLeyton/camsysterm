<?php

class PublicController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function cursosPromocion(int $limite = 3): array
    {
        $limite = max(1, min($limite, 6));

        $sql = "SELECT
                    cp.*,
                    e.nombre AS especialidad
                FROM cursos_publicos cp
                INNER JOIN especialidades e
                    ON e.id = cp.especialidad_id
                WHERE cp.activo = 1
                  AND cp.promocion = 1
                ORDER BY cp.orden ASC, cp.titulo ASC
                LIMIT {$limite}";

        $stmt = $this->db->query($sql);
        $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->agregarModalidades($cursos);

        return $cursos;
    }

    public function cursosPublicos(): array
    {
        $sql = "SELECT
                    cp.*,
                    e.nombre AS especialidad
                FROM cursos_publicos cp
                INNER JOIN especialidades e
                    ON e.id = cp.especialidad_id
                WHERE cp.activo = 1
                ORDER BY cp.orden ASC, cp.titulo ASC";

        $stmt = $this->db->query($sql);
        $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->agregarModalidades($cursos);

        return $cursos;
    }

    public function promocionActiva(): array|false
    {
        $sql = "SELECT
                    id,
                    nombre,
                    descripcion,
                    porcentaje_descuento,
                    meses_duracion,
                    fecha_inicio,
                    fecha_fin
                FROM ofertas
                WHERE activo = 1
                  AND mostrar_web = 1
                  AND estado = 'activa'
                  AND (fecha_inicio IS NULL OR fecha_inicio <= CURDATE())
                  AND (fecha_fin IS NULL OR fecha_fin >= CURDATE())
                ORDER BY prioridad DESC, id DESC
                LIMIT 1";

        $stmt = $this->db->query($sql);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function agregarModalidades(array &$cursos): void
    {
        foreach ($cursos as &$curso) {
            $curso['modalidades'] = $this->modalidadesCurso((int) $curso['id']);
        }

        unset($curso);
    }

    private function modalidadesCurso(int $cursoId): array
    {
        $sql = "SELECT
                    cm.id,
                    cm.tipo,
                    cm.frecuencia,
                    cm.precio_id,
                    p.precio,
                    o.id AS oferta_id,
                    o.nombre AS oferta_nombre,
                    o.porcentaje_descuento,
                    o.meses_duracion,
                    CASE
                        WHEN o.id IS NOT NULL AND p.precio IS NOT NULL
                        THEN ROUND(
                            p.precio - (p.precio * o.porcentaje_descuento / 100)
                        )
                        ELSE NULL
                    END AS precio_promocional
                FROM cursos_publicos_modalidades cm
                LEFT JOIN precios p
                    ON p.id = cm.precio_id
                LEFT JOIN ofertas_modalidades om
                    ON om.modalidad_id = cm.id
                LEFT JOIN ofertas o
                    ON o.id = om.oferta_id
                   AND o.activo = 1
                   AND o.mostrar_web = 1
                   AND o.estado = 'activa'
                   AND (o.fecha_inicio IS NULL OR o.fecha_inicio <= CURDATE())
                   AND (o.fecha_fin IS NULL OR o.fecha_fin >= CURDATE())
                WHERE cm.curso_id = ?
                  AND cm.activo = 1
                ORDER BY
                    cm.orden ASC,
                    FIELD(cm.tipo, 'individual', 'grupal'),
                    cm.frecuencia ASC,
                    o.prioridad DESC,
                    o.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cursoId]);

        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $modalidades = [];

        foreach ($filas as $fila) {
            $modalidadId = (int) $fila['id'];

            if (!isset($modalidades[$modalidadId])) {
                $fila['tiene_promocion'] = !empty($fila['oferta_id']);
                $modalidades[$modalidadId] = $fila;
            }
        }

        return array_values($modalidades);
    }
}
