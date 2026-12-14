<?php

class ReporteController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function ingresosPorMes($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total
             FROM pagos
             WHERE DATE_FORMAT(fecha, '%Y-%m') = ?"
        );

        $stmt->execute([$mes]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function gastosPorMes($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total
             FROM gastos
             WHERE DATE_FORMAT(fecha, '%Y-%m') = ?"
        );

        $stmt->execute([$mes]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function ingresosPorMetodo($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT metodo, COALESCE(SUM(monto), 0) AS total
             FROM pagos
             WHERE DATE_FORMAT(fecha, '%Y-%m') = ?
             GROUP BY metodo"
        );

        $stmt->execute([$mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function gastosPorCategoria($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT cg.nombre, cg.icono, cg.color, COALESCE(SUM(g.monto), 0) AS total
             FROM gastos g
             INNER JOIN categorias_gastos cg ON cg.id = g.categoria_id
             WHERE DATE_FORMAT(g.fecha, '%Y-%m') = ?
             GROUP BY cg.id, cg.nombre, cg.icono, cg.color
             ORDER BY total DESC"
        );

        $stmt->execute([$mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ultimosPagos($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, a.nombre AS alumno, c.concepto, c.periodo
             FROM pagos p
             INNER JOIN cuentas c ON c.id = p.cuenta_id
             INNER JOIN alumnos a ON a.id = c.alumno_id
             WHERE DATE_FORMAT(p.fecha, '%Y-%m') = ?
             ORDER BY p.fecha DESC
             LIMIT 10"
        );

        $stmt->execute([$mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ultimosGastos($mes)
    {
        $stmt = $this->db->prepare(
            "SELECT g.*, cg.nombre AS categoria, cg.icono
             FROM gastos g
             INNER JOIN categorias_gastos cg ON cg.id = g.categoria_id
             WHERE DATE_FORMAT(g.fecha, '%Y-%m') = ?
             ORDER BY g.fecha DESC, g.id DESC
             LIMIT 10"
        );

        $stmt->execute([$mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
