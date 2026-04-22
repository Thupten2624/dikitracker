<?php
require_once __DIR__ . '/../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db     = getDB();

// PASO 1 — Solicitar reset: POST con {"email":"..."}
if ($method === 'POST') {
    $body  = getBody();
    $email = trim($body['email'] ?? '');
    if (!$email) jsonError('Email obligatorio');

    $stmt = $db->prepare('SELECT id, alias_publico FROM Usuarios WHERE email = ? AND estado = "activo"');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // No revelar si el email existe o no (seguridad)
    if (!$user) {
        jsonOk(['mensaje' => 'Si el email existe, recibirás un enlace en breve']);
    }

    $token  = generateToken(32);
    $expira = date('Y-m-d H:i:s', strtotime('+2 hours'));

    $db->prepare('UPDATE Usuarios SET token_reset_password = ?, token_reset_expira = ? WHERE id = ?')
       ->execute([$token, $expira, $user['id']]);

    // Enviar email (requiere configuración SMTP en IONOS)
    $enlace  = APP_URL . '/reset?token=' . $token;
    $asunto  = APP_NAME . ' — Recuperación de contraseña';
    $mensaje = "Hola {$user['alias_publico']},\n\nPulsa este enlace para restablecer tu contraseña:\n\n{$enlace}\n\nCaduca en 2 horas.\n\nSi no lo solicitaste, ignora este mensaje.";
    $headers = "From: noreply@" . parse_url(APP_URL, PHP_URL_HOST) . "\r\nContent-Type: text/plain; charset=utf-8";

    mail($email, $asunto, $mensaje, $headers);

    jsonOk(['mensaje' => 'Si el email existe, recibirás un enlace en breve']);
}

// PASO 2 — Establecer nueva contraseña: PUT con {"token":"...","password":"..."}
if ($method === 'PUT') {
    $body     = getBody();
    $token    = trim($body['token']    ?? '');
    $password = trim($body['password'] ?? '');

    if (!$token || !$password) jsonError('Token y contraseña obligatorios');
    if (strlen($password) < 8)  jsonError('La contraseña debe tener al menos 8 caracteres');

    $stmt = $db->prepare('SELECT id FROM Usuarios WHERE token_reset_password = ? AND token_reset_expira > NOW()');
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) jsonError('Token inválido o expirado', 400);

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

    $db->prepare('UPDATE Usuarios SET password_hash = ?, token_reset_password = NULL, token_reset_expira = NULL WHERE id = ?')
       ->execute([$hash, $user['id']]);

    jsonOk(['mensaje' => 'Contraseña actualizada correctamente']);
}

jsonError('Método no permitido', 405);
