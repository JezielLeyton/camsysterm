<?php

class CursoPublicoController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): array
    {
        $sql = "SELECT cp.*, e.nombre AS especialidad
                FROM cursos_publicos cp
                INNER JOIN especialidades e ON e.id = cp.especialidad_id
                ORDER BY cp.orden ASC, cp.titulo ASC";

        $cursos = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($cursos as &$curso) {
            $curso['modalidades'] = $this->modalidades((int) $curso['id']);
        }

        unset($curso);
        return $cursos;
    }

    public function listarActivos(): array
    {
        $sql = "SELECT cp.*, e.nombre AS especialidad
                FROM cursos_publicos cp
                INNER JOIN especialidades e ON e.id = cp.especialidad_id
                WHERE cp.activo = 1
                ORDER BY cp.orden ASC, cp.titulo ASC";

        $cursos = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($cursos as &$curso) {
            $curso['modalidades'] = $this->modalidades((int) $curso['id'], true);
        }

        unset($curso);
        return $cursos;
    }

    public function listarPromocionados(int $limite = 3): array
    {
        $limite = max(1, min($limite, 6));

        $sql = "SELECT cp.*, e.nombre AS especialidad
                FROM cursos_publicos cp
                INNER JOIN especialidades e ON e.id = cp.especialidad_id
                WHERE cp.activo = 1 AND cp.promocion = 1
                ORDER BY cp.orden ASC, cp.titulo ASC
                LIMIT {$limite}";

        $cursos = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($cursos as &$curso) {
            $curso['modalidades'] = $this->modalidades((int) $curso['id'], true);
        }

        unset($curso);
        return $cursos;
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT cp.*, e.nombre AS especialidad
             FROM cursos_publicos cp
             INNER JOIN especialidades e ON e.id = cp.especialidad_id
             WHERE cp.id = ?
             LIMIT 1"
        );

        $stmt->execute([$id]);
        $curso = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$curso) {
            return false;
        }

        $curso['modalidades'] = $this->modalidades($id);
        return $curso;
    }

    public function store(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO cursos_publicos
            (especialidad_id, titulo, descripcion, imagen, promocion,
             matricula_gratis, matricula_valor, activo, orden)
             VALUES
            (:especialidad_id, :titulo, :descripcion, :imagen, :promocion,
             :matricula_gratis, :matricula_valor, :activo, :orden)"
        );

        $stmt->execute($this->datosCurso($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(array $data): bool
    {
        $params = $this->datosCurso($data);
        $params['id'] = (int) $data['id'];

        $stmt = $this->db->prepare(
            "UPDATE cursos_publicos SET
                especialidad_id = :especialidad_id,
                titulo = :titulo,
                descripcion = :descripcion,
                imagen = :imagen,
                promocion = :promocion,
                matricula_gratis = :matricula_gratis,
                matricula_valor = :matricula_valor,
                activo = :activo,
                orden = :orden
             WHERE id = :id"
        );

        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $curso = $this->find($id);

        if (!$curso) {
            return false;
        }

        $stmt = $this->db->prepare("DELETE FROM cursos_publicos WHERE id = ?");
        $ok = $stmt->execute([$id]);

        if ($ok && !empty($curso['imagen'])) {
            $this->eliminarImagenFisica($curso['imagen']);
        }

        return $ok;
    }

    public function modalidades(int $cursoId, bool $soloActivas = false): array
    {
        $sql = "SELECT cm.*, p.precio
                FROM cursos_publicos_modalidades cm
                LEFT JOIN precios p ON p.id = cm.precio_id
                WHERE cm.curso_id = ?";

        if ($soloActivas) {
            $sql .= " AND cm.activo = 1";
        }

        $sql .= " ORDER BY cm.orden ASC,
                  FIELD(cm.tipo, 'individual', 'grupal'),
                  cm.frecuencia ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cursoId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarModalidad(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO cursos_publicos_modalidades
            (curso_id, tipo, frecuencia, precio_id, activo, orden)
            VALUES
            (:curso_id, :tipo, :frecuencia, :precio_id, :activo, :orden)"
        );

        $stmt->execute($this->datosModalidad($data));
        return (int) $this->db->lastInsertId();
    }

    public function actualizarModalidad(array $data): bool
    {
        $params = $this->datosModalidad($data);
        $params['id'] = (int) $data['modalidad_id'];

        $stmt = $this->db->prepare(
            "UPDATE cursos_publicos_modalidades SET
                tipo = :tipo,
                frecuencia = :frecuencia,
                precio_id = :precio_id,
                activo = :activo,
                orden = :orden
             WHERE id = :id AND curso_id = :curso_id"
        );

        return $stmt->execute($params);
    }

    public function eliminarModalidad(int $modalidadId, int $cursoId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM cursos_publicos_modalidades
             WHERE id = ? AND curso_id = ?"
        );

        return $stmt->execute([$modalidadId, $cursoId]);
    }

    public function listarEspecialidades(): array
    {
        return $this->db->query(
            "SELECT id, nombre FROM especialidades ORDER BY nombre ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPrecios(): array
    {
        return $this->db->query(
            "SELECT id, tipo, frecuencia, precio
             FROM precios
             WHERE tipo IN ('individual', 'grupal')
             ORDER BY FIELD(tipo, 'individual', 'grupal'),
                      frecuencia ASC, precio ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardarImagen(
        array $archivo,
        string $titulo,
        ?string $imagenActual = null
    ): ?string {
        if (
            empty($archivo)
            || !isset($archivo['error'])
            || $archivo['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return $imagenActual;
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No fue posible subir la imagen.');
        }

        if (($archivo['size'] ?? 0) > 10 * 1024 * 1024) {
            throw new RuntimeException('La imagen no puede superar los 10 MB.');
        }

        if (empty($archivo['tmp_name']) || !is_uploaded_file($archivo['tmp_name'])) {
            throw new RuntimeException('El archivo recibido no es válido.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mime, $permitidos, true)) {
            throw new RuntimeException('Solo se permiten JPG, PNG o WEBP.');
        }

        $slug = $this->crearSlug($titulo);

        if ($slug === '') {
            throw new RuntimeException('No se pudo generar el nombre de imagen.');
        }

        $nombreArchivo = $slug . '.webp';
        $directorio = __DIR__ . '/../../public/img/cursos';

        if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }

        $destino = $directorio . '/' . $nombreArchivo;
        $temporal = $directorio . '/tmp-' . bin2hex(random_bytes(8)) . '.webp';

        try {
            $this->convertirAWebp($archivo['tmp_name'], $mime, $temporal);

            if (is_file($destino) && !unlink($destino)) {
                throw new RuntimeException('No se pudo reemplazar la imagen anterior.');
            }

            if (!rename($temporal, $destino)) {
                throw new RuntimeException('No se pudo guardar la imagen.');
            }

            if ($imagenActual && basename($imagenActual) !== $nombreArchivo) {
                $this->eliminarImagenFisica($imagenActual);
            }

            return $nombreArchivo;
        } finally {
            if (is_file($temporal)) {
                unlink($temporal);
            }
        }
    }

    private function convertirAWebp(string $origen, string $mime, string $destino): void
    {
        if (class_exists('Imagick')) {
            $imagen = new Imagick($origen);
            $imagen->setImageFormat('webp');
            $imagen->setImageCompressionQuality(82);
            $imagen->stripImage();

            if ($imagen->getImageWidth() > 1600 || $imagen->getImageHeight() > 1200) {
                $imagen->thumbnailImage(1600, 1200, true, true);
            }

            $ok = $imagen->writeImage($destino);
            $imagen->clear();
            $imagen->destroy();

            if (!$ok) {
                throw new RuntimeException('No se pudo convertir a WEBP.');
            }

            return;
        }

        if (!function_exists('imagewebp')) {
            throw new RuntimeException('PHP no tiene soporte WEBP.');
        }

        $imagen = match ($mime) {
            'image/jpeg' => function_exists('imagecreatefromjpeg')
                ? imagecreatefromjpeg($origen)
                : false,
            'image/png' => function_exists('imagecreatefrompng')
                ? imagecreatefrompng($origen)
                : false,
            'image/webp' => function_exists('imagecreatefromwebp')
                ? imagecreatefromwebp($origen)
                : false,
            default => false,
        };

        if (!$imagen) {
            throw new RuntimeException('No se pudo leer la imagen.');
        }

        imagepalettetotruecolor($imagen);
        imagealphablending($imagen, true);
        imagesavealpha($imagen, true);

        $ancho = imagesx($imagen);
        $alto = imagesy($imagen);
        $escala = min(1, 1600 / max(1, $ancho), 1200 / max(1, $alto));

        if ($escala < 1) {
            $nuevoAncho = max(1, (int) round($ancho * $escala));
            $nuevoAlto = max(1, (int) round($alto * $escala));
            $redimensionada = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

            imagealphablending($redimensionada, false);
            imagesavealpha($redimensionada, true);

            imagecopyresampled(
                $redimensionada,
                $imagen,
                0, 0, 0, 0,
                $nuevoAncho,
                $nuevoAlto,
                $ancho,
                $alto
            );

            imagedestroy($imagen);
            $imagen = $redimensionada;
        }

        $ok = imagewebp($imagen, $destino, 82);
        imagedestroy($imagen);

        if (!$ok) {
            throw new RuntimeException('No se pudo guardar la imagen WEBP.');
        }
    }

    private function datosCurso(array $data): array
    {
        return [
            'especialidad_id' => (int) $data['especialidad_id'],
            'titulo' => trim($data['titulo']),
            'descripcion' => $this->textoNullable($data['descripcion'] ?? null),
            'imagen' => $this->textoNullable($data['imagen'] ?? null),
            'promocion' => $this->checkbox($data, 'promocion'),
            'matricula_gratis' => $this->checkbox($data, 'matricula_gratis'),
            'matricula_valor' => max(0, (int) ($data['matricula_valor'] ?? 35000)),
            'activo' => $this->checkbox($data, 'activo'),
            'orden' => max(0, (int) ($data['orden'] ?? 0)),
        ];
    }

    private function datosModalidad(array $data): array
    {
        return [
            'curso_id' => (int) $data['curso_id'],
            'tipo' => $this->tipoValido($data['tipo'] ?? ''),
            'frecuencia' => max(1, (int) ($data['frecuencia'] ?? 1)),
            'precio_id' => !empty($data['precio_id'])
                ? (int) $data['precio_id']
                : null,
            'activo' => $this->checkbox($data, 'activo'),
            'orden' => max(0, (int) ($data['orden'] ?? 0)),
        ];
    }

    private function eliminarImagenFisica(string $imagen): void
    {
        $ruta = __DIR__ . '/../../public/img/cursos/' . basename($imagen);

        if (is_file($ruta)) {
            unlink($ruta);
        }
    }

    private function crearSlug(string $texto): string
    {
        $texto = trim(mb_strtolower($texto, 'UTF-8'));

        $texto = strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i',
            'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
            'ñ' => 'n',
        ]);

        $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

        return trim($texto ?? '', '-');
    }

    private function tipoValido(string $tipo): string
    {
        return in_array($tipo, ['individual', 'grupal'], true)
            ? $tipo
            : 'individual';
    }

    private function checkbox(array $data, string $campo): int
    {
        return isset($data[$campo]) && (string) $data[$campo] === '1'
            ? 1
            : 0;
    }

    private function textoNullable(mixed $valor): ?string
    {
        $texto = trim((string) ($valor ?? ''));
        return $texto !== '' ? $texto : null;
    }
}
