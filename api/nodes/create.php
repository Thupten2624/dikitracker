<?php
require_once __DIR__ . '/../config.php';

$user = requireAuth();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonError('Método no permitido', 405);

$b = getBody();
$nombre = trim($b['nombre'] ?? '');
if (!$nombre) jsonError('El nombre es obligatorio');

$db = getDB();

// Calcular orden
$stmt = $db->prepare('SELECT COUNT(*) FROM Nodos WHERE parent_id ' . (isset($b['parent_id']) && $b['parent_id'] ? '= ?' : 'IS NULL') . ' AND activo = 1');
if (isset($b['parent_id']) && $b['parent_id']) $stmt->execute([$b['parent_id']]);
else $stmt->execute();
$orden = (int)$stmt->fetchColumn();

$stmt = $db->prepare('
    INSERT INTO Nodos (
        uuid, usuario_id, parent_id, nombre, tipo, descripcion, orden,
        es_practica, unidad, meta_total, meta_diaria, acumulado,
        mantra, dias, horas, recordatorios,
        practica_tipo, clase_tantra, nivel_camino,
        nivel_acceso_id
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?,
        ?
    )
');

$isPrac = ($b['tipo'] ?? 'node') === 'practice';

$stmt->execute([
    generateUUID(),
    $user['id'],
    $b['parent_id']   ?? null,
    $nombre,
    $b['tipo']         ?? 'node',
    $b['descripcion']  ?? null,
    $orden,
    $isPrac ? 1 : 0,
    $isPrac ? ($b['unidad']      ?? 'mantras') : null,
    $isPrac ? ($b['meta_total']  ?? 100000)    : null,
    $isPrac ? ($b['meta_diaria'] ?? 108)       : null,
    $isPrac ? ($b['acumulado']   ?? 0)         : 0,
    $isPrac ? ($b['mantra']      ?? null)      : null,
    $isPrac ? json_encode($b['dias']          ?? []) : null,
    $isPrac ? json_encode($b['horas']         ?? []) : null,
    $isPrac ? json_encode($b['recordatorios'] ?? []) : null,
    $b['practica_tipo']  ?? null,
    $b['clase_tantra']   ?? null,
    $b['nivel_camino']   ?? null,
    1
]);

$id = $db->lastInsertId();
$nodo = $db->query("SELECT * FROM Nodos WHERE id = $id")->fetch();

jsonOk(['nodo' => $nodo], 201);
