<?php
// ============================================================
// NGAKKHOR — Script opcional de bootstrap
// Solo usar si necesitas sembrar el superusuario desde una base vacia.
// Para la migracion real desde IONOS no deberia hacer falta ejecutarlo.
// ============================================================

// Solo se puede ejecutar una vez — si Choying ya tiene hash real, para
require_once __DIR__ . '/config.php';

$db = getDB();

// Comprobar si ya está instalado
$stmt = $db->prepare('SELECT password_hash FROM Usuarios WHERE email = ?');
$stmt->execute(['superadmin@example.com']);
$user = $stmt->fetch();

if ($user && $user['password_hash'] !== 'PENDING_BCRYPT_HASH') {
    die('<h2>✓ Ya instalado. Borra este fichero del servidor.</h2>');
}

if (!$user) {
    die('<h2>⚠️ Error: el superusuario no existe. ¿Importaste el SQL primero?</h2>');
}

$email = envOrDefault('NGAKKHOR_BOOTSTRAP_SUPERUSER_EMAIL', 'superadmin@example.com');
$password = envOrDefault('NGAKKHOR_BOOTSTRAP_SUPERUSER_PASSWORD', '');

if ($password === '') {
    die('<h2>⚠️ Define NGAKKHOR_BOOTSTRAP_SUPERUSER_PASSWORD en el entorno antes de ejecutar install.php</h2>');
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

// Actualizar en la base de datos
$stmt = $db->prepare('UPDATE Usuarios SET password_hash = ? WHERE email = ?');
$stmt->execute([$hash, $email]);

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>NGAKKHOR Install</title>
<style>body{font-family:sans-serif;max-width:600px;margin:60px auto;padding:20px;background:#0a1628;color:#e8edf5}
h1{color:#4ab8cc}p{line-height:1.8}code{background:#1a2d4a;padding:3px 8px;border-radius:4px}
.ok{color:#4acc8a}.warn{color:#c9a84c}</style></head><body>
<h1>NGAKKHOR — Instalación</h1>
<p class="ok">✓ Hash bcrypt generado correctamente</p>
<p class="ok">✓ Superusuario Choying configurado</p>
<p>Email: <code>' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</code></p>
<p>Rol: <code>super_admin</code></p>
<p class="warn">⚠️ IMPORTANTE: Borra este fichero del servidor ahora mismo.</p>
<p>Elimina <code>api/install.php</code> desde CyberDuck o el gestor de ficheros de IONOS.</p>
</body></html>';
