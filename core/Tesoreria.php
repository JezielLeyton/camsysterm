<?php

require_once __DIR__ . '/ActivityLogger.php';

class Tesoreria
{
    private PDO $db;
    private ActivityLogger $actividad;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->actividad = new ActivityLogger($db);
    }

    public function cuentas(bool $soloActivas = true): array
    {
        $sql = "SELECT
                    tc.*,
                    (
                        tc.saldo_inicial
                        +
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN tm.naturaleza = 'entrada'
                                        THEN tm.monto
                                    ELSE -tm.monto
                                END
                            ),
                            0
                        )
                    ) AS saldo_actual
                FROM tesoreria_cuentas tc
                LEFT JOIN tesoreria_movimientos tm
                    ON tm.cuenta_id = tc.id
                WHERE 1 = 1";

        if ($soloActivas) {
            $sql .= " AND tc.activo = 1";
        }

        $sql .= " GROUP BY
                    tc.id,
                    tc.nombre,
                    tc.descripcion,
                    tc.tipo,
                    tc.saldo_inicial,
                    tc.activo,
                    tc.orden,
                    tc.creado_en,
                    tc.actualizado_en
                  ORDER BY tc.orden ASC, tc.nombre ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cuenta(int $cuentaId): array|false
    {
        $sql = "SELECT
                    tc.*,
                    (
                        tc.saldo_inicial
                        +
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN tm.naturaleza = 'entrada'
                                        THEN tm.monto
                                    ELSE -tm.monto
                                END
                            ),
                            0
                        )
                    ) AS saldo_actual
                FROM tesoreria_cuentas tc
                LEFT JOIN tesoreria_movimientos tm
                    ON tm.cuenta_id = tc.id
                WHERE tc.id = ?
                GROUP BY
                    tc.id,
                    tc.nombre,
                    tc.descripcion,
                    tc.tipo,
                    tc.saldo_inicial,
                    tc.activo,
                    tc.orden,
                    tc.creado_en,
                    tc.actualizado_en
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cuentaId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cuentaPorTipo(string $tipo, bool $soloActiva = true): array|false
    {
        $sql = "SELECT *
                FROM tesoreria_cuentas
                WHERE tipo = :tipo";

        if ($soloActiva) {
            $sql .= " AND activo = 1";
        }

        $sql .= " ORDER BY orden ASC, id ASC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['tipo' => $tipo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saldoCuenta(int $cuentaId): int
    {
        $cuenta = $this->cuenta($cuentaId);
        return $cuenta ? (int) $cuenta['saldo_actual'] : 0;
    }

    public function saldoTotal(bool $soloActivas = true): int
    {
        $total = 0;

        foreach ($this->cuentas($soloActivas) as $cuenta) {
            $total += (int) $cuenta['saldo_actual'];
        }

        return $total;
    }

    public function registrarEntrada(
        int $cuentaId,
        string $tipo,
        int $monto,
        string $fecha,
        string $concepto,
        ?string $observacion = null,
        ?string $periodo = null,
        ?string $referenciaModulo = null,
        ?int $referenciaId = null,
        ?int $usuarioId = null
    ): int {
        return $this->registrarMovimiento([
            'cuenta_id' => $cuentaId,
            'naturaleza' => 'entrada',
            'tipo' => $tipo,
            'monto' => $monto,
            'fecha' => $fecha,
            'concepto' => $concepto,
            'observacion' => $observacion,
            'periodo' => $periodo,
            'referencia_modulo' => $referenciaModulo,
            'referencia_id' => $referenciaId,
            'usuario_id' => $usuarioId,
        ]);
    }

    public function registrarSalida(
        int $cuentaId,
        string $tipo,
        int $monto,
        string $fecha,
        string $concepto,
        ?string $observacion = null,
        ?string $periodo = null,
        ?string $referenciaModulo = null,
        ?int $referenciaId = null,
        ?int $usuarioId = null,
        bool $permitirSaldoNegativo = true
    ): int {
        if (!$permitirSaldoNegativo) {
            $saldo = $this->saldoCuenta($cuentaId);

            if ($monto > $saldo) {
                throw new RuntimeException(
                    'La cuenta de tesorería no tiene saldo suficiente.'
                );
            }
        }

        return $this->registrarMovimiento([
            'cuenta_id' => $cuentaId,
            'naturaleza' => 'salida',
            'tipo' => $tipo,
            'monto' => $monto,
            'fecha' => $fecha,
            'concepto' => $concepto,
            'observacion' => $observacion,
            'periodo' => $periodo,
            'referencia_modulo' => $referenciaModulo,
            'referencia_id' => $referenciaId,
            'usuario_id' => $usuarioId,
        ]);
    }

    public function registrarMovimiento(array $data): int
    {
        $cuentaId = (int) ($data['cuenta_id'] ?? 0);
        $naturaleza = $this->naturalezaValida($data['naturaleza'] ?? '');
        $tipo = $this->tipoMovimientoValido($data['tipo'] ?? '');
        $monto = (int) ($data['monto'] ?? 0);
        $fecha = trim($data['fecha'] ?? '');
        $concepto = trim($data['concepto'] ?? '');

        if ($cuentaId <= 0) {
            throw new InvalidArgumentException('La cuenta de tesorería es obligatoria.');
        }

        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser mayor que cero.');
        }

        if ($fecha === '') {
            throw new InvalidArgumentException('La fecha del movimiento es obligatoria.');
        }

        if ($concepto === '') {
            throw new InvalidArgumentException('El concepto del movimiento es obligatorio.');
        }

        $cuenta = $this->cuenta($cuentaId);

        if (!$cuenta) {
            throw new RuntimeException('La cuenta de tesorería no existe.');
        }

        if ((int) $cuenta['activo'] !== 1) {
            throw new RuntimeException('La cuenta de tesorería está inactiva.');
        }

        $referenciaModulo = $this->textoNullable($data['referencia_modulo'] ?? null);
        $referenciaId = !empty($data['referencia_id']) ? (int) $data['referencia_id'] : null;

        if ($referenciaModulo !== null && $referenciaId !== null) {
            $existente = $this->buscarPorReferencia(
                $referenciaModulo,
                $referenciaId,
                $naturaleza
            );

            if ($existente) {
                return (int) $existente['id'];
            }
        }

        $sql = "INSERT INTO tesoreria_movimientos
                (
                    cuenta_id,
                    naturaleza,
                    tipo,
                    monto,
                    fecha,
                    concepto,
                    observacion,
                    periodo,
                    referencia_modulo,
                    referencia_id,
                    transferencia_codigo,
                    usuario_id
                )
                VALUES
                (
                    :cuenta_id,
                    :naturaleza,
                    :tipo,
                    :monto,
                    :fecha,
                    :concepto,
                    :observacion,
                    :periodo,
                    :referencia_modulo,
                    :referencia_id,
                    :transferencia_codigo,
                    :usuario_id
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'cuenta_id' => $cuentaId,
            'naturaleza' => $naturaleza,
            'tipo' => $tipo,
            'monto' => $monto,
            'fecha' => $fecha,
            'concepto' => mb_substr($concepto, 0, 150),
            'observacion' => $this->textoNullable($data['observacion'] ?? null),
            'periodo' => $this->periodoValido($data['periodo'] ?? null),
            'referencia_modulo' => $referenciaModulo,
            'referencia_id' => $referenciaId,
            'transferencia_codigo' => $this->textoNullable($data['transferencia_codigo'] ?? null),
            'usuario_id' => !empty($data['usuario_id']) ? (int) $data['usuario_id'] : null,
        ]);

        $movimientoId = (int) $this->db->lastInsertId();

        $this->agregarHistorial(
            $movimientoId,
            $cuentaId,
            !empty($data['usuario_id']) ? (int) $data['usuario_id'] : null,
            'Movimiento registrado',
            ucfirst($naturaleza)
                . ' de $'
                . number_format($monto, 0, ',', '.')
                . ' en '
                . $cuenta['nombre']
                . '.'
        );

        $this->actividad->intentar(
            !empty($data['usuario_id']) ? (int) $data['usuario_id'] : null,
            'tesoreria',
            'Movimiento registrado',
            ucfirst($naturaleza)
                . ' de $'
                . number_format($monto, 0, ',', '.')
                . ' en '
                . $cuenta['nombre']
                . ': '
                . $concepto
                . '.',
            $movimientoId,
            '/tesoreria.php?cuenta=' . $cuentaId
        );

        return $movimientoId;
    }

    public function registrarPago(
        int $pagoId,
        int $monto,
        string $fecha,
        string $alumno,
        string $conceptoCuenta,
        string $periodo,
        ?int $usuarioId = null
    ): int {
        $caja = $this->cuentaPorTipo('caja_operativa');

        if (!$caja) {
            throw new RuntimeException('No existe una Caja operativa activa.');
        }

        return $this->registrarEntrada(
            (int) $caja['id'],
            'aporte',
            $monto,
            substr($fecha, 0, 10),
            'Pago de ' . $conceptoCuenta . ' - ' . $alumno,
            'Pago registrado automáticamente desde el módulo de cuentas.',
            $periodo,
            'pagos',
            $pagoId,
            $usuarioId
        );
    }

    public function sincronizarGasto(
        int $gastoId,
        int $monto,
        string $fecha,
        string $concepto,
        ?string $observacion = null,
        ?int $usuarioId = null
    ): int {
        $caja = $this->cuentaPorTipo('caja_operativa');

        if (!$caja) {
            throw new RuntimeException('No existe una Caja operativa activa.');
        }

        $existente = $this->buscarPorReferencia('gastos', $gastoId, 'salida');

        if ($existente) {
            $sql = "UPDATE tesoreria_movimientos SET
                        cuenta_id = :cuenta_id,
                        tipo = 'retiro',
                        monto = :monto,
                        fecha = :fecha,
                        concepto = :concepto,
                        observacion = :observacion,
                        periodo = :periodo,
                        usuario_id = :usuario_id
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id' => (int) $existente['id'],
                'cuenta_id' => (int) $caja['id'],
                'monto' => $monto,
                'fecha' => $fecha,
                'concepto' => mb_substr($concepto, 0, 150),
                'observacion' => $this->textoNullable($observacion),
                'periodo' => substr($fecha, 0, 7),
                'usuario_id' => $usuarioId,
            ]);

            $this->agregarHistorial(
                (int) $existente['id'],
                (int) $caja['id'],
                $usuarioId,
                'Movimiento actualizado',
                'Se sincronizó el movimiento con el gasto ID ' . $gastoId . '.'
            );

            return (int) $existente['id'];
        }

        return $this->registrarSalida(
            (int) $caja['id'],
            'retiro',
            $monto,
            $fecha,
            $concepto,
            $observacion,
            substr($fecha, 0, 7),
            'gastos',
            $gastoId,
            $usuarioId,
            true
        );
    }

    public function eliminarGasto(int $gastoId, ?int $usuarioId = null): bool
    {
        $movimiento = $this->buscarPorReferencia('gastos', $gastoId, 'salida');

        if (!$movimiento) {
            return true;
        }

        $movimientoId = (int) $movimiento['id'];
        $cuentaId = (int) $movimiento['cuenta_id'];

        $stmt = $this->db->prepare(
            "DELETE FROM tesoreria_movimientos WHERE id = ?"
        );

        $ok = $stmt->execute([$movimientoId]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'tesoreria',
                'Movimiento eliminado',
                'Se eliminó el movimiento asociado al gasto ID ' . $gastoId . '.',
                $movimientoId,
                '/tesoreria.php?cuenta=' . $cuentaId
            );
        }

        return $ok;
    }

    public function transferir(
        int $cuentaOrigenId,
        int $cuentaDestinoId,
        int $monto,
        string $fecha,
        string $concepto,
        ?string $observacion = null,
        ?int $usuarioId = null,
        bool $permitirSaldoNegativo = false
    ): string {
        if ($cuentaOrigenId === $cuentaDestinoId) {
            throw new InvalidArgumentException(
                'La cuenta de origen y destino deben ser distintas.'
            );
        }

        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser mayor que cero.');
        }

        $origen = $this->cuenta($cuentaOrigenId);
        $destino = $this->cuenta($cuentaDestinoId);

        if (!$origen || !$destino) {
            throw new RuntimeException(
                'Una de las cuentas de tesorería no existe.'
            );
        }

        if (!$permitirSaldoNegativo && $monto > (int) $origen['saldo_actual']) {
            throw new RuntimeException(
                'La cuenta de origen no tiene saldo suficiente.'
            );
        }

        $codigo = 'TRF-'
            . date('YmdHis')
            . '-'
            . strtoupper(bin2hex(random_bytes(3)));

        $inicioTransaccion = !$this->db->inTransaction();

        try {
            if ($inicioTransaccion) {
                $this->db->beginTransaction();
            }

            $salidaId = $this->registrarMovimiento([
                'cuenta_id' => $cuentaOrigenId,
                'naturaleza' => 'salida',
                'tipo' => 'transferencia',
                'monto' => $monto,
                'fecha' => $fecha,
                'concepto' => $concepto,
                'observacion' => $observacion,
                'periodo' => substr($fecha, 0, 7),
                'transferencia_codigo' => $codigo,
                'usuario_id' => $usuarioId,
            ]);

            $this->registrarMovimiento([
                'cuenta_id' => $cuentaDestinoId,
                'naturaleza' => 'entrada',
                'tipo' => 'transferencia',
                'monto' => $monto,
                'fecha' => $fecha,
                'concepto' => $concepto,
                'observacion' => $observacion,
                'periodo' => substr($fecha, 0, 7),
                'transferencia_codigo' => $codigo,
                'usuario_id' => $usuarioId,
            ]);

            $this->actividad->intentar(
                $usuarioId,
                'tesoreria',
                'Transferencia realizada',
                'Se transfirieron $'
                    . number_format($monto, 0, ',', '.')
                    . ' desde '
                    . $origen['nombre']
                    . ' hacia '
                    . $destino['nombre']
                    . '.',
                $salidaId,
                '/tesoreria.php?transferencia=' . urlencode($codigo)
            );

            if ($inicioTransaccion) {
                $this->db->commit();
            }

            return $codigo;
        } catch (Throwable $e) {
            if ($inicioTransaccion && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function movimientosCuenta(
        int $cuentaId,
        ?string $periodo = null,
        int $limite = 200
    ): array {
        $limite = max(1, min($limite, 500));

        $sql = "SELECT
                    tm.*,
                    u.nombre AS usuario_nombre
                FROM tesoreria_movimientos tm
                LEFT JOIN usuarios u
                    ON u.id = tm.usuario_id
                WHERE tm.cuenta_id = :cuenta_id";

        $params = ['cuenta_id' => $cuentaId];

        if ($periodo !== null && $periodo !== '') {
            $sql .= " AND tm.periodo = :periodo";
            $params['periodo'] = $periodo;
        }

        $sql .= " ORDER BY tm.fecha DESC, tm.id DESC LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ultimosMovimientos(int $limite = 20): array
    {
        $limite = max(1, min($limite, 100));

        $sql = "SELECT
                    tm.*,
                    tc.nombre AS cuenta_nombre,
                    tc.tipo AS cuenta_tipo,
                    u.nombre AS usuario_nombre
                FROM tesoreria_movimientos tm
                INNER JOIN tesoreria_cuentas tc
                    ON tc.id = tm.cuenta_id
                LEFT JOIN usuarios u
                    ON u.id = tm.usuario_id
                ORDER BY tm.fecha DESC, tm.id DESC
                LIMIT {$limite}";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorReferencia(
        string $modulo,
        int $referenciaId,
        ?string $naturaleza = null
    ): array|false {
        $sql = "SELECT *
                FROM tesoreria_movimientos
                WHERE referencia_modulo = :modulo
                  AND referencia_id = :referencia_id";

        $params = [
            'modulo' => $modulo,
            'referencia_id' => $referenciaId,
        ];

        if ($naturaleza !== null) {
            $sql .= " AND naturaleza = :naturaleza";
            $params['naturaleza'] = $naturaleza;
        }

        $sql .= " ORDER BY id ASC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function agregarHistorial(
        ?int $movimientoId,
        ?int $cuentaId,
        ?int $usuarioId,
        string $accion,
        ?string $detalle = null
    ): void {
        $stmt = $this->db->prepare(
            "INSERT INTO tesoreria_historial
                (
                    movimiento_id,
                    cuenta_id,
                    usuario_id,
                    accion,
                    detalle
                )
             VALUES
                (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $movimientoId,
            $cuentaId,
            $usuarioId,
            $accion,
            $detalle,
        ]);
    }

    private function naturalezaValida(string $naturaleza): string
    {
        if (!in_array($naturaleza, ['entrada', 'salida'], true)) {
            throw new InvalidArgumentException(
                'Naturaleza de movimiento inválida.'
            );
        }

        return $naturaleza;
    }

    private function tipoMovimientoValido(string $tipo): string
    {
        $permitidos = [
            'aporte',
            'retiro',
            'transferencia',
            'excedente_mensual',
            'cobertura_deficit',
            'ajuste',
        ];

        if (!in_array($tipo, $permitidos, true)) {
            throw new InvalidArgumentException(
                'Tipo de movimiento inválido.'
            );
        }

        return $tipo;
    }

    private function periodoValido(mixed $periodo): ?string
    {
        $periodo = trim((string) ($periodo ?? ''));

        if ($periodo === '') {
            return null;
        }

        return preg_match('/^\d{4}-\d{2}$/', $periodo)
            ? $periodo
            : null;
    }

    private function textoNullable(mixed $valor): ?string
    {
        $texto = trim((string) ($valor ?? ''));

        return $texto !== '' ? $texto : null;
    }
}
