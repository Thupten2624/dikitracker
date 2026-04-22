# NGAKKHOR — Guía completa del proyecto
## Nivel de detalle: absoluto. Para alguien que empieza desde cero.

---

## ¿QUÉ ES ESTE PROYECTO?

NGAKKHOR es una aplicación web completa para el registro y seguimiento de prácticas de meditación Vajrayana tibetano y Bon. 

Es una PWA (Progressive Web App), lo que significa que:
- Funciona en el navegador como una web normal
- Se puede instalar en el iPhone como si fuera una app nativa
- Funciona sin internet una vez instalada
- Se puede usar en cualquier dispositivo con navegador

---

## ARQUITECTURA TÉCNICA — QUÉ HAY EN EL PROYECTO

El proyecto tiene DOS partes que trabajan juntas:

### PARTE 1 — FRONTEND (lo que ve el usuario)
- Un fichero `index.html` con todo el HTML, CSS y JavaScript
- Es lo que se carga en el navegador
- Se comunica con el backend mediante llamadas HTTP (API REST)
- Tecnología: HTML5 + CSS3 + JavaScript puro (sin frameworks)

### PARTE 2 — BACKEND (el servidor)
- Ficheros PHP que reciben las peticiones del frontend
- Consultan la base de datos MySQL
- Devuelven los datos en formato JSON
- Tecnología: PHP 8.1 + MySQL 8.0

### LA BASE DE DATOS
- Vive en el servidor de IONOS
- Nombre: TU_BASE_DE_DATOS_IONOS
- Host: TU_HOST_MYSQL_IONOS
- Puerto: 3306
- Usuario: TU_USUARIO_MYSQL_IONOS
- Contiene todas las tablas del esquema Vajrayana

---

## ESTRUCTURA DE CARPETAS DEL PROYECTO

```
ngakkhor/                          ← carpeta raíz del proyecto
│
├── LEEME_PRIMERO.md               ← este fichero
│
├── index.html                     ← la aplicación frontend completa
├── manifest.json                  ← configuración PWA (nombre, iconos, colores)
├── sw.js                          ← Service Worker (funciona offline, notificaciones)
│
├── icons/                         ← iconos de la app en distintos tamaños
│   ├── icon-72x72.png
│   ├── icon-96x96.png
│   ├── icon-128x128.png
│   ├── icon-144x144.png
│   ├── icon-152x152.png
│   ├── icon-180x180.png
│   ├── icon-192x192.png
│   ├── icon-384x384.png
│   └── icon-512x512.png
│
└── api/                           ← backend PHP
    ├── config.php                 ← configuración de la base de datos (NUNCA subir a GitHub)
    ├── .htaccess                  ← configuración del servidor Apache
    ├── auth/
    │   ├── login.php              ← inicio de sesión
    │   ├── logout.php             ← cerrar sesión
    │   ├── register.php           ← registro de usuarios
    │   ├── me.php                 ← datos del usuario actual
    │   └── reset-password.php     ← recuperación de contraseña
    ├── nodes/
    │   ├── index.php              ← listar nodos del árbol
    │   ├── create.php             ← crear nodo
    │   ├── update.php             ← editar nodo
    │   └── delete.php             ← eliminar nodo
    ├── sessions/
    │   ├── index.php              ← listar sesiones
    │   ├── create.php             ← crear sesión
    │   ├── update.php             ← editar sesión
    │   └── delete.php             ← eliminar sesión
    ├── transmissions/
    │   ├── index.php              ← listar transmisiones
    │   ├── create.php             ← crear transmisión
    │   ├── update.php             ← editar transmisión
    │   └── delete.php             ← eliminar transmisión
    ├── votos/
    │   ├── index.php
    │   ├── create.php
    │   ├── update.php
    │   └── delete.php
    ├── maestros/
    │   ├── index.php
    │   ├── create.php
    │   ├── update.php
    │   └── delete.php
    ├── yidams/
    │   ├── index.php
    │   ├── create.php
    │   ├── update.php
    │   └── delete.php
    ├── eventos/
    │   ├── index.php
    │   ├── create.php
    │   ├── update.php
    │   └── delete.php
    ├── retiros/
    │   ├── index.php
    │   ├── create.php
    │   ├── update.php
    │   └── delete.php
    └── afiliaciones/
        ├── index.php
        ├── create.php
        ├── update.php
        └── delete.php
```

---

## EL SUPERUSUARIO — CHOYING

