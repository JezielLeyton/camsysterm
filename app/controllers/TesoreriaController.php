<?php

require_once __DIR__ . '/../../core/Tesoreria.php';

class TesoreriaController
{
    private Tesoreria $tesoreria;

    public function __construct(PDO $db)
    {
        $this->tesoreria = new Tesoreria($db);
    }

    public function resumen(): array
    {
        $cuentas = $this->tesoreria->cuentas(true);

        return [
            'cuentas' => $cuentas,
            'saldo_total' => array_sum(
                array_map(
                    fn(array $cuenta): int =>
                        (int) $cuenta['saldo_actual'],
                    $cuentas
                )
            ),
            'ultimos_movimientos' =>
                $this->tesoreria->ultimosMovimientos(12),
        ];
    }

    public function cuenta(int $id): array|false
    {
        return $this->tesoreria->cuenta($id);
    }

    public function movimientos(
        int $cuentaId,
        ?string $periodo
    ): array {
        return $this->tesoreria->movimientosCuenta(
            $cuentaId,
            $periodo,
            300
        );
    }

    public function cuentasActivas(): array
    {
        return $this->tesoreria->cuentas(true);
    }

    public function entrada(array $data, int $usuarioId): int
    {
        $fecha = trim($data['fecha'] ?? '');

        return $this->tesoreria->registrarEntrada(
            (int) ($data['cuenta_id'] ?? 0),
            $this->tipoEntrada($data['tipo'] ?? ''),
            (int) ($data['monto'] ?? 0),
            $fecha,
            trim($data['concepto'] ?? ''),
            $data['observacion'] ?? null,
            $this->periodo($fecha),
            'tesoreria_manual',
            null,
            $usuarioId
        );
    }

    public function salida(array $data, int $usuarioId): int
    {
        $fecha = trim($data['fecha'] ?? '');

        return $this->tesoreria->registrarSalida(
            (int) ($data['cuenta_id'] ?? 0),
            $this->tipoSalida($data['tipo'] ?? ''),
            (int) ($data['monto'] ?? 0),
            $fecha,
            trim($data['concepto'] ?? ''),
            $data['observacion'] ?? null,
            $this->periodo($fecha),
            'tesoreria_manual',
            null,
            $usuarioId,
            false
        );
    }

    public function transferir(
        array $data,
        int $usuarioId
    ): string {
        return $this->tesoreria->transferir(
            (int) ($data['cuenta_origen_id'] ?? 0),
            (int) ($data['cuenta_destino_id'] ?? 0),
            (int) ($data['monto'] ?? 0),
            trim($data['fecha'] ?? ''),
            trim(
                $data['concepto']
                ?? 'Transferencia entre fondos'
            ),
            $data['observacion'] ?? null,
            $usuarioId,
            false
        );
    }

    private function periodo(string $fecha): ?string
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)
            ? substr($fecha, 0, 7)
            : null;
    }

    private function tipoEntrada(string $tipo): string
    {
        return in_array(
            $tipo,
            ['aporte', 'excedente_mensual', 'ajuste'],
            true
        ) ? $tipo : 'aporte';
    }

    private function tipoSalida(string $tipo): string
    {
        return in_array(
            $tipo,
            ['retiro', 'cobertura_deficit', 'ajuste'],
            true
        ) ? $tipo : 'retiro';
    }
}
