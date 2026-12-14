<?php

require_once __DIR__ . '/../../core/ActivityLogger.php';

class CategoriaGastoController
{
    private PDO $db;
    private ActivityLogger $actividad;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->actividad = new ActivityLogger($db);
    }

    public function index(): PDOStatement
    {
        $sql = "SELECT
                    cg.*,
                    COUNT(g.id) AS total_gastos
                FROM categorias_gastos cg
                LEFT JOIN gastos g
                    ON g.categoria_id = cg.id
                GROUP BY
                    cg.id,
                    cg.nombre,
                    cg.color,
                    cg.icono,
                    cg.activo
                ORDER BY cg.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt;
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT
                cg.*,
                COUNT(g.id) AS total_gastos
             FROM categorias_gastos cg
             LEFT JOIN gastos g
                ON g.categoria_id = cg.id
             WHERE cg.id = ?
             GROUP BY
                cg.id,
                cg.nombre,
                cg.color,
                cg.icono,
                cg.activo"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store(
        array $data,
        ?int $usuarioId = null
    ): int {
        $datos = $this->validar($data);

        if ($this->existeNombre($datos['nombre'])) {
            throw new InvalidArgumentException(
                'Ya existe una categoría de gastos con ese nombre.'
            );
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO categorias_gastos
            (
                nombre,
                color,
                icono,
                activo
            )
            VALUES
            (
                :nombre,
                :color,
                :icono,
                1
            )"
        );

        $stmt->execute([
            'nombre' => $datos['nombre'],
            'color' => $datos['color'],
            'icono' => $datos['icono']
        ]);

        $categoriaId = (int) $this->db->lastInsertId();

        $this->actividad->intentar(
            $usuarioId,
            'categorias_gastos',
            'Categoría de gastos creada',
            'Se creó la categoría de gastos "'
                . $datos['nombre']
                . '".',
            $categoriaId,
            '/categorias_gastos.php'
        );

        return $categoriaId;
    }

    public function update(
        array $data,
        ?int $usuarioId = null
    ): bool {
        $id = (int) ($data['id'] ?? 0);

        if ($id <= 0) {
            throw new InvalidArgumentException(
                'La categoría de gastos no es válida.'
            );
        }

        $categoria = $this->find($id);

        if (!$categoria) {
            return false;
        }

        $datos = $this->validar($data);

        if ($this->existeNombre($datos['nombre'], $id)) {
            throw new InvalidArgumentException(
                'Ya existe otra categoría de gastos con ese nombre.'
            );
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $stmt = $this->db->prepare(
            "UPDATE categorias_gastos SET
                nombre = :nombre,
                color = :color,
                icono = :icono
             WHERE id = :id"
        );

        $ok = $stmt->execute([
            'id' => $id,
            'nombre' => $datos['nombre'],
            'color' => $datos['color'],
            'icono' => $datos['icono']
        ]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'categorias_gastos',
                'Categoría de gastos actualizada',
                'Se actualizó la categoría de gastos "'
                    . $datos['nombre']
                    . '".',
                $id,
                '/categorias_gastos.php'
            );
        }

        return $ok;
    }

    public function activar(
        int $id,
        ?int $usuarioId = null
    ): bool {
        return $this->cambiarEstado(
            $id,
            true,
            $usuarioId
        );
    }

    public function desactivar(
        int $id,
        ?int $usuarioId = null
    ): bool {
        return $this->cambiarEstado(
            $id,
            false,
            $usuarioId
        );
    }

    public function delete(
        int $id,
        ?int $usuarioId = null
    ): bool {
        $categoria = $this->find($id);

        if (!$categoria) {
            return false;
        }

        if ((int) $categoria['total_gastos'] > 0) {
            throw new RuntimeException(
                'La categoría tiene gastos asociados y no puede eliminarse. Puedes desactivarla.'
            );
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $stmt = $this->db->prepare(
            "DELETE FROM categorias_gastos
             WHERE id = ?"
        );

        $ok = $stmt->execute([$id]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'categorias_gastos',
                'Categoría de gastos eliminada',
                'Se eliminó la categoría de gastos "'
                    . $categoria['nombre']
                    . '".',
                $id
            );
        }

        return $ok;
    }

    private function validar(array $data): array
    {
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $color = trim((string) ($data['color'] ?? '#3B82F6'));
        $icono = trim((string) ($data['icono'] ?? '📁'));

        if ($nombre === '') {
            throw new InvalidArgumentException(
                'El nombre de la categoría es obligatorio.'
            );
        }

        if (mb_strlen($nombre) > 60) {
            throw new InvalidArgumentException(
                'El nombre no puede superar los 60 caracteres.'
            );
        }

        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            throw new InvalidArgumentException(
                'El color seleccionado no es válido.'
            );
        }

        if ($icono === '') {
            $icono = '📁';
        }

        if (mb_strlen($icono) > 50) {
            throw new InvalidArgumentException(
                'El icono no puede superar los 50 caracteres.'
            );
        }

        return [
            'nombre' => $nombre,
            'color' => strtoupper($color),
            'icono' => $icono
        ];
    }

    private function existeNombre(
        string $nombre,
        ?int $ignorarId = null
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM categorias_gastos
                WHERE LOWER(nombre) = LOWER(?)";

        $params = [$nombre];

        if ($ignorarId !== null) {
            $sql .= " AND id <> ?";
            $params[] = $ignorarId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    private function cambiarEstado(
        int $id,
        bool $activo,
        ?int $usuarioId = null
    ): bool {
        $categoria = $this->find($id);

        if (!$categoria) {
            return false;
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $stmt = $this->db->prepare(
            "UPDATE categorias_gastos
             SET activo = ?
             WHERE id = ?"
        );

        $ok = $stmt->execute([
            $activo ? 1 : 0,
            $id
        ]);

        if ($ok) {
            $accion = $activo
                ? 'Categoría de gastos activada'
                : 'Categoría de gastos desactivada';

            $detalle = $activo
                ? 'Se activó la categoría de gastos "'
                : 'Se desactivó la categoría de gastos "';

            $this->actividad->intentar(
                $usuarioId,
                'categorias_gastos',
                $accion,
                $detalle . $categoria['nombre'] . '".',
                $id,
                '/categorias_gastos.php'
            );
        }

        return $ok;
    }
}
if (!function_exists('badgeCantidad')) {

    function badgeCantidad(
        int $cantidad,
        string $texto = 'registro'
    ): string {
        if ($cantidad === 0) {

            $color = '#166534';
            $fondo = '#DCFCE7';
            $icono = '🟢';
        } elseif ($cantidad < 20) {

            $color = '#92400E';
            $fondo = '#FEF3C7';
            $icono = '🟡';
        } else {

            $color = '#991B1B';
            $fondo = '#FEE2E2';
            $icono = '🔴';
        }

        return '
            <span style="
                display:inline-block;
                padding:4px 10px;
                border-radius:999px;
                background:' . $fondo . ';
                color:' . $color . ';
                font-weight:bold;
                font-size:13px;
            ">
                ' . $icono . ' '
            . number_format($cantidad, 0, ',', '.')
            . ' '
            . $texto
            . ($cantidad == 1 ? '' : 's') .
            '</span>';
    }
}
