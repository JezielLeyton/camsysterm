<?php

class EventoAdminController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {
        return $this->db->query(
            "SELECT *
             FROM eventos_publicos
             ORDER BY orden ASC, creado_en DESC"
        );
    }

    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM eventos_publicos
             WHERE id = ?"
        );

        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($data)
    {
        $carpeta = $this->limpiarNombreCarpeta($data['codigo']);

        $sql = "INSERT INTO eventos_publicos
            (codigo, titulo, subtitulo, descripcion, carpeta_imagenes, portada, mostrar_inicio, activo, orden)
            VALUES
            (:codigo, :titulo, :subtitulo, :descripcion, :carpeta_imagenes, :portada, :mostrar_inicio, :activo, :orden)";

        $stmt = $this->db->prepare($sql);

        $ok = $stmt->execute([
            'codigo' => $data['codigo'],
            'titulo' => $data['titulo'],
            'subtitulo' => $data['subtitulo'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
            'carpeta_imagenes' => $carpeta,
            'portada' => null,
            'mostrar_inicio' => (int) ($data['mostrar_inicio'] ?? 0),
            'activo' => (int) ($data['activo'] ?? 1),
            'orden' => (int) ($data['orden'] ?? 0),
        ]);

        if ($ok) {
            $this->crearCarpetasEvento($carpeta);
        }

        return $ok;
    }

    public function update($data)
    {
        $carpeta = $this->limpiarNombreCarpeta($data['codigo']);

        $sql = "UPDATE eventos_publicos SET
            codigo = :codigo,
            titulo = :titulo,
            subtitulo = :subtitulo,
            descripcion = :descripcion,
            carpeta_imagenes = :carpeta_imagenes,
            portada = :portada,
            mostrar_inicio = :mostrar_inicio,
            activo = :activo,
            orden = :orden
        WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $ok = $stmt->execute([
            'id' => (int) $data['id'],
            'codigo' => $data['codigo'],
            'titulo' => $data['titulo'],
            'subtitulo' => $data['subtitulo'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
            'carpeta_imagenes' => $carpeta,
            'portada' => $data['portada'] ?? null,
            'mostrar_inicio' => (int) ($data['mostrar_inicio'] ?? 0),
            'activo' => (int) ($data['activo'] ?? 1),
            'orden' => (int) ($data['orden'] ?? 0),
        ]);

        if ($ok) {
            $this->crearCarpetasEvento($carpeta);
        }

        return $ok;
    }

    public function imagenes($eventoId)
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

    public function agregarImagenManual($data)
    {
        $sql = "INSERT INTO evento_imagenes
            (evento_id, archivo, orden, portada)
            VALUES
            (:evento_id, :archivo, :orden, :portada)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'evento_id' => (int)$data['evento_id'],
            'archivo' => $data['archivo'],
            'orden' => (int)($data['orden'] ?? 0),
            'portada' => (int)($data['portada'] ?? 0),
        ]);
    }

    public function subirImagenes($eventoId, $files)
    {
        $evento = $this->find($eventoId);

        if (!$evento) {
            return false;
        }

        $carpeta = $evento['carpeta_imagenes'];
        $this->crearCarpetasEvento($carpeta);

        $rutaBase = __DIR__ . '/../../public/img/' . $carpeta;
        $rutaGrande = $rutaBase . '/grande/';
        $rutaThumb = $rutaBase . '/thumb/';

        $cantidad = count($files['name']);

        for ($i = 0; $i < $cantidad; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $tmp = $files['tmp_name'][$i];

            if (!$this->esImagenValida($tmp)) {
                continue;
            }

            $siguienteNumero = $this->siguienteNumeroImagen($eventoId);
            $archivoFinal = str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT) . '.webp';

            $destinoGrande = $rutaGrande . $archivoFinal;
            $destinoThumb = $rutaThumb . $archivoFinal;

            $this->crearWebp($tmp, $destinoGrande, 1400, 85);
            $this->crearWebp($tmp, $destinoThumb, 360, 75);

            $this->registrarImagenSubida($eventoId, $archivoFinal, $siguienteNumero);
        }

        return true;
    }

    private function registrarImagenSubida($eventoId, $archivo, $orden)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM evento_imagenes
             WHERE evento_id = ?"
        );

        $stmt->execute([(int)$eventoId]);
        $total = (int)$stmt->fetchColumn();

        $portada = $total === 0 ? 1 : 0;

        $stmt = $this->db->prepare(
            "INSERT INTO evento_imagenes
             (evento_id, archivo, orden, portada)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            (int)$eventoId,
            $archivo,
            (int)$orden,
            $portada
        ]);
    }

    private function siguienteNumeroImagen($eventoId)
    {
        $stmt = $this->db->prepare(
            "SELECT archivo
             FROM evento_imagenes
             WHERE evento_id = ?
             ORDER BY id DESC
             LIMIT 1"
        );

        $stmt->execute([(int)$eventoId]);
        $ultimo = $stmt->fetchColumn();

        if (!$ultimo) {
            return 1;
        }

        $numero = (int) pathinfo($ultimo, PATHINFO_FILENAME);

        return $numero + 1;
    }

    private function crearCarpetasEvento($carpeta)
    {
        $base = __DIR__ . '/../../public/img/' . $carpeta;

        if (!is_dir($base . '/grande')) {
            mkdir($base . '/grande', 0775, true);
        }

        if (!is_dir($base . '/thumb')) {
            mkdir($base . '/thumb', 0775, true);
        }
    }

    private function limpiarNombreCarpeta($texto)
    {
        $texto = strtolower(trim($texto));
        $texto = preg_replace('/[^a-z0-9_-]/', '-', $texto);
        $texto = preg_replace('/-+/', '-', $texto);

        return trim($texto, '-');
    }

    private function esImagenValida($ruta)
    {
        $info = getimagesize($ruta);

        if (!$info) {
            return false;
        }

        return in_array($info['mime'], [
            'image/jpeg',
            'image/png',
            'image/webp'
        ], true);
    }

    private function crearWebp($origen, $destino, $anchoMaximo, $calidad)
    {
        $info = getimagesize($origen);

        if (!$info) {
            return false;
        }

        [$ancho, $alto] = $info;
        $mime = $info['mime'];

        if ($mime === 'image/jpeg') {
            $imagen = imagecreatefromjpeg($origen);
        } elseif ($mime === 'image/png') {
            $imagen = imagecreatefrompng($origen);
        } elseif ($mime === 'image/webp') {
            $imagen = imagecreatefromwebp($origen);
        } else {
            return false;
        }

        $ratio = $alto / $ancho;
        $nuevoAncho = min($ancho, $anchoMaximo);
        $nuevoAlto = (int) round($nuevoAncho * $ratio);

        $nueva = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

        imagecopyresampled(
            $nueva,
            $imagen,
            0,
            0,
            0,
            0,
            $nuevoAncho,
            $nuevoAlto,
            $ancho,
            $alto
        );

        imagewebp($nueva, $destino, $calidad);

        imagedestroy($imagen);
        imagedestroy($nueva);

        return true;
    }

    public function eliminarImagen($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM evento_imagenes WHERE id = ?"
        );

        return $stmt->execute([(int)$id]);
    }

    public function marcarPortada($eventoId, $imagenId)
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "UPDATE evento_imagenes
                 SET portada = 0
                 WHERE evento_id = ?"
            );
            $stmt->execute([(int)$eventoId]);

            $stmt = $this->db->prepare(
                "UPDATE evento_imagenes
                 SET portada = 1
                 WHERE id = ?
                 AND evento_id = ?"
            );
            $stmt->execute([
                (int)$imagenId,
                (int)$eventoId
            ]);

            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
