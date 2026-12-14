<?php

class CuentaController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index(
        $alumno_id = null,
        $estado = null,
        $pagina = 1,
        $porPagina = 20
    ) {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT
                    c.*,
                    a.nombre AS alumno,
                    o.nombre AS promocion_nombre
                FROM cuentas c
                INNER JOIN alumnos a
                    ON a.id = c.alumno_id
                LEFT JOIN alumno_ofertas ao
                    ON ao.id = c.oferta_alumno_id
                LEFT JOIN ofertas o
                    ON o.id = ao.oferta_id
                WHERE 1 = 1";

        $params = [];

        if (!empty($alumno_id)) {
            $sql .= " AND c.alumno_id = ?";
            $params[] = $alumno_id;
        }

        if (!empty($estado)) {
            $sql .= " AND c.estado = ?";
            $params[] = $estado;
        }

        $sql .= " ORDER BY
                    c.periodo DESC,
                    a.nombre ASC,
                    c.concepto ASC
                  LIMIT $porPagina OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /* =========================================
       GENERAR UNA MENSUALIDAD
    ========================================= */

    public function generarCuenta($alumno_id)
    {
        $alumno = $this->buscarAlumno($alumno_id);

        if (!$alumno || empty($alumno['fecha_inicio'])) {
            return false;
        }

        $periodo = date('Y-m');
        $fecha_vencimiento = date('Y-m-t');

        if (
            $this->alumnoSuspendidoEnPeriodo(
                $alumno_id,
                $periodo
            )
        ) {
            return false;
        }

        if (
            $this->existeCuenta(
                $alumno_id,
                $periodo,
                'mensualidad'
            )
        ) {
            return false;
        }

        $datosCuenta = $this->calcularCuentaMensual(
            $alumno,
            $periodo
        );

        if ($datosCuenta['monto_original'] <= 0) {
            return false;
        }

        return $this->crearCuenta(
            $alumno_id,
            $periodo,
            'mensualidad',
            $datosCuenta,
            $fecha_vencimiento
        );
    }

    /* =========================================
       GENERACIÓN MASIVA
    ========================================= */

    public function generarCuentasMasivo()
    {
        $alumnos = $this->db->query(
            "SELECT *
             FROM alumnos"
        );

        while (
            $alumno = $alumnos->fetch(
                PDO::FETCH_ASSOC
            )
        ) {
            if (empty($alumno['fecha_inicio'])) {
                continue;
            }

            $inicio = new DateTime(
                $alumno['fecha_inicio']
            );

            $hoy = new DateTime();

            while ($inicio <= $hoy) {
                $periodo = $inicio->format('Y-m');
                $fecha_vencimiento =
                    $inicio->format('Y-m-t');

                if (
                    $this->alumnoSuspendidoEnPeriodo(
                        $alumno['id'],
                        $periodo
                    )
                ) {
                    $inicio->modify('+1 month');
                    continue;
                }

                if (
                    !$this->existeCuenta(
                        $alumno['id'],
                        $periodo,
                        'mensualidad'
                    )
                ) {
                    $datosCuenta =
                        $this->calcularCuentaMensual(
                            $alumno,
                            $periodo
                        );

                    if (
                        $datosCuenta['monto_original']
                        > 0
                    ) {
                        $this->crearCuenta(
                            $alumno['id'],
                            $periodo,
                            'mensualidad',
                            $datosCuenta,
                            $fecha_vencimiento
                        );
                    }
                }

                $inicio->modify('+1 month');
            }
        }

        return true;
    }

    /* =========================================
       CÁLCULO FINAL DE LA CUENTA
    ========================================= */

    private function calcularCuentaMensual(
        array $alumno,
        string $periodo
    ): array {
        $alumnoId = (int) $alumno['id'];

        /*
         * Precio normal calculado desde las clases
         * y la tabla de precios.
         */
        $montoOriginal =
            $this->calcularMensualidad(
                $alumnoId
            );

        if ($montoOriginal <= 0) {
            return [
                'monto_original' => 0,
                'monto_total' => 0,
                'oferta_alumno_id' => null,
                'descuento_porcentaje' => 0,
                'descuento_monto' => 0,
            ];
        }

        /*
         * Finaliza automáticamente las ofertas cuyo
         * último período ya quedó atrás.
         */
        $this->finalizarOfertasVencidas(
            $alumnoId,
            $periodo
        );

        $oferta = $this->buscarOfertaVigente(
            $alumnoId,
            $periodo
        );

        $ofertaAlumnoId = null;
        $porcentajePromocion = 0.0;
        $descuentoPromocion = 0;

        if ($oferta) {
            $ofertaAlumnoId =
                (int) $oferta['id'];

            $porcentajePromocion =
                (float) $oferta['porcentaje_descuento'];

            /*
             * precio_normal fue congelado al asignar
             * la promoción al alumno.
             *
             * Si el alumno posee más de un componente
             * mensual, solo se descuenta como máximo
             * el valor asociado a la promoción.
             */
            $basePromocional =
                (int) $oferta['precio_normal'];

            if ($basePromocional <= 0) {
                $basePromocional =
                    $montoOriginal;
            }

            $basePromocional = min(
                $basePromocional,
                $montoOriginal
            );

            $descuentoPromocion = (int) round(
                $basePromocional
                    * ($porcentajePromocion / 100)
            );
        }

        /*
         * Descuento fijo anterior del alumno.
         * Se mantiene para no romper la lógica existente.
         */
        $descuentoFijo = max(
            0,
            (int) ($alumno['descuento'] ?? 0)
        );

        $montoTotal =
            $montoOriginal
            - $descuentoPromocion
            - $descuentoFijo;

        if ($montoTotal < 0) {
            $montoTotal = 0;
        }

        return [
            'monto_original' =>
            $montoOriginal,

            'monto_total' =>
            $montoTotal,

            'oferta_alumno_id' =>
            $ofertaAlumnoId,

            'descuento_porcentaje' =>
            $porcentajePromocion,

            /*
             * Este campo guarda solamente el descuento
             * generado por la promoción porcentual.
             */
            'descuento_monto' =>
            $descuentoPromocion,
        ];
    }

    /* =========================================
       CREAR CUENTA
    ========================================= */

    private function crearCuenta(
        $alumno_id,
        $periodo,
        $concepto,
        array $datosCuenta,
        $fecha_vencimiento
    ) {
        $sql = "INSERT INTO cuentas
                (
                    alumno_id,
                    periodo,
                    concepto,
                    monto_original,
                    oferta_alumno_id,
                    descuento_porcentaje,
                    descuento_monto,
                    monto_total,
                    fecha_vencimiento
                )
                VALUES
                (
                    :alumno_id,
                    :periodo,
                    :concepto,
                    :monto_original,
                    :oferta_alumno_id,
                    :descuento_porcentaje,
                    :descuento_monto,
                    :monto_total,
                    :fecha_vencimiento
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'alumno_id' =>
            (int) $alumno_id,

            'periodo' =>
            $periodo,

            'concepto' =>
            $concepto,

            'monto_original' =>
            (int) $datosCuenta['monto_original'],

            'oferta_alumno_id' =>
            $datosCuenta['oferta_alumno_id'],

            'descuento_porcentaje' =>
            (float) $datosCuenta['descuento_porcentaje'],

            'descuento_monto' =>
            (int) $datosCuenta['descuento_monto'],

            'monto_total' =>
            (int) $datosCuenta['monto_total'],

            'fecha_vencimiento' =>
            $fecha_vencimiento,
        ]);
    }

    /* =========================================
       PROMOCIÓN VIGENTE DEL ALUMNO
    ========================================= */

    private function buscarOfertaVigente(
        int $alumnoId,
        string $periodo
    ): array|false {
        $sql = "SELECT
                    ao.*,
                    o.nombre AS promocion_nombre,
                    o.estado AS promocion_estado
                FROM alumno_ofertas ao
                LEFT JOIN ofertas o
                    ON o.id = ao.oferta_id
                WHERE ao.alumno_id = :alumno_id
                  AND ao.activo = 1
                  AND :periodo BETWEEN
                        ao.periodo_inicio
                        AND ao.periodo_fin
                  AND (
                        o.id IS NULL
                        OR o.estado <> 'cancelada'
                  )
                ORDER BY
                    ao.creado_en DESC,
                    ao.id DESC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'alumno_id' => $alumnoId,
            'periodo' => $periodo,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function finalizarOfertasVencidas(
        int $alumnoId,
        string $periodo
    ): void {
        $stmt = $this->db->prepare(
            "UPDATE alumno_ofertas
             SET activo = 0
             WHERE alumno_id = ?
               AND activo = 1
               AND periodo_fin < ?"
        );

        $stmt->execute([
            $alumnoId,
            $periodo
        ]);
    }

    /* =========================================
       CONSULTAS GENERALES
    ========================================= */

    private function existeCuenta(
        $alumno_id,
        $periodo,
        $concepto
    ) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM cuentas
             WHERE alumno_id = ?
               AND periodo = ?
               AND concepto = ?"
        );

        $stmt->execute([
            $alumno_id,
            $periodo,
            $concepto
        ]);

        return $stmt->fetchColumn() > 0;
    }

    private function buscarAlumno($alumno_id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM alumnos
             WHERE id = ?"
        );

        $stmt->execute([$alumno_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function calcularMensualidad($alumno_id)
    {
        $sql = "SELECT
                    c.tipo,
                    COUNT(*) AS total
                FROM clase_alumnos ca
                INNER JOIN clases c
                    ON c.id = ca.clase_id
                WHERE ca.alumno_id = ?
                GROUP BY c.tipo";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);

        $total = 0;

        while (
            $row = $stmt->fetch(
                PDO::FETCH_ASSOC
            )
        ) {
            $tipo = $row['tipo'];
            $frecuencia =
                (int) $row['total'];

            if ($frecuencia >= 2) {
                $frecuencia = 2;
            }

            $p = $this->db->prepare(
                "SELECT precio
                 FROM precios
                 WHERE tipo = ?
                   AND frecuencia = ?
                 LIMIT 1"
            );

            $p->execute([
                $tipo,
                $frecuencia
            ]);

            $precio = $p->fetchColumn();

            if ($precio !== false) {
                $total += (int) $precio;
            }
        }

        return $total;
    }

    private function obtenerPrecioMatricula()
    {
        $stmt = $this->db->prepare(
            "SELECT precio
             FROM precios
             WHERE tipo = 'matricula'
             LIMIT 1"
        );

        $stmt->execute();

        return $stmt->fetchColumn()
            ?: 35000;
    }

    public function listarAlumnos()
    {
        return $this->db->query(
            "SELECT *
             FROM alumnos
             ORDER BY nombre"
        );
    }

    public function find($id)
    {
        $sql = "SELECT
                    c.*,
                    a.nombre AS alumno,
                    o.nombre AS promocion_nombre,
                    ao.periodo_inicio AS promocion_inicio,
                    ao.periodo_fin AS promocion_fin
                FROM cuentas c
                INNER JOIN alumnos a
                    ON a.id = c.alumno_id
                LEFT JOIN alumno_ofertas ao
                    ON ao.id = c.oferta_alumno_id
                LEFT JOIN ofertas o
                    ON o.id = ao.oferta_id
                WHERE c.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* =========================================
       AJUSTAR CUENTA MANUALMENTE
    ========================================= */

    public function ajustarCuenta($data)
    {
        $cuenta = $this->find($data['id']);

        if (!$cuenta) {
            return false;
        }

        if ($cuenta['estado'] === 'pagado') {
            return false;
        }

        $nuevo_monto =
            (int) $data['monto_total'];

        if (
            $nuevo_monto
            < (int) $cuenta['monto_pagado']
        ) {
            die("❌ El nuevo monto no puede ser menor a lo ya pagado.");
        }

        $sql = "UPDATE cuentas SET
                    monto_original =
                        COALESCE(
                            monto_original,
                            monto_total
                        ),
                    monto_total =
                        :monto_total,
                    ajustada = 1,
                    motivo_ajuste =
                        :motivo_ajuste,
                    estado = CASE
                        WHEN monto_pagado
                            >= :monto_total_estado
                            THEN 'pagado'
                        WHEN monto_pagado > 0
                            THEN 'parcial'
                        ELSE 'pendiente'
                    END
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => (int) $data['id'],
            'monto_total' =>
            $nuevo_monto,
            'monto_total_estado' =>
            $nuevo_monto,
            'motivo_ajuste' =>
            $data['motivo_ajuste'],
        ]);
    }

    public function totalCuentas(
        $alumno_id = null,
        $estado = null
    ) {
        $sql = "SELECT COUNT(*) AS total
                FROM cuentas c
                INNER JOIN alumnos a
                    ON a.id = c.alumno_id
                WHERE 1 = 1";

        $params = [];

        if (!empty($alumno_id)) {
            $sql .= " AND c.alumno_id = ?";
            $params[] = $alumno_id;
        }

        if (!empty($estado)) {
            $sql .= " AND c.estado = ?";
            $params[] = $estado;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt
            ->fetch(PDO::FETCH_ASSOC)['total'];
    }

    private function alumnoSuspendidoEnPeriodo(
        $alumno_id,
        $periodo
    ) {
        $inicioMes = $periodo . '-01';

        $finMes = date(
            'Y-m-t',
            strtotime($inicioMes)
        );

        $sql = "SELECT COUNT(*)
                FROM suspensiones_alumnos
                WHERE alumno_id = ?
                  AND fecha_inicio <= ?
                  AND fecha_fin >= ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $alumno_id,
            $finMes,
            $inicioMes
        ]);

        return $stmt->fetchColumn() > 0;
    }
}
