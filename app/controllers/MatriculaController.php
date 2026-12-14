<?php

class MatriculaController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function alumnosPendientes()
    {
        return $this->db->query(
            "SELECT *
             FROM alumnos
             WHERE matricula_pagada = 0
             ORDER BY nombre"
        );
    }

    public function generarMatricula($alumno_id)
    {
        $periodo = date('Y-m');
        $fecha_vencimiento = date('Y-m-t');

        $check = $this->db->prepare(
            "SELECT COUNT(*)
             FROM cuentas
             WHERE alumno_id = ?
             AND concepto = 'matricula'
             AND estado != 'pagado'"
        );

        $check->execute([$alumno_id]);

        if ($check->fetchColumn() > 0) {
            return false;
        }

        $monto = $this->obtenerPrecioMatricula();

        $stmt = $this->db->prepare(
            "INSERT INTO cuentas
            (
                alumno_id,
                periodo,
                concepto,
                monto_original,
                monto_total,
                fecha_vencimiento
            )
            VALUES
            (
                ?,
                ?,
                'matricula',
                ?,
                ?,
                ?
            )"
        );

        return $stmt->execute([
            $alumno_id,
            $periodo,
            $monto,
            $monto,
            $fecha_vencimiento
        ]);
    }

    public function generarMatriculasMasivo()
    {
        $stmt = $this->db->query(
            "SELECT id, nombre
             FROM alumnos
             WHERE matricula_pagada = 0
             ORDER BY nombre"
        );

        $generadas = 0;
        $omitidas = 0;
        $errores = [];

        while ($alumno = $stmt->fetch(PDO::FETCH_ASSOC)) {
            try {
                $generada = $this->generarMatricula(
                    (int) $alumno['id']
                );

                if ($generada) {
                    $generadas++;
                } else {
                    $omitidas++;
                }
            } catch (Throwable $e) {
                $errores[] = [
                    'alumno_id' => (int) $alumno['id'],
                    'alumno' => $alumno['nombre'],
                    'mensaje' => $e->getMessage()
                ];
            }
        }

        return [
            'generadas' => $generadas,
            'omitidas' => $omitidas,
            'errores' => $errores,
            'total_errores' => count($errores)
        ];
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

        return $stmt->fetchColumn() ?: 35000;
    }
}
