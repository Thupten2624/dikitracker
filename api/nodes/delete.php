<?php
require_once __DIR__ . '/../config.php';

$user = requireAuth();
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') jsonError('Método no permitido', 405);

$id = $_GET['id'] ?? null;
if (!$id) jsonError('ID obligatorio');

$db   = getDB();
$stmt = $db->prepare('SELECT * FROM Nodos WHERE id = ? AND activo = 1');
$stmt->execute([$id]);
$nodo = $stmt->fetch();

if (!$nodo) jsonError('Nodo no encontrado', 404);

if (!$user['es_superusuario'] && $nodo['usuario_id'] != $user['id']) {
    jsonError('Sin permisos', 403);
}

// Borrado en cascada — marcar nodo e hijos como inactivos
function deleteRecursive(PDO $db, int $id): void {
    $db->prepare('UPDATE Nodos SET activo = 0 WHERE id = ?')->execute([$id]);
    $children = $db->prepare('SELECT id FROM Nodos WHERE parent_id = ?');
    $children->execute([$id]);
    foreach ($children->fetchAll() as $child) {
        deleteRecursive($db, (int)$child['id']);
    }
}

deleteRecursive($db, (int)$id);

jsonOk(['mensaje' => 'Nodo y subnodos eliminados']);
