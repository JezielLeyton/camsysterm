<?php

require_once __DIR__ . '/NotificacionController.php';
require_once __DIR__ . '/../../core/ActivityLogger.php';

class TareaController
{
    private PDO $db;
    private NotificacionController $notificaciones;
    private ActivityLogger $actividad;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->notificaciones = new NotificacionController($db);
        $this->actividad = new ActivityLogger($db);
    }

    public function index(int $usuarioId, string $rol, ?string $estado = null): array
    {
        $sql = "SELECT
                    t.*,
                    creador.nombre AS creador_nombre,
                    responsable.nombre AS responsable_nombre
                FROM tareas t
                INNER JOIN usuarios creador ON creador.id = t.creador_id
                LEFT JOIN usuarios responsable ON responsable.id = t.responsable_id
                WHERE 1 = 1";

        $params = [];

        if ($rol !== 'administrador') {
            $sql .= " AND (
                        t.creador_id = :creador_usuario_id
                        OR t.responsable_id = :responsable_usuario_id
                      )";

            $params['creador_usuario_id'] = $usuarioId;
            $params['responsable_usuario_id'] = $usuarioId;
        }

        if ($estado !== null && in_array($estado, ['pendiente', 'en_proceso', 'finalizada'], true)) {
            $sql .= " AND t.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql .= " ORDER BY
                    CASE t.prioridad
                        WHEN 'alta' THEN 1
                        WHEN 'media' THEN 2
                        WHEN 'baja' THEN 3
                    END,
                    CASE WHEN t.fecha_limite IS NULL THEN 1 ELSE 0 END,
                    t.fecha_limite ASC,
                    t.creado_en DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resumenUsuario(int $usuarioId, string $rol): array
    {
        $sql = "SELECT
                    SUM(estado = 'pendiente') AS pendientes,
                    SUM(estado = 'en_proceso') AS en_proceso,
                    SUM(estado = 'finalizada' AND DATE(finalizada_en) = CURDATE()) AS finalizadas_hoy,
                    SUM(estado != 'finalizada' AND fecha_limite IS NOT NULL AND fecha_limite < NOW()) AS vencidas
                FROM tareas
                WHERE 1 = 1";

        $params = [];

        if ($rol !== 'administrador') {
            $sql .= " AND (
                        creador_id = :creador_usuario_id
                        OR responsable_id = :responsable_usuario_id
                      )";

            $params['creador_usuario_id'] = $usuarioId;
            $params['responsable_usuario_id'] = $usuarioId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'pendientes' => (int) ($resumen['pendientes'] ?? 0),
            'en_proceso' => (int) ($resumen['en_proceso'] ?? 0),
            'finalizadas_hoy' => (int) ($resumen['finalizadas_hoy'] ?? 0),
            'vencidas' => (int) ($resumen['vencidas'] ?? 0),
        ];
    }

    public function find(int $id): array|false
    {
        $sql = "SELECT
                    t.*,
                    creador.nombre AS creador_nombre,
                    creador.usuario AS creador_usuario,
                    responsable.nombre AS responsable_nombre,
                    responsable.usuario AS responsable_usuario
                FROM tareas t
                INNER JOIN usuarios creador ON creador.id = t.creador_id
                LEFT JOIN usuarios responsable ON responsable.id = t.responsable_id
                WHERE t.id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function puedeVer(array $tarea, int $usuarioId, string $rol): bool
    {
        if ($rol === 'administrador') {
            return true;
        }

        return (int) $tarea['creador_id'] === $usuarioId
            || (int) $tarea['responsable_id'] === $usuarioId;
    }

    public function puedeEditar(array $tarea, int $usuarioId, string $rol): bool
    {
        if ($rol === 'administrador') {
            return true;
        }

        return (int) $tarea['creador_id'] === $usuarioId;
    }

    public function store(array $data, int $creadorId): int
    {
        $tipo = $this->tipoValido($data['tipo'] ?? 'tarea');

        $responsableId = !empty($data['responsable_id'])
            ? (int) $data['responsable_id']
            : null;

        if ($tipo === 'recordatorio') {
            $responsableId = $creadorId;
        }

        $fechaLimite = !empty($data['fecha_limite'])
            ? $data['fecha_limite']
            : null;

        $sql = "INSERT INTO tareas
                (
                    titulo,
                    descripcion,
                    creador_id,
                    responsable_id,
                    modulo,
                    registro_id,
                    tipo,
                    estado,
                    prioridad,
                    fecha_limite
                )
                VALUES
                (
                    :titulo,
                    :descripcion,
                    :creador_id,
                    :responsable_id,
                    :modulo,
                    :registro_id,
                    :tipo,
                    'pendiente',
                    :prioridad,
                    :fecha_limite
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'titulo' => trim($data['titulo']),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'creador_id' => $creadorId,
            'responsable_id' => $responsableId,
            'modulo' => !empty($data['modulo']) ? trim($data['modulo']) : null,
            'registro_id' => !empty($data['registro_id']) ? (int) $data['registro_id'] : null,
            'tipo' => $tipo,
            'prioridad' => $this->prioridadValida($data['prioridad'] ?? 'media'),
            'fecha_limite' => $fechaLimite,
        ]);

        $tareaId = (int) $this->db->lastInsertId();

        $this->agregarHistorial(
            $tareaId,
            $creadorId,
            'Tarea creada',
            'Se creó la tarea con estado pendiente.'
        );

        $this->actividad->intentar(
            $creadorId,
            'tareas',
            'Tarea creada',
            'Se creó la tarea "' . trim($data['titulo']) . '".',
            $tareaId,
            '/tareas.php?ver=' . $tareaId
        );

        if ($tipo === 'tarea' && $responsableId !== null && $responsableId !== $creadorId) {
            $this->notificar(
                $responsableId,
                'Nueva tarea asignada',
                trim($data['titulo']),
                'tarea',
                'tareas',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        return $tareaId;
    }

    public function update(array $data, int $usuarioId): bool
    {
        $tareaId = (int) $data['id'];
        $tareaAnterior = $this->find($tareaId);

        if (!$tareaAnterior) {
            return false;
        }

        $tipo = $this->tipoValido($data['tipo'] ?? 'tarea');

        $responsableId = !empty($data['responsable_id'])
            ? (int) $data['responsable_id']
            : null;

        if ($tipo === 'recordatorio') {
            $responsableId = (int) $tareaAnterior['creador_id'];
        }

        $sql = "UPDATE tareas SET
                    titulo = :titulo,
                    descripcion = :descripcion,
                    responsable_id = :responsable_id,
                    modulo = :modulo,
                    registro_id = :registro_id,
                    tipo = :tipo,
                    prioridad = :prioridad,
                    fecha_limite = :fecha_limite
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $ok = $stmt->execute([
            'id' => $tareaId,
            'titulo' => trim($data['titulo']),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'responsable_id' => $responsableId,
            'modulo' => !empty($data['modulo']) ? trim($data['modulo']) : null,
            'registro_id' => !empty($data['registro_id']) ? (int) $data['registro_id'] : null,
            'tipo' => $tipo,
            'prioridad' => $this->prioridadValida($data['prioridad'] ?? 'media'),
            'fecha_limite' => !empty($data['fecha_limite']) ? $data['fecha_limite'] : null,
        ]);

        if (!$ok) {
            return false;
        }

        $this->agregarHistorial(
            $tareaId,
            $usuarioId,
            'Tarea actualizada',
            'Se modificaron los datos de la tarea.'
        );

        $this->actividad->intentar(
            $usuarioId,
            'tareas',
            'Tarea actualizada',
            'Se modificó la tarea "' . trim($data['titulo']) . '".',
            $tareaId,
            '/tareas.php?ver=' . $tareaId
        );

        $responsableAnterior = !empty($tareaAnterior['responsable_id'])
            ? (int) $tareaAnterior['responsable_id']
            : null;

        if ($responsableId !== $responsableAnterior) {
            $this->actividad->intentar(
                $usuarioId,
                'tareas',
                'Responsable actualizado',
                'Se reasignó la tarea "' . trim($data['titulo']) . '".',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        if (
            $tipo === 'tarea'
            && $responsableId !== null
            && $responsableId !== $responsableAnterior
            && $responsableId !== $usuarioId
        ) {
            $this->notificar(
                $responsableId,
                'Te asignaron una tarea',
                trim($data['titulo']),
                'tarea',
                'tareas',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        return true;
    }

    public function cambiarEstado(int $tareaId, string $estado, int $usuarioId): bool
    {
        $estadosPermitidos = ['pendiente', 'en_proceso', 'finalizada'];

        if (!in_array($estado, $estadosPermitidos, true)) {
            return false;
        }

        $tareaAnterior = $this->find($tareaId);

        if (!$tareaAnterior) {
            return false;
        }

        if ($tareaAnterior['estado'] === $estado) {
            return true;
        }

        $finalizadaEn = $estado === 'finalizada'
            ? date('Y-m-d H:i:s')
            : null;

        $stmt = $this->db->prepare(
            "UPDATE tareas
             SET estado = ?,
                 finalizada_en = ?
             WHERE id = ?"
        );

        $ok = $stmt->execute([
            $estado,
            $finalizadaEn,
            $tareaId
        ]);

        if (!$ok) {
            return false;
        }

        $nombreEstado = match ($estado) {
            'pendiente' => 'Pendiente',
            'en_proceso' => 'En proceso',
            'finalizada' => 'Finalizada',
        };

        $this->agregarHistorial(
            $tareaId,
            $usuarioId,
            'Estado actualizado',
            'La tarea cambió al estado: ' . $nombreEstado . '.'
        );

        $this->actividad->intentar(
            $usuarioId,
            'tareas',
            'Estado actualizado',
            'La tarea "' . $tareaAnterior['titulo']
                . '" cambió a "' . $nombreEstado . '".',
            $tareaId,
            '/tareas.php?ver=' . $tareaId
        );

        $creadorId = (int) $tareaAnterior['creador_id'];
        $responsableId = !empty($tareaAnterior['responsable_id'])
            ? (int) $tareaAnterior['responsable_id']
            : null;

        if ($estado === 'en_proceso' && $creadorId !== $usuarioId) {
            $this->notificar(
                $creadorId,
                'Tarea en proceso',
                $tareaAnterior['titulo'],
                'info',
                'tareas',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        if ($estado === 'finalizada' && $creadorId !== $usuarioId) {
            $this->notificar(
                $creadorId,
                'Tarea finalizada',
                $tareaAnterior['titulo'],
                'exito',
                'tareas',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        if (
            $estado === 'pendiente'
            && $responsableId !== null
            && $responsableId !== $usuarioId
        ) {
            $this->notificar(
                $responsableId,
                'Tarea devuelta a pendiente',
                $tareaAnterior['titulo'],
                'advertencia',
                'tareas',
                $tareaId,
                '/tareas.php?ver=' . $tareaId
            );
        }

        return true;
    }

    public function delete(int $id, ?int $usuarioId = null): bool
    {
        $tarea = $this->find($id);

        if (!$tarea) {
            return false;
        }

        $stmt = $this->db->prepare(
            "DELETE FROM tareas WHERE id = ?"
        );

        $ok = $stmt->execute([$id]);

        if ($ok) {
            $this->actividad->intentar(
                $usuarioId,
                'tareas',
                'Tarea eliminada',
                'Se eliminó la tarea "' . $tarea['titulo'] . '".',
                $id
            );
        }

        return $ok;
    }

    public function historial(int $tareaId): array
    {
        $sql = "SELECT
                    h.*,
                    u.nombre AS usuario_nombre
                FROM tareas_historial h
                INNER JOIN usuarios u ON u.id = h.usuario_id
                WHERE h.tarea_id = ?
                ORDER BY h.creado_en DESC, h.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tareaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function agregarHistorial(
        int $tareaId,
        int $usuarioId,
        string $accion,
        ?string $detalle = null
    ): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO tareas_historial
                (tarea_id, usuario_id, accion, detalle)
             VALUES
                (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $tareaId,
            $usuarioId,
            $accion,
            $detalle
        ]);
    }

    public function listarUsuariosActivos(): array
    {
        $stmt = $this->db->query(
            "SELECT
                id,
                nombre,
                usuario,
                rol
             FROM usuarios
             WHERE activo = 1
             ORDER BY nombre ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function enlaceModulo(array $tarea): ?string
    {
        if (empty($tarea['modulo']) || empty($tarea['registro_id'])) {
            return null;
        }

        $registroId = (int) $tarea['registro_id'];

        return match ($tarea['modulo']) {
            'alumnos' => '/alumnos.php?ver=' . $registroId,
            'clases' => '/clases.php?editar=' . $registroId,
            'cuentas' => '/cuentas.php?ver=' . $registroId,
            'eventos' => '/eventos_publicos_admin.php?editar=' . $registroId,
            'cursos' => '/cursos_publicos_admin.php?editar=' . $registroId,
            'personal' => '/personal.php?editar=' . $registroId,
            default => null,
        };
    }

    private function tipoValido(string $tipo): string
    {
        return in_array($tipo, ['tarea', 'recordatorio'], true)
            ? $tipo
            : 'tarea';
    }

    private function prioridadValida(string $prioridad): string
    {
        return in_array($prioridad, ['baja', 'media', 'alta'], true)
            ? $prioridad
            : 'media';
    }

    private function notificar(
        int $usuarioId,
        string $titulo,
        string $mensaje,
        string $tipo = 'info',
        ?string $modulo = null,
        ?int $registroId = null,
        ?string $url = null
    ): void {
        if ($usuarioId <= 0) {
            return;
        }

        try {
            $this->notificaciones->crear([
                'usuario_id' => $usuarioId,
                'titulo' => $titulo,
                'mensaje' => $mensaje,
                'tipo' => $tipo,
                'modulo' => $modulo,
                'registro_id' => $registroId,
                'url' => $url,
            ]);
        } catch (Throwable $e) {
            error_log(
                'Error creando notificación de tarea: '
                    . $e->getMessage()
            );
        }
    }
}
