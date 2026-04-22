<?php
// sessions/index.php
require_once __DIR__ . '/../config.php';
$user = requireAuth();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') jsonError('Método no permitido', 405);
$db = getDB();
$nodoId = $_GET['nodo_id'] ?? null;
$desde  = $_GET['desde']   ?? null;
$hasta  = $_GET['hasta']   ?? null;
$limite = min((int)($_GET['limite'] ?? 200), 500);

$sql    = 'SELECT s.*, n.nombre as nodo_nombre, n.unidad FROM Sesiones_Practica s LEFT JOIN Nodos n ON n.id = s.nodo_id WHERE s.usuario_id = ?';
$params = [$user['id']];
if ($nodoId) { $sql .= ' AND s.nodo_id = ?'; $params[] = $nodoId; }
if ($desde)  { $sql .= ' AND s.fecha >= ?';  $params[] = $desde; }
if ($hasta)  { $sql .= ' AND s.fecha <= ?';  $params[] = $hasta; }
$sql .= ' ORDER BY s.fecha DESC, s.id DESC LIMIT ?';
$params[] = $limite;
$stmt = $db->prepare($sql);
$stmt->execute($params);
jsonOk(['sesiones' => $stmt->fetchAll()]);
