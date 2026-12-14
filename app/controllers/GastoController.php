<?php

require_once __DIR__ . '/../../core/Tesoreria.php';
require_once __DIR__ . '/../../core/ActivityLogger.php';

class GastoController
{
    private PDO $db;
    private Tesoreria $tesoreria;
    private ActivityLogger $actividad;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->tesoreria = new Tesoreria($db);
        $this->actividad = new ActivityLogger($db);
    }

    public function index(
        ?string $mes = null,
        ?int $categoriaId = null,
        ?string $metodo = null
    ): PDOStatement {
        $sql = "SELECT
                    g.*,
                    cg.nombre AS categoria,
                    cg.color,
                    cg.icono,
                    cp.id AS cierre_id,
                    cp.codigo AS cierre_codigo
                FROM gastos g

                INNER JOIN categorias_gastos cg
                    ON cg.id = g.categoria_id

                LEFT JOIN cierres_profesores cp
                    ON cp.gasto_id = g.id

                WHERE 1 = 1";

        $params = [];

        if (!empty($mes)) {
            $sql .= " AND DATE_FORMAT(g.fecha, '%Y-%m') = ?";
            $params[] = $mes;
        }

        if (!empty($categoriaId)) {
            $sql .= " AND g.categoria_id = ?";
            $params[] = $categoriaId;
        }

        if (!empty($metodo)) {
            $sql .= " AND g.metodo = ?";
            $params[] = $metodo;
        }

        $sql .= " ORDER BY g.fecha DESC, g.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public function store(
        array $data,
        ?int $usuarioId = null
    ): int {
        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $monto = (int) ($data['monto'] ?? 0);
        $concepto = trim($data['concepto'] ?? '');
        $fecha = trim($data['fecha'] ?? '');

        if ($monto <= 0) {
            throw new InvalidArgumentException(
                'El monto del gasto debe ser mayor que cero.'
            );
        }

        if ($concepto === '') {
            throw new InvalidArgumentException(
                'El concepto del gasto es obligatorio.'
            );
        }

        if ($fecha === '') {
            throw new InvalidArgumentException(
                'La fecha del gasto es obligatoria.'
            );
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $sql = "INSERT INTO gastos
                    (
                        categoria_id,
                        concepto,
                        monto,
                        fecha,
                        metodo,
                        observacion
                    )
                    VALUES
                    (
                        :categoria_id,
                        :concepto,
                        :monto,
                        :fecha,
                        :metodo,
                        :observacion
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'categoria_id' => (int) $data['categoria_id'],
                'concepto' => $concepto,
                'monto' => $monto,
                'fecha' => $fecha,
                'metodo' => $data['metodo'] ?? 'transferencia',
                'observacion' => $data['observacion'] ?? null
            ]);

            $gastoId = (int) $this->db->lastInsertId();

            $this->tesoreria->sincronizarGasto(
                $gastoId,
                $monto,
                $fecha,
                $concepto,
                $data['observacion'] ?? null,
                $usuarioId
            );

            $this->actividad->intentar(
                $usuarioId,
                'gastos',
                'Gasto registrado',
                'Se registró el gasto "'
                    . $concepto
                    . '" por $'
                    . number_format($monto, 0, ',', '.')
                    . '.',
                $gastoId,
                '/gastos.php'
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $gastoId;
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

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM gastos
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(
        array $data,
        ?int $usuarioId = null
    ): bool {
        $gastoId = (int) ($data['id'] ?? 0);
        $gastoAnterior = $this->find($gastoId);

        if (!$gastoAnterior) {
            return false;
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $monto = (int) ($data['monto'] ?? 0);
        $concepto = trim($data['concepto'] ?? '');
        $fecha = trim($data['fecha'] ?? '');

        if ($monto <= 0) {
            throw new InvalidArgumentException(
                'El monto del gasto debe ser mayor que cero.'
            );
        }

        if ($concepto === '') {
            throw new InvalidArgumentException(
                'El concepto del gasto es obligatorio.'
            );
        }

        if ($fecha === '') {
            throw new InvalidArgumentException(
                'La fecha del gasto es obligatoria.'
            );
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $sql = "UPDATE gastos SET
                        categoria_id = :categoria_id,
                        concepto = :concepto,
                        monto = :monto,
                        fecha = :fecha,
                        metodo = :metodo,
                        observacion = :observacion
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            $ok = $stmt->execute([
                'id' => $gastoId,
                'categoria_id' => (int) $data['categoria_id'],
                'concepto' => $concepto,
                'monto' => $monto,
                'fecha' => $fecha,
                'metodo' => $data['metodo'] ?? 'transferencia',
                'observacion' => $data['observacion'] ?? null
            ]);

            if (!$ok) {
                throw new RuntimeException(
                    'No fue posible actualizar el gasto.'
                );
            }

            $this->tesoreria->sincronizarGasto(
                $gastoId,
                $monto,
                $fecha,
                $concepto,
                $data['observacion'] ?? null,
                $usuarioId
            );

            $this->actividad->intentar(
                $usuarioId,
                'gastos',
                'Gasto actualizado',
                'Se actualizó el gasto "'
                    . $concepto
                    . '" por $'
                    . number_format($monto, 0, ',', '.')
                    . '.',
                $gastoId,
                '/gastos.php'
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

    public function delete(
        int $id,
        ?int $usuarioId = null
    ): bool {
        $gasto = $this->find($id);

        if (!$gasto) {
            return false;
        }

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $this->tesoreria->eliminarGasto(
                $id,
                $usuarioId
            );

            $stmt = $this->db->prepare(
                "DELETE FROM gastos
                 WHERE id = ?"
            );

            $ok = $stmt->execute([$id]);

            if (!$ok) {
                throw new RuntimeException(
                    'No fue posible eliminar el gasto.'
                );
            }

            $this->actividad->intentar(
                $usuarioId,
                'gastos',
                'Gasto eliminado',
                'Se eliminó el gasto "'
                    . $gasto['concepto']
                    . '" por $'
                    . number_format(
                        (int) $gasto['monto'],
                        0,
                        ',',
                        '.'
                    )
                    . '.',
                $id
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

    public function listarCategorias(): PDOStatement
    {
        return $this->db->query(
            "SELECT *
             FROM categorias_gastos
             WHERE activo = 1
             ORDER BY nombre ASC"
        );
    }

    public function resumen(?string $mes = null): array
    {
        if (empty($mes)) {
            $mes = date('Y-m');
        }

        $stmt = $this->db->prepare(
            "SELECT
                COALESCE(SUM(monto), 0) AS total_mes,
                COUNT(*) AS cantidad_mes
             FROM gastos
             WHERE DATE_FORMAT(fecha, '%Y-%m') = ?"
        );

        $stmt->execute([$mes]);
        $mesResumen = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total_hoy
             FROM gastos
             WHERE fecha = CURDATE()"
        );

        $stmt->execute();
        $hoyResumen = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'total_mes' => (int) ($mesResumen['total_mes'] ?? 0),
            'cantidad_mes' => (int) ($mesResumen['cantidad_mes'] ?? 0),
            'total_hoy' => (int) ($hoyResumen['total_hoy'] ?? 0)
        ];
    }
}
