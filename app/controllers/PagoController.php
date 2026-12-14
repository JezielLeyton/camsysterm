<?php

require_once __DIR__ . '/../../core/Tesoreria.php';
require_once __DIR__ . '/../../core/ActivityLogger.php';

class PagoController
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

    public function pagar(
        array $data,
        ?int $usuarioId = null
    ): int {
        if (
            !isset($data['cuenta_id'])
            || !is_numeric($data['cuenta_id'])
        ) {
            throw new InvalidArgumentException(
                'Cuenta inválida.'
            );
        }

        if (
            !isset($data['monto'])
            || !is_numeric($data['monto'])
            || (int) $data['monto'] <= 0
        ) {
            throw new InvalidArgumentException(
                'Monto inválido.'
            );
        }

        $cuentaId = (int) $data['cuenta_id'];
        $monto = (int) $data['monto'];
        $metodo = trim($data['metodo'] ?? 'efectivo');

        if ($usuarioId === null && !empty($_SESSION['usuario_id'])) {
            $usuarioId = (int) $_SESSION['usuario_id'];
        }

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $stmt = $this->db->prepare(
                "SELECT
                    c.id,
                    c.alumno_id,
                    c.periodo,
                    c.concepto,
                    c.monto_total,
                    c.monto_pagado,
                    c.estado,
                    a.nombre AS alumno
                 FROM cuentas c
                 INNER JOIN alumnos a
                    ON a.id = c.alumno_id
                 WHERE c.id = ?
                 FOR UPDATE"
            );

            $stmt->execute([$cuentaId]);
            $cuenta = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$cuenta) {
                throw new RuntimeException(
                    'La cuenta no existe.'
                );
            }

            if ($cuenta['estado'] === 'pagado') {
                throw new RuntimeException(
                    'Esta cuenta ya está pagada.'
                );
            }

            $saldo = (int) $cuenta['monto_total']
                - (int) $cuenta['monto_pagado'];

            if ($monto > $saldo) {
                throw new RuntimeException(
                    'El pago supera el saldo pendiente.'
                );
            }

            $stmt = $this->db->prepare(
                "INSERT INTO pagos
                    (cuenta_id, monto, metodo)
                 VALUES
                    (?, ?, ?)"
            );

            $stmt->execute([
                $cuentaId,
                $monto,
                $metodo
            ]);

            $pagoId = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                "UPDATE cuentas
                 SET monto_pagado = monto_pagado + ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $monto,
                $cuentaId
            ]);

            $stmt = $this->db->prepare(
                "UPDATE cuentas
                 SET estado = CASE
                    WHEN monto_pagado >= monto_total
                        THEN 'pagado'
                    WHEN monto_pagado > 0
                        THEN 'parcial'
                    ELSE 'pendiente'
                 END
                 WHERE id = ?"
            );

            $stmt->execute([$cuentaId]);

            $this->marcarMatriculaPagadaSiCorresponde(
                $cuentaId
            );

            $fechaPago = date('Y-m-d H:i:s');

            $this->tesoreria->registrarPago(
                $pagoId,
                $monto,
                $fechaPago,
                $cuenta['alumno'],
                $cuenta['concepto'],
                $cuenta['periodo'],
                $usuarioId
            );

            $this->actividad->intentar(
                $usuarioId,
                'pagos',
                'Pago registrado',
                'Se registró un pago de $'
                    . number_format($monto, 0, ',', '.')
                    . ' para '
                    . $cuenta['alumno']
                    . ' por concepto de '
                    . $cuenta['concepto']
                    . '.',
                $pagoId,
                '/pago_comprobante.php?id=' . $pagoId
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $pagoId;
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

    private function marcarMatriculaPagadaSiCorresponde(
        int $cuentaId
    ): bool {
        $stmt = $this->db->prepare(
            "SELECT
                alumno_id,
                concepto,
                estado
             FROM cuentas
             WHERE id = ?"
        );

        $stmt->execute([$cuentaId]);
        $cuenta = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cuenta) {
            return false;
        }

        if (
            $cuenta['concepto'] === 'matricula'
            && $cuenta['estado'] === 'pagado'
        ) {
            $stmt = $this->db->prepare(
                "UPDATE alumnos
                 SET matricula_pagada = 1
                 WHERE id = ?"
            );

            return $stmt->execute([
                $cuenta['alumno_id']
            ]);
        }

        return false;
    }

    public function historialPorCuenta(
        int $cuentaId
    ): array {
        $sql = "SELECT *
                FROM pagos
                WHERE cuenta_id = ?
                ORDER BY fecha DESC, id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cuentaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): array|false
    {
        $sql = "SELECT
                    p.*,
                    c.alumno_id,
                    c.periodo,
                    c.concepto,
                    c.monto_total,
                    a.nombre AS alumno,
                    a.rut AS alumno_rut,
                    a.email AS alumno_email,
                    a.telefono AS alumno_telefono
                FROM pagos p
                INNER JOIN cuentas c
                    ON c.id = p.cuenta_id
                INNER JOIN alumnos a
                    ON a.id = c.alumno_id
                WHERE p.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function apoderadoPrincipal(
        int $alumnoId
    ): array|false {
        $sql = "SELECT ap.*
                FROM apoderados ap
                INNER JOIN alumno_apoderado aa
                    ON aa.apoderado_id = ap.id
                WHERE aa.alumno_id = ?
                  AND aa.principal = 1
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumnoId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
