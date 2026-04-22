<?php
require_once __DIR__ . '/../config.php';

$user   = requireAuth();
$method = $_SERVER['REQUEST_METHOD'];
$db     = getDB();

if ($method === 'GET') {
    $parentId = $_GET['parent_id'] ?? null;

    // Superusuario ve todos los nodos globales + los suyos
    // Usuario normal ve solo los suyos
    if ($user['es_superusuario']) {
        if ($parentId === null || $parentId === 'null' || $parentId === '') {
            $stmt = $db->prepare('
                SELECT n.*, u.alias_publico as usuario_alias
                FROM Nodos n
                LEFT JOIN Usuarios u ON u.id = n.usuario_id
                WHERE n.parent_id IS NULL AND n.activo = 1
                ORDER BY n.orden ASC, n.nombre ASC
            ');
            $stmt->execute();
        } else {
            $stmt = $db->prepare('
                SELECT n.*, u.alias_publico as usuario_alias
                FROM Nodos n
                LEFT JOIN Usuarios u ON u.id = n.usuario_id
                WHERE n.parent_id = ? AND n.activo = 1
                ORDER BY n.orden ASC, n.nombre ASC
            ');
            $stmt->execute([$parentId]);
        }
    } else {
        if ($parentId === null || $parentId === 'null' || $parentId === '') {
            $stmt = $db->prepare('
                SELECT n.* FROM Nodos n
                WHERE n.parent_id IS NULL AND n.activo = 1
                AND (n.usuario_id = ? OR n.usuario_id IS NULL)
                ORDER BY n.orden ASC, n.nombre ASC
            ');
            $stmt->execute([$user['id']]);
        } else {
            $stmt = $db->prepare('
                SELECT n.* FROM Nodos n
                WHERE n.parent_id = ? AND n.activo = 1
                AND (n.usuario_id = ? OR n.usuario_id IS NULL)
                ORDER BY n.orden ASC, n.nombre ASC
            ');
            $stmt->execute([$parentId, $user['id']]);
        }
    }

    $nodos = $stmt->fetchAll();

    // Añadir conteo de hijos para cada nodo
    foreach ($nodos as &$nodo) {
        $cs = $db->prepare('SELECT COUNT(*) FROM Nodos WHERE parent_id = ? AND activo = 1');
        $cs->execute([$nodo['id']]);
        $nodo['child_count'] = (int)$cs->fetchColumn();
        // Decodificar JSON
        $nodo['dias']         = $nodo['dias']         ? json_decode($nodo['dias'])         : [];
        $nodo['horas']        = $nodo['horas']        ? json_decode($nodo['horas'])        : [];
        $nodo['recordatorios']= $nodo['recordatorios']? json_decode($nodo['recordatorios']): [];
    }

    jsonOk(['nodos' => $nodos]);
}

jsonError('Método no permitido', 405);
