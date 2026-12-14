<?php

class ConfiguracionRemuneracionController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function actual()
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
    public function actualizar($data)
    {
        $sql = "UPDATE configuracion_remuneraciones
            SET
                valor_hora_clase = :valor_hora_clase,
                retencion_honorarios_porcentaje = :retencion
            WHERE activa = 1";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'valor_hora_clase' => (int)$data['valor_hora_clase'],
            'retencion' => (float)$data['retencion_honorarios_porcentaje']
        ]);
    }
}