El superusuario tiene acceso total a todo sin ninguna restricción.

- **Alias:** Choying
- **Email:** superadmin@example.com
- **Password:** [REDACTED]
- **Rol:** super_admin
- **es_superusuario:** TRUE

Esto significa que Choying puede:
- Ver, crear, editar y eliminar cualquier nodo del árbol
- Registrar sesiones de cualquier práctica
- Gestionar transmisiones, votos, maestros, yidams, eventos, retiros
- Ver todos los datos sin filtros de nivel de acceso
- En el futuro: gestionar otros usuarios

---

## EL SISTEMA DE LOGIN

### ¿Cómo funciona?

1. El usuario abre la app en el navegador
2. Ve la pantalla de login — introduce email y password
3. El frontend envía esos datos al backend (`api/auth/login.php`)
4. El backend comprueba en la base de datos si el email existe y si la password es correcta
5. Si todo está bien, el backend genera un **token de sesión** (una cadena larga y única)
6. Ese token se guarda en la tabla `Sesiones_Auth` de la base de datos
7. El frontend guarda ese token en `localStorage`
8. En cada petición posterior, el frontend envía ese token en la cabecera HTTP
9. El backend verifica el token antes de responder

### ¿Qué es el token?
Es una cadena de texto larga y aleatoria, por ejemplo:
`a8f3d9e2b1c4f7a0e5d8c3b6a9f2e5d8c1b4a7f0e3d6c9b2a5f8e1d4c7b0a3f6`

Nadie puede adivinarlo. Caduca después de 30 días o cuando el usuario hace logout.

### Seguridad de las contraseñas
Las contraseñas **nunca** se guardan en texto plano en la base de datos.
Se guardan como un **hash bcrypt** — una cadena irreversible.
Por ejemplo, la contraseña `[REDACTED]` se guarda como algo como:
`$2y$12$LK9mQ3vX7nR2pT8wY4kE5eHjF6gN1oP0qS9rU2tV5xW8yZ3aB7cD`

---

## LA BASE DE DATOS — TABLAS PRINCIPALES

### Usuarios
Guarda todos los usuarios del sistema.
Campos importantes: uuid, alias_publico, email, password_hash, es_superusuario, estado

### Sesiones_Auth
Guarda los tokens de sesión activos.
Cuando haces login se crea un registro. Cuando haces logout se desactiva.

### Nodos
Es el árbol de prácticas. Cada nodo es una fila.
Un nodo puede ser: escuela, linaje, ciclo, práctica, o nodo genérico.
Los nodos se relacionan entre sí con el campo `parent_id`.

Ejemplo del árbol en la base de datos:
```
id=1  parent_id=NULL  nombre="Nyingma"        tipo="school"
id=2  parent_id=1     nombre="Kama"           tipo="lineage"
id=3  parent_id=2     nombre="Dzogchen"       tipo="cycle"
id=4  parent_id=3     nombre="Trekchö"        tipo="practice"
```

### Sesiones_Practica
Cada vez que registras una sesión de meditación, se guarda aquí.
Campos: usuario_id, nodo_id, fecha, cantidad, duracion_min, modo, calidad, notas

### Transmisiones
Registro de wang (empoderamiento), lung (transmisión oral) y tri (instrucción).
Vinculadas a un nodo de práctica y a un maestro.

### Votos_Usuario
Registro de votos: refugio, bodhisattva, pratimoksha, samaya tántrico.

### Maestros
Catálogo personal de maestros vinculados a transmisiones y eventos.

### Yidams
Catálogo de yidams (deidades de práctica).

### Eventos
Registro de enseñanzas, wang, lung, retiros, tsok, drubchen.

### Retiros
Registro de retiros personales con totales acumulados.

### Afiliaciones
Registro de afiliaciones a centros y linajes.

---

## EL FLUJO DE TRABAJO — DÍA A DÍA

### Para desarrollar:
1. Abres IntelliJ IDEA con la carpeta del proyecto
2. Editas los ficheros que necesites
3. Pruebas en el navegador (puedes usar un servidor local)
4. Cuando estás satisfecho, haces commit con GitHub Desktop
5. Subes a IONOS con CyberDuck

### Para usar la app:
1. Abres tu dominio en Safari del iPhone
2. Introduces email y password
3. Estás dentro — árbol, sesiones, dharma, estadísticas
4. Puedes añadirla a la pantalla de inicio desde Safari

---

## CÓMO SUBIR EL PROYECTO A IONOS

