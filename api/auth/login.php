<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonError('Método no permitido', 405);

$body = getBody();
$email    = trim($body['email']    ?? '');
$password = trim($body['password'] ?? '');

if (!$email || !$password) jsonError('Email y contraseña son obligatorios');

$db = getDB();

$stmt = $db->prepare('SELECT * FROM Usuarios WHERE email = ? AND estado = "activo"');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    jsonError('Email o contraseña incorrectos', 401);
}

// Crear sesión
$token  = generateToken();
$expira = date('Y-m-d H:i:s', strtotime('+' . TOKEN_DAYS . ' days'));

$stmt = $db->prepare('
    INSERT INTO Sesiones_Auth (usuario_id, token, ip, user_agent, expira)
    VALUES (?, ?, ?, ?, ?)
');
$stmt->execute([
    $user['id'],
    $token,
    $_SERVER['REMOTE_ADDR'] ?? '',
    $_SERVER['HTTP_USER_AGENT'] ?? '',
    $expira
]);

// Actualizar último login
$db->prepare('UPDATE Usuarios SET ultimo_login = NOW() WHERE id = ?')->execute([$user['id']]);

jsonOk([
    'token'  => $token,
    'expira' => $expira,
    'user'   => [
        'id'              => $user['id'],
        'uuid'            => $user['uuid'],
        'alias'           => $user['alias_publico'],
        'email'           => $user['email'],
        'es_superusuario' => (bool)$user['es_superusuario'],
        'idioma'          => $user['idioma_pref_id'],
    ]
]);
