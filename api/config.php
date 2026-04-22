<?php
// ============================================================
// NGAKKHOR — Configuración por variables de entorno
// Preparado para ejecutarse en el VPS con Apache/PHP + MySQL 8.
// ============================================================

function envOrDefault(string $key, ?string $default = null): ?string {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

function envList(string $key, array $fallback = []): array {
    $raw = envOrDefault($key);
    if ($raw === null) return $fallback;
    return array_values(array_filter(array_map('trim', explode(',', $raw))));
}

define('DB_HOST',     envOrDefault('NGAKKHOR_DB_HOST', 'dikitracker-db'));
define('DB_PORT',     envOrDefault('NGAKKHOR_DB_PORT', '3306'));
define('DB_NAME',     envOrDefault('NGAKKHOR_DB_NAME', 'dikitracker'));
define('DB_USER',     envOrDefault('NGAKKHOR_DB_USER', 'dikitracker'));
define('DB_PASS',     envOrDefault('NGAKKHOR_DB_PASSWORD', 'change-me'));
define('DB_CHARSET',  'utf8mb4');

define('APP_NAME',    envOrDefault('NGAKKHOR_APP_NAME', 'DikiTracker'));
define('APP_URL',     rtrim(envOrDefault('NGAKKHOR_APP_URL', 'https://paanomads.com/dikitracker'), '/'));
define('TOKEN_DAYS',  30);
define('BCRYPT_COST', 12);

date_default_timezone_set(envOrDefault('NGAKKHOR_TZ', 'Europe/Madrid'));

// ── CONEXIÓN PDO ──────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_0900_ai_ci"
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        die(json_encode(['error' => 'Error de conexión a la base de datos']));
    }

    return $pdo;
}

function applyCorsHeaders(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowed = envList('NGAKKHOR_CORS_ALLOWED_ORIGINS', [
        'https://paanomads.com',
        'https://www.paanomads.com',
    ]);

    if ($origin !== '' && in_array($origin, $allowed, true)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Content-Type: application/json; charset=utf-8');
}

// ── FUNCIONES DE RESPUESTA ────────────────────────────────

// Enviar respuesta JSON correcta
function jsonOk(array $data = [], int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Enviar error JSON
function jsonError(string $mensaje, int $code = 400): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}

// Leer cuerpo JSON de la petición
function getBody(): array {
    $raw = file_get_contents('php://input');
    if (empty($raw)) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// ── AUTENTICACIÓN ─────────────────────────────────────────

// Verificar token y devolver el usuario o detener la ejecución
function requireAuth(): array {
    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';

    if (!str_starts_with($auth, 'Bearer ')) {
        jsonError('Token no proporcionado', 401);
    }

    $token = substr($auth, 7);
    $db = getDB();

    $stmt = $db->prepare('
        SELECT u.*, sa.expira, sa.activa
        FROM Sesiones_Auth sa
        JOIN Usuarios u ON u.id = sa.usuario_id
        WHERE sa.token = ? AND sa.activa = 1 AND sa.expira > NOW()
    ');
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonError('Sesión expirada o inválida', 401);
    }

    if ($user['estado'] !== 'activo') {
        jsonError('Cuenta suspendida', 403);
    }

    return $user;
}

// Generar token aleatorio seguro
function generateToken(int $bytes = 64): string {
    return bin2hex(random_bytes($bytes));
}

// Generar UUID v4
function generateUUID(): string {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

// ── CABECERAS CORS ────────────────────────────────────────
applyCorsHeaders();

// Responder a preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
