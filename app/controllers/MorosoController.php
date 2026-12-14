<?php

class MorosoController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {

        $sql = "SELECT 
                a.id AS alumno_id,
                a.nombre AS alumno,
                a.telefono AS telefono_alumno,
                a.email,
                COUNT(c.id) AS cuentas_pendientes,
                SUM(c.monto_total - c.monto_pagado) AS deuda_total,

                ap.nombre AS apoderado,
                ap.telefono AS telefono_apoderado

            FROM cuentas c

            INNER JOIN alumnos a 
                ON a.id = c.alumno_id

            LEFT JOIN alumno_apoderado aa 
                ON aa.alumno_id = a.id 
                AND aa.principal = 1

            LEFT JOIN apoderados ap 
                ON ap.id = aa.apoderado_id

            WHERE c.estado != 'pagado'
            AND c.fecha_vencimiento < CURDATE()

            GROUP BY 
                a.id, 
                a.nombre, 
                a.telefono, 
                a.email,
                ap.nombre,
                ap.telefono

            ORDER BY deuda_total DESC";

        return $this->db->query($sql);
    }

    public function detalle($alumno_id)
    {

        $sql = "SELECT 
                    c.*
                FROM cuentas c
                WHERE c.alumno_id = ?
                AND c.estado != 'pagado'
                AND c.fecha_vencimiento < CURDATE()
                ORDER BY c.periodo ASC, c.concepto ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
