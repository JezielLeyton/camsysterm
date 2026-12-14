<?php

require_once __DIR__ . '/../../core/CierreMensual.php';

class CierreMensualController
{
    private CierreMensual $cierreMensual;

    public function __construct(PDO $db)
    {
        $this->cierreMensual = new CierreMensual($db);
    }

    public function calcular(string $periodo): array
    {
        return $this->cierreMensual->calcular($periodo);
    }

    public function guardarBorrador(
        string $periodo,
        int $usuarioId,
        ?string $observacion = null
    ): int {
        return $this->cierreMensual->guardarBorrador(
            $periodo,
            $usuarioId,
            $observacion
        );
    }

    public function cerrar(
        int $cierreId,
        string $accion,
        int $montoTransferir,
        int $usuarioId,
        ?string $observacion = null
    ): array {
        return $this->cierreMensual->cerrar(
            $cierreId,
            $accion,
            $montoTransferir,
            $usuarioId,
            $observacion
        );
    }

    public function obtener(int $id): array|false
    {
        return $this->cierreMensual->obtener($id);
    }

    public function detalle(int $cierreId): array
    {
        return $this->cierreMensual->detalle($cierreId);
    }

    public function historial(int $limite = 120): array
    {
        return $this->cierreMensual->historial($limite);
    }

    public function eliminarBorrador(
        int $cierreId,
        int $usuarioId
    ): bool {
        return $this->cierreMensual->eliminarBorrador(
            $cierreId,
            $usuarioId
        );
    }
}
