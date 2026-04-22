<?php
// ============================================================
// NGAKKHOR — CRUD genérico para módulos Dharma
// Usado por: transmisiones, votos, maestros, yidams, eventos, retiros, afiliaciones
// ============================================================
require_once __DIR__ . '/../config.php';

function crudHandler(string $tabla, array $campos, callable $buildInsert): void {
    global $_GET;
    $user   = requireAuth();
    $method = $_SERVER['REQUEST_METHOD'];
    $db     = getDB();

    if ($method === 'GET') {
        $stmt = $db->prepare("SELECT * FROM $tabla WHERE usuario_id = ? ORDER BY creado DESC");
        $stmt->execute([$user['id']]);
        jsonOk(['datos' => $stmt->fetchAll()]);
    }

    if ($method === 'POST') {
        $b      = getBody();
        $vals   = $buildInsert($b, $user);
        $cols   = implode(', ', array_keys($vals));
        $phs    = implode(', ', array_fill(0, count($vals), '?'));
        $stmt   = $db->prepare("INSERT INTO $tabla ($cols) VALUES ($phs)");
        $stmt->execute(array_values($vals));
        $id     = $db->lastInsertId();
        $row    = $db->query("SELECT * FROM $tabla WHERE id = $id")->fetch();
        jsonOk(['dato' => $row], 201);
    }

    if ($method === 'PUT') {
        $b  = getBody();
        $id = $b['id'] ?? null;
        if (!$id) jsonError('ID obligatorio');
        $stmt = $db->prepare("SELECT * FROM $tabla WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) jsonError('No encontrado', 404);
        if (!$user['es_superusuario'] && $row['usuario_id'] != $user['id']) jsonError('Sin permisos', 403);
        $sets   = implode(', ', array_map(fn($c) => "$c = ?", $campos));
        $vals   = array_map(fn($c) => $b[$c] ?? $row[$c], $campos);
        $vals[] = $id;
        $db->prepare("UPDATE $tabla SET $sets WHERE id = ?")->execute($vals);
        jsonOk(['mensaje' => 'Actualizado']);
    }

    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) jsonError('ID obligatorio');
        $stmt = $db->prepare("SELECT * FROM $tabla WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) jsonError('No encontrado', 404);
        if (!$user['es_superusuario'] && $row['usuario_id'] != $user['id']) jsonError('Sin permisos', 403);
        $db->prepare("DELETE FROM $tabla WHERE id = ?")->execute([$id]);
        jsonOk(['mensaje' => 'Eliminado']);
    }

    jsonError('Método no permitido', 405);
}
