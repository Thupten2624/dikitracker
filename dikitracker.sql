-- ============================================================
-- NGAKKHOR — Esquema completo de base de datos
-- Base de datos: TU_BASE_DE_DATOS_IONOS
-- Host: TU_HOST_MYSQL_IONOS
-- Motor: MySQL 8.0 InnoDB utf8mb4
-- ============================================================
-- INSTRUCCIONES:
-- 1. Abre phpMyAdmin en IONOS
-- 2. Selecciona la base de datos TU_BASE_DE_DATOS_IONOS
-- 3. Ve a la pestaña "Importar"
-- 4. Selecciona este fichero y haz clic en "Continuar"
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ── TABLAS DE SOPORTE ──────────────────────────────────────

CREATE TABLE IF NOT EXISTS Paises (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  iso2 CHAR(2) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Idiomas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Sistemas_Escritura (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Tipos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dominio VARCHAR(80) NOT NULL,
  clave VARCHAR(80) NOT NULL,
  etiqueta VARCHAR(150) NOT NULL,
  descripcion TEXT,
  activo BOOLEAN NOT NULL DEFAULT TRUE,
  UNIQUE KEY uq_tipos (dominio, clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Niveles_Acceso (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clave VARCHAR(50) NOT NULL UNIQUE,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT,
  severidad INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── USUARIOS Y AUTENTICACIÓN ───────────────────────────────

CREATE TABLE IF NOT EXISTS Usuarios (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  alias_publico VARCHAR(80) NOT NULL,
  nombre_real VARCHAR(120) DEFAULT NULL,
  email VARCHAR(190) DEFAULT NULL,
  telefono VARCHAR(50) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  es_superusuario BOOLEAN NOT NULL DEFAULT FALSE,
  estado VARCHAR(30) NOT NULL DEFAULT 'activo',
  email_verificado BOOLEAN NOT NULL DEFAULT FALSE,
  token_verificacion VARCHAR(128) DEFAULT NULL,
  token_reset_password VARCHAR(128) DEFAULT NULL,
  token_reset_expira DATETIME DEFAULT NULL,
  ultimo_login DATETIME DEFAULT NULL,
  pais_id BIGINT UNSIGNED DEFAULT NULL,
  idioma_pref_id BIGINT UNSIGNED DEFAULT NULL,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pais_id) REFERENCES Paises(id) ON DELETE SET NULL,
  FOREIGN KEY (idioma_pref_id) REFERENCES Idiomas(id) ON DELETE SET NULL,
  UNIQUE KEY uq_email (email),
  INDEX idx_uuid (uuid),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Sesiones_Auth (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id BIGINT UNSIGNED NOT NULL,
  token VARCHAR(128) NOT NULL UNIQUE,
  ip VARCHAR(60) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  creada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expira DATETIME NOT NULL,
  activa BOOLEAN NOT NULL DEFAULT TRUE,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  INDEX idx_token (token),
  INDEX idx_usuario_sess (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── RBAC ──────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clave VARCHAR(60) NOT NULL UNIQUE,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Permisos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clave VARCHAR(120) NOT NULL UNIQUE,
  descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Rol_Permiso (
  rol_id BIGINT UNSIGNED NOT NULL,
  permiso_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (rol_id, permiso_id),
  FOREIGN KEY (rol_id) REFERENCES Roles(id) ON DELETE CASCADE,
  FOREIGN KEY (permiso_id) REFERENCES Permisos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Usuario_Rol (
  usuario_id BIGINT UNSIGNED NOT NULL,
  rol_id BIGINT UNSIGNED NOT NULL,
  scope_tipo VARCHAR(40) NOT NULL DEFAULT 'global',
  scope_id BIGINT UNSIGNED DEFAULT NULL,
  fecha_asignacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, rol_id, scope_tipo),
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (rol_id) REFERENCES Roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── AUDITORÍA ──────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Auditoria_Eventos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ts TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actor_usuario_id BIGINT UNSIGNED DEFAULT NULL,
  accion VARCHAR(80) NOT NULL,
  objeto_tipo VARCHAR(80) NOT NULL,
  objeto_id BIGINT UNSIGNED DEFAULT NULL,
  ip VARCHAR(60) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  detalle JSON DEFAULT NULL,
  FOREIGN KEY (actor_usuario_id) REFERENCES Usuarios(id) ON DELETE SET NULL,
  INDEX idx_audit_ts (ts),
  INDEX idx_audit_actor (actor_usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── ÁRBOL TRADICIÓN ───────────────────────────────────────

CREATE TABLE IF NOT EXISTS Escuelas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL UNIQUE,
  fundacion_siglo INT DEFAULT NULL,
  fundador VARCHAR(150) DEFAULT NULL,
  caracteristicas TEXT DEFAULT NULL,
  es_bon BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Linajes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  escuela_id BIGINT UNSIGNED NOT NULL,
  tipo_id BIGINT UNSIGNED NOT NULL,
  sublinaje VARCHAR(160) DEFAULT NULL,
  descripcion TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (escuela_id) REFERENCES Escuelas(id) ON DELETE CASCADE,
  FOREIGN KEY (tipo_id) REFERENCES Tipos(id),
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id),
  UNIQUE KEY uq_linaje (escuela_id, nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Ciclos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(260) NOT NULL,
  linaje_id BIGINT UNSIGNED NOT NULL,
  autor_referencial VARCHAR(180) DEFAULT NULL,
  es_canonico BOOLEAN NOT NULL DEFAULT FALSE,
  volumenes INT NOT NULL DEFAULT 1,
  descripcion TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (linaje_id) REFERENCES Linajes(id) ON DELETE CASCADE,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Maestros (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  rol_id BIGINT UNSIGNED DEFAULT NULL,
  nacimiento DATE DEFAULT NULL,
  fallecimiento DATE DEFAULT NULL,
  linaje_principal_id BIGINT UNSIGNED DEFAULT NULL,
  biografia TEXT DEFAULT NULL,
  verificado BOOLEAN NOT NULL DEFAULT FALSE,
  usuario_id BIGINT UNSIGNED DEFAULT NULL,
  FOREIGN KEY (rol_id) REFERENCES Tipos(id),
  FOREIGN KEY (linaje_principal_id) REFERENCES Linajes(id) ON DELETE SET NULL,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE SET NULL,
  INDEX idx_maestro_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS Centros (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  pais_id BIGINT UNSIGNED DEFAULT NULL,
  ciudad VARCHAR(120) DEFAULT NULL,
  direccion VARCHAR(240) DEFAULT NULL,
  web VARCHAR(240) DEFAULT NULL,
  email VARCHAR(190) DEFAULT NULL,
  telefono VARCHAR(60) DEFAULT NULL,
  escuela_id BIGINT UNSIGNED DEFAULT NULL,
  linaje_id BIGINT UNSIGNED DEFAULT NULL,
  descripcion TEXT DEFAULT NULL,
  verificado BOOLEAN NOT NULL DEFAULT FALSE,
  FOREIGN KEY (pais_id) REFERENCES Paises(id) ON DELETE SET NULL,
  FOREIGN KEY (escuela_id) REFERENCES Escuelas(id) ON DELETE SET NULL,
  FOREIGN KEY (linaje_id) REFERENCES Linajes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── NODOS — ÁRBOL PERSONAL ─────────────────────────────────

CREATE TABLE IF NOT EXISTS Nodos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED DEFAULT NULL,
  parent_id BIGINT UNSIGNED DEFAULT NULL,
  nombre VARCHAR(260) NOT NULL,
  tipo VARCHAR(40) NOT NULL DEFAULT 'node',
  descripcion TEXT DEFAULT NULL,
  orden INT NOT NULL DEFAULT 0,
  es_practica BOOLEAN NOT NULL DEFAULT FALSE,
  unidad VARCHAR(40) DEFAULT NULL,
  meta_total BIGINT UNSIGNED DEFAULT NULL,
  meta_diaria INT UNSIGNED DEFAULT NULL,
  acumulado BIGINT UNSIGNED NOT NULL DEFAULT 0,
  mantra TEXT DEFAULT NULL,
  dias JSON DEFAULT NULL,
  horas JSON DEFAULT NULL,
  recordatorios JSON DEFAULT NULL,
  practica_tipo VARCHAR(40) DEFAULT NULL,
  clase_tantra VARCHAR(40) DEFAULT NULL,
  nivel_camino VARCHAR(40) DEFAULT NULL,
  escuela_id BIGINT UNSIGNED DEFAULT NULL,
  linaje_id BIGINT UNSIGNED DEFAULT NULL,
  ciclo_id BIGINT UNSIGNED DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 1,
  activo BOOLEAN NOT NULL DEFAULT TRUE,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (parent_id) REFERENCES Nodos(id) ON DELETE CASCADE,
  FOREIGN KEY (escuela_id) REFERENCES Escuelas(id) ON DELETE SET NULL,
  FOREIGN KEY (linaje_id) REFERENCES Linajes(id) ON DELETE SET NULL,
  FOREIGN KEY (ciclo_id) REFERENCES Ciclos(id) ON DELETE SET NULL,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id),
  INDEX idx_nodo_parent (parent_id),
  INDEX idx_nodo_usuario (usuario_id),
  INDEX idx_nodo_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── SESIONES DE PRÁCTICA ───────────────────────────────────

CREATE TABLE IF NOT EXISTS Sesiones_Practica (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  nodo_id BIGINT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  ts_inicio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  duracion_min INT DEFAULT NULL,
  cantidad BIGINT UNSIGNED NOT NULL DEFAULT 0,
  modo VARCHAR(40) DEFAULT NULL,
  calidad VARCHAR(40) DEFAULT NULL,
  notas TEXT DEFAULT NULL,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (nodo_id) REFERENCES Nodos(id) ON DELETE CASCADE,
  INDEX idx_sess_usuario_fecha (usuario_id, fecha),
  INDEX idx_sess_nodo (nodo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── TRANSMISIONES ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Transmisiones (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  nodo_id BIGINT UNSIGNED DEFAULT NULL,
  tipo VARCHAR(40) NOT NULL,
  maestro_id BIGINT UNSIGNED DEFAULT NULL,
  fecha DATE DEFAULT NULL,
  lugar VARCHAR(220) DEFAULT NULL,
  verificada BOOLEAN NOT NULL DEFAULT FALSE,
  notas TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 4,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (nodo_id) REFERENCES Nodos(id) ON DELETE SET NULL,
  FOREIGN KEY (maestro_id) REFERENCES Maestros(id) ON DELETE SET NULL,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id),
  INDEX idx_trans_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── VOTOS ──────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Votos_Usuario (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  tipo VARCHAR(40) NOT NULL,
  maestro_id BIGINT UNSIGNED DEFAULT NULL,
  fecha DATE DEFAULT NULL,
  estado VARCHAR(30) NOT NULL DEFAULT 'activo',
  notas TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 4,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (maestro_id) REFERENCES Maestros(id) ON DELETE SET NULL,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id),
  INDEX idx_votos_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── YIDAMS ─────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Yidams (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED DEFAULT NULL,
  nombre VARCHAR(160) NOT NULL,
  categoria VARCHAR(40) DEFAULT NULL,
  escuela VARCHAR(100) DEFAULT NULL,
  descripcion TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 1,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── EVENTOS ────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Eventos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  titulo VARCHAR(260) NOT NULL,
  tipo VARCHAR(40) NOT NULL DEFAULT 'teaching',
  maestro_id BIGINT UNSIGNED DEFAULT NULL,
  inicio DATE DEFAULT NULL,
  fin DATE DEFAULT NULL,
  lugar VARCHAR(220) DEFAULT NULL,
  descripcion TEXT DEFAULT NULL,
  nivel_acceso_id BIGINT UNSIGNED NOT NULL DEFAULT 2,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (maestro_id) REFERENCES Maestros(id) ON DELETE SET NULL,
  FOREIGN KEY (nivel_acceso_id) REFERENCES Niveles_Acceso(id),
  INDEX idx_evento_usuario (usuario_id),
  INDEX idx_evento_inicio (inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── RETIROS ────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Retiros (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  nombre VARCHAR(220) NOT NULL,
  nodo_id BIGINT UNSIGNED DEFAULT NULL,
  maestro_id BIGINT UNSIGNED DEFAULT NULL,
  tipo VARCHAR(40) DEFAULT NULL,
  inicio DATE DEFAULT NULL,
  fin DATE DEFAULT NULL,
  total BIGINT UNSIGNED NOT NULL DEFAULT 0,
  notas TEXT DEFAULT NULL,
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (nodo_id) REFERENCES Nodos(id) ON DELETE SET NULL,
  FOREIGN KEY (maestro_id) REFERENCES Maestros(id) ON DELETE SET NULL,
  INDEX idx_retiro_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── AFILIACIONES ───────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Afiliaciones (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  usuario_id BIGINT UNSIGNED NOT NULL,
  centro VARCHAR(200) DEFAULT NULL,
  linaje VARCHAR(200) DEFAULT NULL,
  rol VARCHAR(40) NOT NULL DEFAULT 'member',
  desde DATE DEFAULT NULL,
  hasta DATE DEFAULT NULL,
  estado VARCHAR(30) NOT NULL DEFAULT 'activa',
  creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE,
  INDEX idx_afil_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ── CONSENTIMIENTOS ────────────────────────────────────────

CREATE TABLE IF NOT EXISTS Consentimientos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id BIGINT UNSIGNED NOT NULL,
  clave VARCHAR(120) NOT NULL,
  valor BOOLEAN NOT NULL DEFAULT FALSE,
  fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_consent (usuario_id, clave),
  FOREIGN KEY (usuario_id) REFERENCES Usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ── DATOS INICIALES ────────────────────────────────────────

INSERT IGNORE INTO Niveles_Acceso (clave, nombre, descripcion, severidad) VALUES
('public',      'Público',          'Contenido abierto, sin requisitos', 0),
('registered',  'Registrado',       'Requiere cuenta activa', 10),
('affiliated',  'Afiliado',         'Requiere afiliación a centro o linaje', 20),
('transmitted', 'Con transmisión',  'Requiere wang, lung o tri', 40),
('restricted',  'Restringido',      'Restringido por samaya', 60),
('secret',      'Secreto',          'Contenido secreto — cifrado', 100);

INSERT IGNORE INTO Idiomas (codigo, nombre) VALUES
('es', 'Español'),
('en', 'English'),
('pl', 'Polski'),
('bo', 'Tibetano'),
('sa', 'Sánscrito');

INSERT IGNORE INTO Paises (iso2, nombre) VALUES
('ES', 'España'),
('IN', 'India'),
('NP', 'Nepal'),
('CN', 'China / Tibet'),
('PL', 'Polonia'),
('US', 'Estados Unidos'),
('FR', 'Francia'),
('DE', 'Alemania'),
('GB', 'Reino Unido');

INSERT IGNORE INTO Sistemas_Escritura (codigo, nombre) VALUES
('tibetan_uchen', 'Tibetano Uchen'),
('wylie',         'Transliteración Wylie'),
('phonetic',      'Fonética'),
('devanagari',    'Devanagari'),
('latin',         'Latino');

INSERT IGNORE INTO Roles (clave, nombre, descripcion) VALUES
('super_admin',       'Superadministrador',  'Acceso total sin ninguna restricción'),
('practitioner',      'Practicante',         'Usuario estándar — acceso a su práctica personal'),
('instructor',        'Instructor',          'Puede gestionar estudiantes y currículos'),
('center_admin',      'Admin de Centro',     'Gestión del centro asignado'),
('lineage_admin',     'Admin de Linaje',     'Gestión del linaje asignado'),
('teacher_verified',  'Maestro Verificado',  'Maestro con perfil verificado en el sistema');

INSERT IGNORE INTO Permisos (clave, descripcion) VALUES
('all',                    'Acceso total sin restricciones'),
('manage_users',           'Crear, editar y eliminar usuarios'),
('manage_tree',            'Gestionar el árbol de nodos de cualquier usuario'),
('manage_lineages',        'Gestionar linajes y ciclos del catálogo'),
('manage_centers',         'Gestionar centros'),
('manage_masters',         'Gestionar maestros'),
('view_restricted',        'Ver contenido de nivel restringido'),
('verify_transmissions',   'Verificar transmisiones de otros usuarios'),
('manage_curriculos',      'Gestionar currículos'),
('view_audit',             'Ver el log de auditoría del sistema');

-- Asignar todos los permisos al rol super_admin
INSERT IGNORE INTO Rol_Permiso (rol_id, permiso_id)
SELECT r.id, p.id FROM Roles r, Permisos p WHERE r.clave = 'super_admin';

INSERT IGNORE INTO Tipos (dominio, clave, etiqueta) VALUES
-- Tipos de linaje
('linaje_tipo', 'kama',        'Kama — Transmisión oral larga'),
('linaje_tipo', 'terma',       'Terma — Tesoro revelado'),
('linaje_tipo', 'oral',        'Linaje oral directo'),
('linaje_tipo', 'yungdrung',   'Yungdrung Bon'),
('linaje_tipo', 'pure_vision', 'Visión pura — Dag Nang'),
-- Tipos de práctica
('practica_tipo', 'ngondro',        'Ngöndro — Preliminares'),
('practica_tipo', 'sadhana',        'Sadhana'),
('practica_tipo', 'guru_yoga',      'Guru Yoga'),
('practica_tipo', 'tsa_lung',       'Tsa Lung — Canales y vientos'),
('practica_tipo', 'tummo',          'Tummo — Fuego interior'),
('practica_tipo', 'dzogchen',       'Dzogchen — Gran Perfección'),
('practica_tipo', 'mahamudra',      'Mahamudra — Gran Sello'),
('practica_tipo', 'lamdre',         'Lamdre — Camino y Fruto'),
('practica_tipo', 'ritual',         'Ritual'),
('practica_tipo', 'puja',           'Puja'),
-- Nivel del camino
('nivel_camino', 'preliminar',    'Preliminar'),
('nivel_camino', 'generacion',    'Fase de generación'),
('nivel_camino', 'consumacion',   'Fase de consumación'),
('nivel_camino', 'atiyoga',       'Atiyoga — Dzogchen'),
('nivel_camino', 'mahamudra',     'Mahamudra'),
-- Clase de tantra
('clase_tantra', 'kriya',     'Kriya Tantra'),
('clase_tantra', 'charya',    'Charya Tantra'),
('clase_tantra', 'yoga',      'Yoga Tantra'),
('clase_tantra', 'anuttara',  'Anuttara Yoga Tantra'),
('clase_tantra', 'mahayoga',  'Mahayoga'),
('clase_tantra', 'anuyoga',   'Anuyoga'),
('clase_tantra', 'atiyoga',   'Atiyoga'),
-- Tipos de transmisión
('transmision_tipo', 'wang',              'Wang — Empoderamiento'),
('transmision_tipo', 'lung',              'Lung — Transmisión oral'),
('transmision_tipo', 'tri',               'Tri — Instrucción práctica'),
('transmision_tipo', 'oral_instruction',  'Instrucción oral directa'),
('transmision_tipo', 'pointing_out',      'Introducción al Rigpa'),
-- Tipos de retiro
('retiro_tipo', 'cerrado',   'Retiro cerrado'),
('retiro_tipo', 'abierto',   'Retiro abierto'),
('retiro_tipo', 'drubchen',  'Drubchen'),
('retiro_tipo', 'solitario', 'Retiro solitario'),
('retiro_tipo', 'grupal',    'Retiro grupal'),
-- Tipos de voto
('voto_tipo', 'refugio',          'Votos de Refugio'),
('voto_tipo', 'bodhisattva',      'Votos de Bodhisattva'),
('voto_tipo', 'pratimoksha',      'Votos Pratimoksha'),
('voto_tipo', 'samaya_tantrico',  'Samaya Tántrico'),
-- Tipos de evento
('evento_tipo', 'teaching',      'Enseñanza'),
('evento_tipo', 'empowerment',   'Empoderamiento — Wang'),
('evento_tipo', 'transmission',  'Transmisión — Lung'),
('evento_tipo', 'retreat',       'Retiro'),
('evento_tipo', 'tsok',          'Tsok'),
('evento_tipo', 'drubchen',      'Drubchen'),
('evento_tipo', 'puja',          'Puja'),
-- Roles de maestro
('teacher_role', 'terton',   'Tertön — Descubridor de tesoros'),
('teacher_role', 'rinpoche', 'Rinpoché'),
('teacher_role', 'lama',     'Lama'),
('teacher_role', 'khenpo',   'Khenpo'),
('teacher_role', 'geshe',    'Geshe'),
-- Modos de práctica
('practica_modo', 'recitacion',       'Recitación'),
('practica_modo', 'meditacion',       'Meditación'),
('practica_modo', 'sadhana_completa', 'Sadhana completa'),
('practica_modo', 'estudio',          'Estudio'),
('practica_modo', 'sesion_retiro',    'Sesión de retiro'),
-- Calidad subjetiva
('calidad', 'estable',     'Estable'),
('calidad', 'clara',       'Clara'),
('calidad', 'profunda',    'Profunda'),
('calidad', 'agitada',     'Agitada'),
('calidad', 'somnolienta', 'Somnolienta'),
-- Categorías de yidam
('yidam_categoria', 'heruka',    'Heruka'),
('yidam_categoria', 'dakini',    'Dakini'),
('yidam_categoria', 'protector', 'Protector / Dharmapala'),
('yidam_categoria', 'pacifico',  'Pacífico'),
('yidam_categoria', 'iracundo',  'Iracundo'),
('yidam_categoria', 'guru',      'Guru');

-- Escuelas principales
INSERT IGNORE INTO Escuelas (nombre, fundacion_siglo, fundador, caracteristicas, es_bon) VALUES
('Nyingma', 8,  'Padmasambhava',        'Dzogchen — Kama y Terma — transmisiones antiguas', FALSE),
('Kagyu',   11, 'Marpa Lotsawa',        'Mahamudra — Six Yogas — linajes de práctica', FALSE),
('Sakya',   11, 'Khön Könchok Gyalpo',  'Lamdre — ciclos Sakya — Hevajra', FALSE),
('Gelug',   14, 'Tsongkhapa',           'Lamrim — currículo monástico — tantra según transmisión', FALSE),
('Bon',     0,  'Tönpa Shenrab',        'Yungdrung Bon — Dzogchen Bon — rituales propios', TRUE);

-- ── SUPERUSUARIO CHOYING ───────────────────────────────────
-- La contraseña se genera con bcrypt en el script install.php
-- Este INSERT usa un hash temporal que install.php reemplaza

INSERT IGNORE INTO Usuarios (
  uuid,
  alias_publico,
  nombre_real,
  email,
  password_hash,
  es_superusuario,
  estado,
  email_verificado,
  idioma_pref_id,
  fecha_creacion
) VALUES (
  '550e8400-e29b-41d4-a716-446655440001',
  'Choying',
  'Choying',
  'superadmin@example.com',
  'PENDING_BCRYPT_HASH',
  TRUE,
  'activo',
  TRUE,
  (SELECT id FROM Idiomas WHERE codigo = 'es'),
  NOW()
);

-- Asignar rol super_admin a Choying
INSERT IGNORE INTO Usuario_Rol (usuario_id, rol_id, scope_tipo)
SELECT u.id, r.id, 'global'
FROM Usuarios u, Roles r
WHERE u.email = 'superadmin@example.com' AND r.clave = 'super_admin';

-- ============================================================
-- FIN DEL ESQUEMA
-- Ejecuta install.php después de importar este SQL
-- install.php generará el hash bcrypt real de la contraseña
-- ============================================================
