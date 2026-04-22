<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonError('Método no permitido', 405);

$headers = getallheaders();
$auth    = $headers['Authorization'] ?? $headers['authorization'] ?? '';

if (!str_starts_with($auth, 'Bearer ')) jsonError('Token no proporcionado', 401);

$token = substr($auth, 7);
$db    = getDB();

$stmt = $db->prepare('UPDATE Sesiones_Auth SET activa = 0 WHERE token = ?');
$stmt->execute([$token]);

jsonOk(['mensaje' => 'Sesión cerrada correctamente']);
