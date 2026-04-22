<?php
require_once __DIR__ . '/../config.php';
$user = requireAuth();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonError('Método no permitido', 405);
$b      = getBody();
$nodoId = $b['nodo_id'] ?? null;
$cant   = (int)($b['cantidad'] ?? 0);
if (!$nodoId) jsonError('nodo_id obligatorio');
if ($cant < 1) jsonError('cantidad debe ser mayor que 0');

$db   = getDB();
$nodo = $db->prepare('SELECT * FROM Nodos WHERE id = ? AND activo = 1');
$nodo->execute([$nodoId]);
$nodo = $nodo->fetch();
if (!$nodo) jsonError('Nodo no encontrado', 404);

// Insertar sesión
$stmt = $db->prepare('
    INSERT INTO Sesiones_Practica (uuid, usuario_id, nodo_id, fecha, duracion_min, cantidad, modo, calidad, notas)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
');
$stmt->execute([
    generateUUID(),
    $user['id'],
    $nodoId,
    $b['fecha']       ?? date('Y-m-d'),
    $b['duracion_min']?? null,
    $cant,
    $b['modo']        ?? null,
    $b['calidad']     ?? null,
    $b['notas']       ?? null,
]);
$sessId = $db->lastInsertId();

// Actualizar acumulado del nodo
$db->prepare('UPDATE Nodos SET acumulado = acumulado + ? WHERE id = ?')->execute([$cant, $nodoId]);

$sess = $db->query("SELECT s.*, n.nombre as nodo_nombre, n.unidad FROM Sesiones_Practica s LEFT JOIN Nodos n ON n.id = s.nodo_id WHERE s.id = $sessId")->fetch();
jsonOk(['sesion' => $sess, 'acumulado_nuevo' => (int)$nodo['acumulado'] + $cant], 201);
