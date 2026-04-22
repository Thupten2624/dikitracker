<?php
require_once __DIR__ . '/../config.php';

$user = requireAuth();
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') jsonError('Método no permitido', 405);

$b  = getBody();
$id = $b['id'] ?? null;
if (!$id) jsonError('ID obligatorio');

$db   = getDB();
$nodo = $db->prepare('SELECT * FROM Nodos WHERE id = ? AND activo = 1');
$nodo->execute([$id]);
$nodo = $nodo->fetch();

if (!$nodo) jsonError('Nodo no encontrado', 404);

// Solo el propietario o superusuario puede editar
if (!$user['es_superusuario'] && $nodo['usuario_id'] != $user['id']) {
    jsonError('Sin permisos', 403);
}

$isPrac = ($b['tipo'] ?? $nodo['tipo']) === 'practice';

$stmt = $db->prepare('
    UPDATE Nodos SET
        nombre        = ?,
        tipo          = ?,
        descripcion   = ?,
        es_practica   = ?,
        unidad        = ?,
        meta_total    = ?,
        meta_diaria   = ?,
        acumulado     = ?,
        mantra        = ?,
        dias          = ?,
        horas         = ?,
        recordatorios = ?,
        practica_tipo = ?,
        clase_tantra  = ?,
        nivel_camino  = ?
    WHERE id = ?
');

$stmt->execute([
    trim($b['nombre']      ?? $nodo['nombre']),
    $b['tipo']             ?? $nodo['tipo'],
    $b['descripcion']      ?? $nodo['descripcion'],
    $isPrac ? 1 : 0,
    $isPrac ? ($b['unidad']      ?? $nodo['unidad'])      : null,
    $isPrac ? ($b['meta_total']  ?? $nodo['meta_total'])  : null,
    $isPrac ? ($b['meta_diaria'] ?? $nodo['meta_diaria']) : null,
    $b['acumulado']        ?? $nodo['acumulado'],
    $isPrac ? ($b['mantra'] ?? $nodo['mantra']) : null,
    $isPrac ? json_encode($b['dias']          ?? json_decode($nodo['dias'] ?? '[]'))          : null,
    $isPrac ? json_encode($b['horas']         ?? json_decode($nodo['horas'] ?? '[]'))         : null,
    $isPrac ? json_encode($b['recordatorios'] ?? json_decode($nodo['recordatorios'] ?? '[]')) : null,
    $b['practica_tipo'] ?? $nodo['practica_tipo'],
    $b['clase_tantra']  ?? $nodo['clase_tantra'],
    $b['nivel_camino']  ?? $nodo['nivel_camino'],
    $id
]);

$updated = $db->query("SELECT * FROM Nodos WHERE id = $id")->fetch();
jsonOk(['nodo' => $updated]);
