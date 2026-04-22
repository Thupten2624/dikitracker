<?php
require_once __DIR__ . '/../config.php';
$user   = requireAuth();
$method = $_SERVER['REQUEST_METHOD'];
$db     = getDB();

if ($method === 'PUT') {
    $b  = getBody();
    $id = $b['id'] ?? null;
    if (!$id) jsonError('ID obligatorio');

    $stmt = $db->prepare('SELECT * FROM Sesiones_Practica WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $user['id']]);
    $sess = $stmt->fetch();
    if (!$sess && !$user['es_superusuario']) jsonError('Sesión no encontrada', 404);
    if (!$sess) {
        $stmt = $db->prepare('SELECT * FROM Sesiones_Practica WHERE id = ?');
        $stmt->execute([$id]);
        $sess = $stmt->fetch();
    }
    if (!$sess) jsonError('Sesión no encontrada', 404);

    $oldCant   = (int)$sess['cantidad'];
    $newCant   = (int)($b['cantidad'] ?? $oldCant);
    $oldNodoId = $sess['nodo_id'];
    $newNodoId = $b['nodo_id'] ?? $oldNodoId;

    $db->prepare('
        UPDATE Sesiones_Practica SET
            nodo_id = ?, fecha = ?, cantidad = ?, duracion_min = ?, modo = ?, calidad = ?, notas = ?
        WHERE id = ?
    ')->execute([
        $newNodoId,
        $b['fecha']        ?? $sess['fecha'],
        $newCant,
        $b['duracion_min'] ?? $sess['duracion_min'],
        $b['modo']         ?? $sess['modo'],
        $b['calidad']      ?? $sess['calidad'],
        $b['notas']        ?? $sess['notas'],
        $id
    ]);

    // Recalcular acumulados
    if ($oldNodoId != $newNodoId) {
        // Recalcular nodo viejo
        $tot = $db->prepare('SELECT SUM(cantidad) FROM Sesiones_Practica WHERE nodo_id = ?');
        $tot->execute([$oldNodoId]);
        $db->prepare('UPDATE Nodos SET acumulado = ? WHERE id = ?')->execute([$tot->fetchColumn() ?? 0, $oldNodoId]);
    }
    $tot = $db->prepare('SELECT SUM(cantidad) FROM Sesiones_Practica WHERE nodo_id = ?');
    $tot->execute([$newNodoId]);
    $db->prepare('UPDATE Nodos SET acumulado = ? WHERE id = ?')->execute([$tot->fetchColumn() ?? 0, $newNodoId]);

    jsonOk(['mensaje' => 'Sesión actualizada']);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) jsonError('ID obligatorio');

    $stmt = $db->prepare('SELECT * FROM Sesiones_Practica WHERE id = ?');
    $stmt->execute([$id]);
    $sess = $stmt->fetch();
    if (!$sess) jsonError('Sesión no encontrada', 404);
    if (!$user['es_superusuario'] && $sess['usuario_id'] != $user['id']) jsonError('Sin permisos', 403);

    $nodoId = $sess['nodo_id'];
    $db->prepare('DELETE FROM Sesiones_Practica WHERE id = ?')->execute([$id]);

    // Recalcular acumulado
    $tot = $db->prepare('SELECT SUM(cantidad) FROM Sesiones_Practica WHERE nodo_id = ?');
    $tot->execute([$nodoId]);
    $db->prepare('UPDATE Nodos SET acumulado = ? WHERE id = ?')->execute([$tot->fetchColumn() ?? 0, $nodoId]);

    jsonOk(['mensaje' => 'Sesión eliminada']);
}

jsonError('Método no permitido', 405);
