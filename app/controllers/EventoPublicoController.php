<?php

class EventoPublicoController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function eventosInicio($limite = 2)
    {
        $sql = "SELECT 
                ep.*,
                ei.archivo AS portada_archivo
            FROM eventos_publicos ep
            LEFT JOIN evento_imagenes ei
                ON ei.evento_id = ep.id
                AND ei.portada = 1
            WHERE ep.activo = 1
            AND ep.mostrar_inicio = 1
            ORDER BY ep.orden ASC, ep.creado_en DESC
            LIMIT " . (int) $limite;

        return $this->db->query($sql);
    }

    public function buscarPorCodigo($codigo)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM eventos_publicos
             WHERE codigo = ?
             AND activo = 1
             LIMIT 1"
        );

        $stmt->execute([$codigo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function imagenesGaleria($carpeta)
    {
        $rutaFisica = __DIR__ . '/../../public/img/' . $carpeta;

        $rutaGrande = $rutaFisica . '/grande';
        $rutaThumb  = $rutaFisica . '/thumb';

        if (!is_dir($rutaGrande) || !is_dir($rutaThumb)) {
            return [];
        }

        $imagenes = [];

        $iterator = new DirectoryIterator($rutaGrande);

        foreach ($iterator as $archivo) {

            if ($archivo->isDot()) {
                continue;
            }

            if (!$archivo->isFile()) {
                continue;
            }

            $extension = strtolower($archivo->getExtension());

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                continue;
            }

            $nombre = $archivo->getFilename();

            if (!file_exists($rutaThumb . '/' . $nombre)) {
                continue;
            }

            $imagenes[] = [
                'nombre'  => $nombre,
                'grande'  => 'img/' . $carpeta . '/grande/' . $nombre,
                'thumb'   => 'img/' . $carpeta . '/thumb/' . $nombre,
                'peso'    => $archivo->getSize(),
                'fecha'   => $archivo->getMTime()
            ];
        }

        usort($imagenes, function ($a, $b) {
            return strnatcasecmp($a['nombre'], $b['nombre']);
        });

        return $imagenes;
    }
    public function imagenesEvento($eventoId)
    {
        $stmt = $this->db->prepare(
            "SELECT *
         FROM evento_imagenes
         WHERE evento_id = ?
         ORDER BY orden ASC, id ASC"
        );

        $stmt->execute([(int)$eventoId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function portadaEvento($eventoId)
    {
        $stmt = $this->db->prepare(
            "SELECT *
         FROM evento_imagenes
         WHERE evento_id = ?
         AND portada = 1
         LIMIT 1"
        );

        $stmt->execute([(int)$eventoId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
