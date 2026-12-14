<?php

require_once __DIR__ . '/Tesoreria.php';
require_once __DIR__ . '/ActivityLogger.php';

class CierreMensual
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

    public function calcular(string $periodo): array
    {
        $periodo = $this->periodoValido($periodo);
        [$desde, $hasta] = $this->rangoPeriodo($periodo);

        $ingresos = $this->resumenIngresos($desde, $hasta);
        $gastos = $this->resumenGastos($desde, $hasta);
        $saldos = $this->saldosTesoreria();

        return [
            'periodo' => $periodo,
            'fecha_inicio' => $desde,
            'fecha_fin' => $hasta,
            'ingresos' => (int) $ingresos['total'],
            'gastos' => (int) $gastos['total'],
            'resultado' => (int) $ingresos['total'] - (int) $gastos['total'],
            'saldo_caja_operativa' => $saldos['caja_operativa'],
            'saldo_contingencia' => $saldos['contingencia'],
            'saldo_inversion' => $saldos['inversion'],
            'saldo_tesoreria_total' => $saldos['total'],
            'alumnos_registrados' => (int) $this->db
                ->query("SELECT COUNT(*) FROM alumnos")
                ->fetchColumn(),
            'alumnos_matricula_pendiente' => (int) $this->db
                ->query("SELECT COUNT(*) FROM alumnos WHERE matricula_pagada = 0")
                ->fetchColumn(),
            'clases_programadas' => $this->clasesProgramadasPeriodo($periodo),
            'pagos_registrados' => (int) $ingresos['cantidad'],
            'gastos_registrados' => (int) $gastos['cantidad'],
            'cuentas_vencidas' => $this->cuentasVencidas($hasta),
            'detalle_ingresos' => $this->detalleIngresos($desde, $hasta),
            'detalle_gastos' => $this->detalleGastos($desde, $hasta),
        ];
    }

    public function guardarBorrador(
        string $periodo,
        int $usuarioId,
        ?string $observacion = null
    ): int {
        $resumen = $this->calcular($periodo);
        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $existente = $this->obtenerPorPeriodo($periodo, true);

            if ($existente && $existente['estado'] === 'cerrado') {
                throw new RuntimeException('El período ya está cerrado.');
            }

            if ($existente) {
                $cierreId = (int) $existente['id'];

                $sql = "UPDATE cierres_mensuales SET
                            ingresos = :ingresos,
                            gastos = :gastos,
                            resultado = :resultado,
                            saldo_caja_operativa = :saldo_caja,
                            saldo_contingencia = :saldo_contingencia,
                            saldo_inversion = :saldo_inversion,
                            saldo_tesoreria_total = :saldo_total,
                            alumnos_registrados = :alumnos,
                            alumnos_matricula_pendiente = :matricula_pendiente,
                            clases_programadas = :clases,
                            pagos_registrados = :pagos,
                            gastos_registrados = :cantidad_gastos,
                            cuentas_vencidas = :cuentas_vencidas,
                            observacion = :observacion,
                            usuario_creador_id = :usuario_id,
                            accion_resultado = 'ninguna',
                            monto_transferido = 0,
                            transferencia_codigo = NULL
                        WHERE id = :id AND estado = 'borrador'";

                $params = $this->parametrosResumen(
                    $resumen,
                    $usuarioId,
                    $observacion
                );
                $params['id'] = $cierreId;

                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);

                $stmt = $this->db->prepare(
                    "DELETE FROM cierres_mensuales_detalle WHERE cierre_id = ?"
                );
                $stmt->execute([$cierreId]);
            } else {
                $sql = "INSERT INTO cierres_mensuales
                        (
                            periodo, ingresos, gastos, resultado,
                            saldo_caja_operativa, saldo_contingencia,
                            saldo_inversion, saldo_tesoreria_total,
                            alumnos_registrados, alumnos_matricula_pendiente,
                            clases_programadas, pagos_registrados,
                            gastos_registrados, cuentas_vencidas,
                            observacion, usuario_creador_id
                        )
                        VALUES
                        (
                            :periodo, :ingresos, :gastos, :resultado,
                            :saldo_caja, :saldo_contingencia,
                            :saldo_inversion, :saldo_total,
                            :alumnos, :matricula_pendiente,
                            :clases, :pagos,
                            :cantidad_gastos, :cuentas_vencidas,
                            :observacion, :usuario_id
                        )";

                $stmt = $this->db->prepare($sql);
                $stmt->execute(
                    $this->parametrosResumen(
                        $resumen,
                        $usuarioId,
                        $observacion
                    )
                );

                $cierreId = (int) $this->db->lastInsertId();
            }

            $this->guardarDetalle($cierreId, $resumen);

            $this->actividad->intentar(
                $usuarioId,
                'cierres_mensuales',
                'Borrador generado',
                'Se generó el borrador del período ' . $periodo . '.',
                $cierreId,
                '/cierres_mensuales.php?ver=' . $cierreId
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $cierreId;
        } catch (Throwable $e) {
            if ($inicioTransaccion && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function cerrar(
        int $cierreId,
        string $accion,
        int $monto,
        int $usuarioId,
        ?string $observacion = null
    ): array {
        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $cierre = $this->obtener($cierreId, true);

            if (!$cierre) {
                throw new RuntimeException('El cierre no existe.');
            }

            if ($cierre['estado'] === 'cerrado') {
                throw new RuntimeException('El cierre ya está finalizado.');
            }

            [$accionFinal, $montoFinal, $codigo] = $this->procesarResultado(
                $cierre,
                $accion,
                $monto,
                $usuarioId
            );

            $stmt = $this->db->prepare(
                "UPDATE cierres_mensuales SET
                    accion_resultado = :accion,
                    monto_transferido = :monto,
                    transferencia_codigo = :codigo,
                    estado = 'cerrado',
                    observacion = :observacion,
                    usuario_cierre_id = :usuario_id,
                    cerrado_en = NOW()
                 WHERE id = :id AND estado = 'borrador'"
            );

            $stmt->execute([
                'accion' => $accionFinal,
                'monto' => $montoFinal,
                'codigo' => $codigo,
                'observacion' => $this->textoNullable($observacion),
                'usuario_id' => $usuarioId,
                'id' => $cierreId,
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('No fue posible cerrar el período.');
            }

            $this->actividad->intentar(
                $usuarioId,
                'cierres_mensuales',
                'Mes cerrado',
                'Se cerró el período ' . $cierre['periodo'] . '.',
                $cierreId,
                '/cierres_mensuales.php?ver=' . $cierreId
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return [
                'cierre_id' => $cierreId,
                'accion_resultado' => $accionFinal,
                'monto_transferido' => $montoFinal,
                'transferencia_codigo' => $codigo,
            ];
        } catch (Throwable $e) {
            if ($inicioTransaccion && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function obtener(int $id, bool $bloquear = false): array|false
    {
        $sql = "SELECT
                    c.*,
                    creador.nombre AS creador_nombre,
                    cerrador.nombre AS cerrador_nombre
                FROM cierres_mensuales c
                LEFT JOIN usuarios creador
                    ON creador.id = c.usuario_creador_id
                LEFT JOIN usuarios cerrador
                    ON cerrador.id = c.usuario_cierre_id
                WHERE c.id = ?
                LIMIT 1";

        if ($bloquear) {
            $sql .= " FOR UPDATE";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorPeriodo(
        string $periodo,
        bool $bloquear = false
    ): array|false {
        $periodo = $this->periodoValido($periodo);
        $sql = "SELECT * FROM cierres_mensuales WHERE periodo = ? LIMIT 1";

        if ($bloquear) {
            $sql .= " FOR UPDATE";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function detalle(int $cierreId): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM cierres_mensuales_detalle
             WHERE cierre_id = ?
             ORDER BY fecha ASC, id ASC"
        );
        $stmt->execute([$cierreId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function historial(int $limite = 120): array
    {
        $limite = max(1, min($limite, 500));

        $sql = "SELECT
                    c.*,
                    creador.nombre AS creador_nombre,
                    cerrador.nombre AS cerrador_nombre
                FROM cierres_mensuales c
                LEFT JOIN usuarios creador
                    ON creador.id = c.usuario_creador_id
                LEFT JOIN usuarios cerrador
                    ON cerrador.id = c.usuario_cierre_id
                ORDER BY c.periodo DESC, c.id DESC
                LIMIT {$limite}";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarBorrador(int $id, int $usuarioId): bool
    {
        $cierre = $this->obtener($id);

        if (!$cierre) {
            return false;
        }

        if ($cierre['estado'] !== 'borrador') {
            throw new RuntimeException('Solo se pueden eliminar borradores.');
        }

        $stmt = $this->db->prepare(
            "DELETE FROM cierres_mensuales
             WHERE id = ? AND estado = 'borrador'"
        );
        $ok = $stmt->execute([$id]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'cierres_mensuales',
                'Borrador eliminado',
                'Se eliminó el borrador del período ' . $cierre['periodo'] . '.'
            );
        }

        return $ok;
    }

    private function resumenIngresos(string $desde, string $hasta): array
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total, COUNT(*) AS cantidad
             FROM pagos
             WHERE DATE(fecha) BETWEEN ? AND ?"
        );
        $stmt->execute([$desde, $hasta]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function resumenGastos(string $desde, string $hasta): array
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total, COUNT(*) AS cantidad
             FROM gastos
             WHERE fecha BETWEEN ? AND ?"
        );
        $stmt->execute([$desde, $hasta]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function detalleIngresos(string $desde, string $hasta): array
    {
        $sql = "SELECT
                    p.id AS registro_id,
                    DATE(p.fecha) AS fecha,
                    p.monto,
                    p.metodo,
                    c.periodo,
                    c.concepto,
                    a.id AS alumno_id,
                    a.nombre AS alumno
                FROM pagos p
                INNER JOIN cuentas c ON c.id = p.cuenta_id
                INNER JOIN alumnos a ON a.id = c.alumno_id
                WHERE DATE(p.fecha) BETWEEN ? AND ?
                ORDER BY p.fecha ASC, p.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$desde, $hasta]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function detalleGastos(string $desde, string $hasta): array
    {
        $sql = "SELECT
                    g.id AS registro_id,
                    g.fecha,
                    g.concepto,
                    g.monto,
                    g.metodo,
                    g.observacion,
                    cg.id AS categoria_id,
                    cg.nombre AS categoria
                FROM gastos g
                INNER JOIN categorias_gastos cg ON cg.id = g.categoria_id
                WHERE g.fecha BETWEEN ? AND ?
                ORDER BY g.fecha ASC, g.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$desde, $hasta]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function saldosTesoreria(): array
    {
        $saldos = [
            'caja_operativa' => 0,
            'contingencia' => 0,
            'inversion' => 0,
            'total' => 0,
        ];

        foreach ($this->tesoreria->cuentas(false) as $cuenta) {
            $saldo = (int) $cuenta['saldo_actual'];
            $tipo = $cuenta['tipo'];

            if (array_key_exists($tipo, $saldos)) {
                $saldos[$tipo] += $saldo;
            }

            $saldos['total'] += $saldo;
        }

        return $saldos;
    }

    private function cuentasVencidas(string $fechaCorte): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM cuentas
             WHERE estado IN ('pendiente', 'parcial')
               AND fecha_vencimiento IS NOT NULL
               AND fecha_vencimiento <= ?"
        );
        $stmt->execute([$fechaCorte]);

        return (int) $stmt->fetchColumn();
    }

    private function clasesProgramadasPeriodo(string $periodo): int
    {
        [$desde, $hasta] = $this->rangoPeriodo($periodo);

        $dias = [
            'lunes' => 1,
            'martes' => 2,
            'miercoles' => 3,
            'jueves' => 4,
            'viernes' => 5,
            'sabado' => 6,
        ];

        $grupos = $this->db
            ->query(
                "SELECT dia_semana, COUNT(*) AS cantidad
                 FROM clases
                 GROUP BY dia_semana"
            )
            ->fetchAll(PDO::FETCH_ASSOC);

        $total = 0;

        foreach ($grupos as $grupo) {
            $diaObjetivo = $dias[$grupo['dia_semana']] ?? null;

            if ($diaObjetivo === null) {
                continue;
            }

            $fecha = new DateTimeImmutable($desde);
            $fin = new DateTimeImmutable($hasta);
            $ocurrencias = 0;

            while ($fecha <= $fin) {
                if ((int) $fecha->format('N') === $diaObjetivo) {
                    $ocurrencias++;
                }

                $fecha = $fecha->modify('+1 day');
            }

            $total += $ocurrencias * (int) $grupo['cantidad'];
        }

        return $total;
    }

    private function guardarDetalle(int $cierreId, array $resumen): void
    {
        $sql = "INSERT INTO cierres_mensuales_detalle
                (
                    cierre_id, tipo, modulo_origen,
                    registro_id, fecha, descripcion,
                    monto, datos_adicionales
                )
                VALUES
                (
                    :cierre_id, :tipo, :modulo,
                    :registro_id, :fecha, :descripcion,
                    :monto, :datos
                )";

        $stmt = $this->db->prepare($sql);

        foreach ($resumen['detalle_ingresos'] as $pago) {
            $stmt->execute([
                'cierre_id' => $cierreId,
                'tipo' => 'ingreso',
                'modulo' => 'pagos',
                'registro_id' => (int) $pago['registro_id'],
                'fecha' => $pago['fecha'],
                'descripcion' => mb_substr(
                    ucfirst($pago['concepto']) . ' - ' . $pago['alumno'],
                    0,
                    255
                ),
                'monto' => (int) $pago['monto'],
                'datos' => json_encode([
                    'alumno_id' => (int) $pago['alumno_id'],
                    'alumno' => $pago['alumno'],
                    'concepto' => $pago['concepto'],
                    'periodo_cuenta' => $pago['periodo'],
                    'metodo' => $pago['metodo'],
                ], JSON_UNESCAPED_UNICODE),
            ]);
        }

        foreach ($resumen['detalle_gastos'] as $gasto) {
            $stmt->execute([
                'cierre_id' => $cierreId,
                'tipo' => 'gasto',
                'modulo' => 'gastos',
                'registro_id' => (int) $gasto['registro_id'],
                'fecha' => $gasto['fecha'],
                'descripcion' => mb_substr($gasto['concepto'], 0, 255),
                'monto' => (int) $gasto['monto'],
                'datos' => json_encode([
                    'categoria_id' => (int) $gasto['categoria_id'],
                    'categoria' => $gasto['categoria'],
                    'metodo' => $gasto['metodo'],
                    'observacion' => $gasto['observacion'],
                ], JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    private function procesarResultado(
        array $cierre,
        string $accion,
        int $monto,
        int $usuarioId
    ): array {
        $resultado = (int) $cierre['resultado'];
        $monto = max(0, $monto);

        if ($resultado > 0) {
            if ($accion === 'mantener_caja') {
                return ['mantener_caja', 0, null];
            }

            if (!in_array(
                $accion,
                ['enviar_contingencia', 'enviar_inversion'],
                true
            )) {
                throw new InvalidArgumentException('Acción de excedente inválida.');
            }

            if ($monto <= 0 || $monto > $resultado) {
                throw new InvalidArgumentException(
                    'El monto no puede superar el excedente.'
                );
            }

            $origen = $this->tesoreria->cuentaPorTipo('caja_operativa');
            $destino = $this->tesoreria->cuentaPorTipo(
                $accion === 'enviar_contingencia'
                    ? 'contingencia'
                    : 'inversion'
            );

            if (!$origen || !$destino) {
                throw new RuntimeException('Faltan cuentas de Tesorería.');
            }

            $codigo = $this->tesoreria->transferir(
                (int) $origen['id'],
                (int) $destino['id'],
                $monto,
                date('Y-m-d'),
                'Distribución del cierre ' . $cierre['periodo'],
                'Transferencia generada por el cierre mensual.',
                $usuarioId,
                false
            );

            return [$accion, $monto, $codigo];
        }

        if ($resultado < 0) {
            if ($accion === 'ninguna') {
                return ['ninguna', 0, null];
            }

            if ($accion !== 'cubrir_desde_contingencia') {
                throw new InvalidArgumentException('Acción de déficit inválida.');
            }

            if ($monto <= 0 || $monto > abs($resultado)) {
                throw new InvalidArgumentException(
                    'El monto no puede superar el déficit.'
                );
            }

            $origen = $this->tesoreria->cuentaPorTipo('contingencia');
            $destino = $this->tesoreria->cuentaPorTipo('caja_operativa');

            if (!$origen || !$destino) {
                throw new RuntimeException('Faltan cuentas de Tesorería.');
            }

            $codigo = $this->tesoreria->transferir(
                (int) $origen['id'],
                (int) $destino['id'],
                $monto,
                date('Y-m-d'),
                'Cobertura del déficit ' . $cierre['periodo'],
                'Transferencia generada por el cierre mensual.',
                $usuarioId,
                false
            );

            return ['cubrir_desde_contingencia', $monto, $codigo];
        }

        return ['ninguna', 0, null];
    }

    private function parametrosResumen(
        array $r,
        int $usuarioId,
        ?string $observacion
    ): array {
        return [
            'periodo' => $r['periodo'],
            'ingresos' => $r['ingresos'],
            'gastos' => $r['gastos'],
            'resultado' => $r['resultado'],
            'saldo_caja' => $r['saldo_caja_operativa'],
            'saldo_contingencia' => $r['saldo_contingencia'],
            'saldo_inversion' => $r['saldo_inversion'],
            'saldo_total' => $r['saldo_tesoreria_total'],
            'alumnos' => $r['alumnos_registrados'],
            'matricula_pendiente' => $r['alumnos_matricula_pendiente'],
            'clases' => $r['clases_programadas'],
            'pagos' => $r['pagos_registrados'],
            'cantidad_gastos' => $r['gastos_registrados'],
            'cuentas_vencidas' => $r['cuentas_vencidas'],
            'observacion' => $this->textoNullable($observacion),
            'usuario_id' => $usuarioId,
        ];
    }

    private function periodoValido(string $periodo): string
    {
        $periodo = trim($periodo);

        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            throw new InvalidArgumentException(
                'El período debe tener el formato AAAA-MM.'
            );
        }

        $mes = (int) substr($periodo, 5, 2);

        if ($mes < 1 || $mes > 12) {
            throw new InvalidArgumentException('El mes indicado no es válido.');
        }

        return $periodo;
    }

    private function rangoPeriodo(string $periodo): array
    {
        $inicio = new DateTimeImmutable(
            $this->periodoValido($periodo) . '-01'
        );

        return [
            $inicio->format('Y-m-d'),
            $inicio->modify('last day of this month')->format('Y-m-d'),
        ];
    }

    private function textoNullable(mixed $valor): ?string
    {
        $texto = trim((string) ($valor ?? ''));
        return $texto !== '' ? $texto : null;
    }
}