### Primera vez:
1. Abre phpMyAdmin en el panel de IONOS
2. Selecciona la base de datos `TU_BASE_DE_DATOS_IONOS`
3. Importa el fichero `dikitracker.sql` — crea todas las tablas y el superusuario
4. Abre CyberDuck y conecta con SFTP a IONOS
5. Sube todos los ficheros a la carpeta raíz de tu dominio (`/public_html` o equivalente)
6. Abre tu dominio en el navegador — debería aparecer la pantalla de login

### Actualizaciones:
1. Editas en IntelliJ
2. Commit en GitHub Desktop
3. En CyberDuck subes solo los ficheros modificados

---

## FICHEROS QUE NUNCA DEBEN SUBIRSE A GITHUB

El fichero `api/config.php` contiene las credenciales de la base de datos.
**Nunca debe estar en GitHub** — es información privada y secreta.

Para evitarlo, el fichero `.gitignore` debe contener:
```
api/config.php
.idea/
*.iml
```

---

## MULTIDIOMA — CÓMO FUNCIONA

La app soporta múltiples idiomas. Los idiomas disponibles son:
- Español (es) — por defecto
- English (en)
- Polski (pl)
- Tibetano (bo)
- Sánscrito (sa)

El idioma se guarda en el perfil del usuario (`idioma_pref_id` en la tabla Usuarios).
Los textos de la interfaz se guardan en un objeto JavaScript `I18N` en el frontend.
Cuando el usuario cambia de idioma, la interfaz se recarga con los nuevos textos.

---

## NIVELES DE ACCESO

El esquema MySQL define 6 niveles de acceso para el contenido:

| Nivel | Clave | Descripción |
|-------|-------|-------------|
| 0 | public | Visible para todos |
| 10 | registered | Requiere estar registrado |
| 20 | affiliated | Requiere afiliación a centro o linaje |
| 40 | transmitted | Requiere wang, lung o tri |
| 60 | restricted | Restringido por samaya |
| 100 | secret | Secreto — no se muestra en texto plano |

El superusuario Choying ignora todos estos niveles y ve todo.

---

## GLOSARIO TÉCNICO — PARA ENTENDER EL CÓDIGO

| Término | Qué significa |
|---------|---------------|
| API REST | Sistema de comunicación entre frontend y backend mediante URLs y JSON |
| JSON | Formato de texto para intercambiar datos. Ejemplo: `{"nombre":"Choying","email":"superadmin@example.com"}` |
| Token | Clave secreta temporal que identifica una sesión activa |
| Hash | Versión cifrada e irreversible de una contraseña |
| PWA | Progressive Web App — web que se comporta como app nativa |
| Service Worker | Fichero JS que intercepta peticiones de red y permite funcionar offline |
| localStorage | Almacenamiento local del navegador — guarda el token de sesión |
| CORS | Política de seguridad que controla qué dominios pueden llamar a la API |
| .htaccess | Fichero de configuración de Apache — controla redirecciones y cabeceras |
| PDO | Extensión de PHP para conectar con bases de datos de forma segura |
| bcrypt | Algoritmo de cifrado de contraseñas — el más seguro para este uso |
| uuid | Identificador único universal — una cadena como `550e8400-e29b-41d4-a716-446655440000` |

---

## RESUMEN DE BLOQUES DE CONSTRUCCIÓN

El proyecto se construye en estos bloques en orden:

| Bloque | Contenido |
|--------|-----------|
| SQL | Esquema completo de la base de datos + superusuario Choying |
| config.php | Conexión a la base de datos de IONOS |
| .htaccess | Configuración de Apache para la API |
| auth/ | Login, logout, registro, recuperación de password |
| nodes/ | CRUD completo del árbol de prácticas |
| sessions/ | CRUD de sesiones de práctica |
| transmissions/ | CRUD de transmisiones wang/lung/tri |
| votos/ | CRUD de votos personales |
| maestros/ | CRUD de maestros |
| yidams/ | CRUD de yidams |
| eventos/ | CRUD de eventos |
| retiros/ | CRUD de retiros |
| afiliaciones/ | CRUD de afiliaciones |
| index.html | Frontend completo — toda la interfaz de usuario |
| manifest.json | Configuración PWA |
| sw.js | Service Worker |

---

*Documento generado para el proyecto NGAKKHOR — Vajrayana Superapp*
*Base de datos: TU_BASE_DE_DATOS_IONOS en IONOS Hosting Plus*
