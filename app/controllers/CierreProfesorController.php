<?php

class CierreProfesorController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function configuracionRemuneracion()
    {
        $stmt = $this->db->query(
            "SELECT *
             FROM configuracion_remuneraciones
             WHERE activa = 1
             ORDER BY id DESC
             LIMIT 1"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function generarCierreMensual($periodo)
    {
        $config = $this->configuracionRemuneracion();

        if (!$config) {
            die("No existe configuración de remuneraciones activa.");
        }

        $retencion = (float) $config['retencion_honorarios_porcentaje'];

        /* =========================
           1. PROFESORES CON CLASES
        ========================= */

        $sql = "SELECT
                    h.profesor_id,
                    SUM(h.monto_pagado) AS monto_clases,
                    pe.id AS personal_id,
                    pe.tipo_pago,
                    pe.liquido_contrato,
                    pe.movilizacion,
                    pe.colacion
                FROM horas_profesor_detalle h
                LEFT JOIN personal pe ON pe.profesor_id = h.profesor_id
                WHERE h.periodo = ?
                GROUP BY
                    h.profesor_id,
                    pe.id,
                    pe.tipo_pago,
                    pe.liquido_contrato,
                    pe.movilizacion,
                    pe.colacion";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
            if (empty($p['tipo_pago'])) {
                continue;
            }

            $montoClases = (int) $p['monto_clases'];

            $liquidoContrato = 0;
            $montoBoleta = 0;

            $movilizacion = (int) ($p['movilizacion'] ?? 0);
            $colacion = (int) ($p['colacion'] ?? 0);
            $totalNoImponible = $movilizacion + $colacion;

            if ($p['tipo_pago'] === 'contrato_boleta') {
                $liquidoContrato = (int) $p['liquido_contrato'];
                $montoBoleta = max(0, $montoClases - $liquidoContrato);
            }

            if ($p['tipo_pago'] === 'solo_boleta') {
                $montoBoleta = $montoClases;
            }

            if ($p['tipo_pago'] === 'sueldo_fijo') {
                $liquidoContrato = (int) $p['liquido_contrato'];
            }

            $retencionMonto = (int) round($montoBoleta * ($retencion / 100));
            $liquidoBoleta = $montoBoleta - $retencionMonto;

            $totalDeposito = $liquidoContrato + $liquidoBoleta + $totalNoImponible;

            $this->insertarSiNoExiste([
                'profesor_id' => (int) $p['profesor_id'],
                'personal_id' => !empty($p['personal_id']) ? (int) $p['personal_id'] : null,
                'periodo' => $periodo,
                'monto_clases' => $montoClases,
                'liquido_contrato' => $liquidoContrato,
                'movilizacion' => $movilizacion,
                'colacion' => $colacion,
                'total_no_imponible' => $totalNoImponible,
                'monto_boleta' => $montoBoleta,
                'retencion_porcentaje' => $retencion,
                'retencion_monto' => $retencionMonto,
                'liquido_boleta' => $liquidoBoleta,
                'total_deposito' => $totalDeposito,
            ]);
        }

        /* =========================
           2. PERSONAL SIN CLASES
        ========================= */

        $sql = "SELECT
                    id AS personal_id,
                    nombre,
                    tipo_pago,
                    liquido_contrato,
                    monto_fijo,
                    movilizacion,
                    colacion
                FROM personal
                WHERE activo = 1
                AND profesor_id IS NULL
                AND tipo_pago IN ('sueldo_fijo', 'servicio_mensual', 'otro')";

        $stmt = $this->db->query($sql);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
            $liquidoContrato = 0;
            $montoBoleta = 0;
            $liquidoBoleta = 0;
            $retencionMonto = 0;

            $movilizacion = (int) ($p['movilizacion'] ?? 0);
            $colacion = (int) ($p['colacion'] ?? 0);
            $totalNoImponible = $movilizacion + $colacion;

            if ($p['tipo_pago'] === 'sueldo_fijo') {
                $liquidoContrato = (int) $p['liquido_contrato'];

                if ($liquidoContrato <= 0) {
                    $liquidoContrato = (int) $p['monto_fijo'];
                }
            }

            if (
                $p['tipo_pago'] === 'servicio_mensual' ||
                $p['tipo_pago'] === 'otro'
            ) {
                $montoBoleta = (int) $p['monto_fijo'];
                $retencionMonto = (int) round($montoBoleta * ($retencion / 100));
                $liquidoBoleta = $montoBoleta - $retencionMonto;
            }

            $totalDeposito = $liquidoContrato + $liquidoBoleta + $totalNoImponible;

            if ($totalDeposito <= 0) {
                continue;
            }

            $this->insertarSiNoExiste([
                'profesor_id' => null,
                'personal_id' => (int) $p['personal_id'],
                'periodo' => $periodo,
                'monto_clases' => 0,
                'liquido_contrato' => $liquidoContrato,
                'movilizacion' => $movilizacion,
                'colacion' => $colacion,
                'total_no_imponible' => $totalNoImponible,
                'monto_boleta' => $montoBoleta,
                'retencion_porcentaje' => $retencion,
                'retencion_monto' => $retencionMonto,
                'liquido_boleta' => $liquidoBoleta,
                'total_deposito' => $totalDeposito,
            ]);
        }

        return true;
    }

    private function insertarSiNoExiste($data)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM cierres_profesores
             WHERE periodo = :periodo
             AND (
                    (profesor_id IS NOT NULL AND profesor_id = :profesor_id)
                 OR (personal_id IS NOT NULL AND personal_id = :personal_id)
             )"
        );

        $stmt->execute([
            'periodo' => $data['periodo'],
            'profesor_id' => $data['profesor_id'],
            'personal_id' => $data['personal_id']
        ]);

        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $sql = "INSERT INTO cierres_profesores
            (
                codigo,
                profesor_id,
                personal_id,
                periodo,
                monto_clases,
                liquido_contrato,
                movilizacion,
                colacion,
                total_no_imponible,
                monto_boleta,
                retencion_porcentaje,
                retencion_monto,
                liquido_boleta,
                total_deposito
            )
            VALUES
            (
                NULL,
                :profesor_id,
                :personal_id,
                :periodo,
                :monto_clases,
                :liquido_contrato,
                :movilizacion,
                :colacion,
                :total_no_imponible,
                :monto_boleta,
                :retencion_porcentaje,
                :retencion_monto,
                :liquido_boleta,
                :total_deposito
            )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        $id = (int) $this->db->lastInsertId();
        $codigo = 'REM-' . date('Y') . '-' . str_pad($id, 5, '0', STR_PAD_LEFT);

        $stmt = $this->db->prepare(
            "UPDATE cierres_profesores
             SET codigo = ?
             WHERE id = ?"
        );

        $stmt->execute([$codigo, $id]);

        $this->agregarHistorial(
            $id,
            'Cierre generado',
            'Se generó el cierre mensual.'
        );

        return true;
    }

    public function listarPorPeriodo($periodo)
    {
        $sql = "SELECT
                    c.*,
                    COALESCE(pr.nombre, pe.nombre) AS trabajador
                FROM cierres_profesores c
                LEFT JOIN profesores pr ON pr.id = c.profesor_id
                LEFT JOIN personal pe ON pe.id = c.personal_id
                WHERE c.periodo = ?
                ORDER BY trabajador ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        return $stmt;
    }

    public function detalle($id)
    {
        $sql = "SELECT
                    c.*,

                    COALESCE(pr.nombre, pe.nombre) AS profesor,
                    COALESCE(pr.rut, pe.rut) AS profesor_rut,
                    COALESCE(pr.email, pe.email) AS profesor_email,
                    COALESCE(pr.telefono, pe.telefono) AS profesor_telefono,

                    pe.tipo_pago,
                    pe.sueldo_base,
                    pe.gratificacion_porcentaje,
                    pe.salud_porcentaje,
                    pe.seguro_cesantia_porcentaje,
                    pe.liquido_contrato AS personal_liquido_contrato,
                    pe.creado_en AS fecha_ingreso_laboral,

                    a.nombre AS afp_nombre,
                    a.porcentaje AS afp_porcentaje
                FROM cierres_profesores c
                LEFT JOIN profesores pr ON pr.id = c.profesor_id
                LEFT JOIN personal pe 
                    ON pe.id = c.personal_id
                    OR pe.profesor_id = c.profesor_id
                LEFT JOIN afp a ON a.id = pe.afp_id
                WHERE c.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function horas($cierre_id)
    {
        $cierre = $this->detalle($cierre_id);

        if (!$cierre || empty($cierre['profesor_id'])) {
            return false;
        }

        $sql = "SELECT *
                FROM horas_profesor_detalle
                WHERE profesor_id = ?
                AND periodo = ?
                ORDER BY descripcion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $cierre['profesor_id'],
            $cierre['periodo']
        ]);

        return $stmt;
    }

    public function historial($cierre_id)
    {
        $sql = "SELECT *
                FROM cierres_profesores_historial
                WHERE cierre_id = ?
                ORDER BY creado_en DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $cierre_id]);

        return $stmt;
    }

    public function guardarBoleta($data)
    {
        $sql = "UPDATE cierres_profesores SET
                    boleta_numero = :boleta_numero,
                    boleta_fecha = :boleta_fecha,
                    boleta_monto = :boleta_monto
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $ok = $stmt->execute([
            'id' => (int) $data['id'],
            'boleta_numero' => $data['boleta_numero'] ?? null,
            'boleta_fecha' => $data['boleta_fecha'] ?? null,
            'boleta_monto' => (int) ($data['boleta_monto'] ?? 0)
        ]);

        if ($ok) {
            $this->agregarHistorial(
                (int) $data['id'],
                'Boleta registrada',
                'Se registró la boleta N° ' . ($data['boleta_numero'] ?? '')
            );
        }

        return $ok;
    }

    public function registrarPago($data)
    {
        $cierre = $this->detalle((int) $data['id']);

        if (!$cierre) {
            return false;
        }

        if (!empty($cierre['gasto_id'])) {
            return false;
        }

        $pagoFecha = $data['pago_fecha'] ?? date('Y-m-d');
        $pagoBanco = $data['pago_banco'] ?? null;
        $pagoOperacion = $data['pago_numero_operacion'] ?? null;
        $pagoObservacion = $data['pago_observacion'] ?? null;

        $stmt = $this->db->prepare(
            "SELECT id FROM categorias_gastos WHERE nombre = 'Remuneraciones' LIMIT 1"
        );
        $stmt->execute();
        $categoriaId = (int) $stmt->fetchColumn();

        if (!$categoriaId) {
            die("❌ No existe la categoría de gasto Remuneraciones.");
        }

        $this->db->beginTransaction();

        try {
            $concepto = 'Remuneración - ' . $cierre['profesor'] . ' - ' . $cierre['periodo'];

            $observacion = 'Cierre: ' . $cierre['codigo'];

            if (!empty($pagoBanco)) {
                $observacion .= ' | Banco: ' . $pagoBanco;
            }

            if (!empty($pagoOperacion)) {
                $observacion .= ' | Operación: ' . $pagoOperacion;
            }

            if (!empty($pagoObservacion)) {
                $observacion .= ' | ' . $pagoObservacion;
            }

            $stmt = $this->db->prepare(
                "INSERT INTO gastos
                    (categoria_id, concepto, monto, fecha, metodo, observacion)
                 VALUES
                    (:categoria_id, :concepto, :monto, :fecha, 'transferencia', :observacion)"
            );

            $stmt->execute([
                'categoria_id' => $categoriaId,
                'concepto' => $concepto,
                'monto' => (int) $cierre['total_deposito'],
                'fecha' => $pagoFecha,
                'observacion' => $observacion
            ]);

            $gastoId = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                "UPDATE cierres_profesores SET
                    estado_pago = 'pagado',
                    fecha_pago = NOW(),
                    pago_fecha = :pago_fecha,
                    pago_banco = :pago_banco,
                    pago_numero_operacion = :pago_numero_operacion,
                    pago_observacion = :pago_observacion,
                    gasto_id = :gasto_id
                 WHERE id = :id"
            );

            $stmt->execute([
                'id' => (int) $data['id'],
                'pago_fecha' => $pagoFecha,
                'pago_banco' => $pagoBanco,
                'pago_numero_operacion' => $pagoOperacion,
                'pago_observacion' => $pagoObservacion,
                'gasto_id' => $gastoId
            ]);

            $this->agregarHistorial(
                (int) $data['id'],
                'Pago registrado',
                'Se registró el pago y se generó el gasto ID ' . $gastoId . '.'
            );

            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            die("❌ Error registrando pago: " . $e->getMessage());
        }
    }

    private function agregarHistorial($cierre_id, $accion, $detalle = null)
    {
        $sql = "INSERT INTO cierres_profesores_historial
                (cierre_id, accion, detalle)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            (int) $cierre_id,
            $accion,
            $detalle
        ]);
    }

    public function resumenMensual($periodo)
    {
        $sql = "SELECT
                    COUNT(*) AS total_cierres,
                    SUM(CASE WHEN estado_pago = 'pagado' THEN 1 ELSE 0 END) AS pagados,
                    SUM(CASE WHEN estado_pago = 'pendiente' THEN 1 ELSE 0 END) AS pendientes,

                    COALESCE(SUM(total_deposito), 0) AS total_remuneraciones,
                    COALESCE(SUM(CASE WHEN estado_pago = 'pagado' THEN total_deposito ELSE 0 END), 0) AS total_pagado,
                    COALESCE(SUM(CASE WHEN estado_pago = 'pendiente' THEN total_deposito ELSE 0 END), 0) AS total_pendiente,

                    COALESCE(SUM(monto_clases), 0) AS total_clases,
                    COALESCE(SUM(liquido_contrato), 0) AS total_contratos,
                    COALESCE(SUM(total_no_imponible), 0) AS total_no_imponible,
                    COALESCE(SUM(monto_boleta), 0) AS total_boletas,
                    COALESCE(SUM(retencion_monto), 0) AS total_retenciones
                FROM cierres_profesores
                WHERE periodo = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
