# DikiTracker en el VPS

Objetivo: mover DikiTracker desde IONOS Hosting Plus al VPS compartido sin perder ni un solo dato, publicandolo en `https://paanomads.com/dikitracker/`.

## Estado actual

- frontend PWA hoy servido bajo `https://www.ngakkhor.com/dikitracker/`
- backend PHP/MySQL hoy alojado en IONOS
- base de datos viva con meses de trabajo que hay que migrar integra
- `PAANOMADS` ya ocupa `https://paanomads.com` con WordPress en la raiz

## Arquitectura objetivo

- stack aislado en el VPS: `/opt/dikitracker`
- proxy publico compartido: `/opt/edge-proxy`
- ruta publica final: `https://paanomads.com/dikitracker/`
- contenedor web: `dikitracker-web`
- contenedor DB: `dikitracker-db` con `mysql:8.4`
- datos persistentes MySQL en `/opt/dikitracker/mysql`
- integracion en `PAANOMADS` solo mediante una ruta reservada en Caddy

## Principio de seguridad

No se borra nada en IONOS al principio.
La migracion se hace con:

1. copia inicial completa
2. despliegue privado en VPS
3. pruebas reales
4. dump final justo antes del corte
5. cambio productivo
6. cancelacion del hosting solo cuando todo este verificado

## Ficheros importantes

- stack: `Infra/compose.prod.yaml`
- proxy para integrar en `PAANOMADS`: `Infra/Caddyfile.dikitracker.example`
- variables: `.env.production`

## Preparacion en el VPS

1. Crear carpeta remota:

```bash
ssh vajraguru-vps "mkdir -p /opt/dikitracker"
```

2. Asegurar la red compartida:

```bash
ssh vajraguru-vps "docker network inspect shared-edge >/dev/null 2>&1 || docker network create shared-edge"
```

3. Copiar el proyecto y preparar `/opt/dikitracker/.env.production` a partir de `.env.production.example`.

4. Arrancar el stack:

```bash
docker compose --env-file .env.production -f Infra/compose.prod.yaml up -d --build
```

## Migracion de base de datos

La fuente buena es la base real de IONOS. `dikitracker.sql` no basta para el corte porque no contiene necesariamente todos los datos actuales.

### Opcion A — export directo con `mysqldump`

Si IONOS permite acceso remoto MySQL:

```bash
mysqldump \
  --single-transaction \
  --quick \
  --default-character-set=utf8mb4 \
  -h TU_HOST_MYSQL_IONOS \
  -P 3306 \
  -u TU_USUARIO_MYSQL_IONOS \
  -p \
  TU_BASE_DE_DATOS_IONOS > dumps/dikitracker-live.sql
```

### Opcion B — export desde phpMyAdmin de IONOS

1. Exportar la base completa en formato SQL.
2. Guardarla como `dumps/dikitracker-live.sql`.

### Importacion en el VPS

```bash
docker compose --env-file .env.production -f Infra/compose.prod.yaml exec -T dikitracker-db \
  mysql -u"${NGAKKHOR_DB_USER}" -p"${NGAKKHOR_DB_PASSWORD}" "${NGAKKHOR_DB_NAME}" \
  < dumps/dikitracker-live.sql
```

## Integracion en PAANOMADS

`PAANOMADS` ya tiene rutas especiales como `/nutrition/` y `/phpmyadmin/`.
DikiTracker se integrara igual:

- `redir /dikitracker /dikitracker/ 308`
- `handle_path /dikitracker/* { reverse_proxy dikitracker-web:80 }`

Esto debe ir antes del `handle` final de WordPress en el `Caddyfile` de `PAANOMADS`.

## Pruebas antes del corte

Como el destino publico sera `paanomads.com`, la comprobacion privada debe hacerse sobre esa ruta, no sobre `ngakkhor.com`.

Pruebas minimas:

- `https://paanomads.com/dikitracker/`
- login real
- lectura de nodos
- creacion y edicion de sesiones
- escritura real en la base nueva
- comprobacion de que WordPress sigue funcionando en `/`
- comprobacion de que `NUTRITION` sigue vivo en `/nutrition/`

## Corte final seguro

1. Anunciar una ventana corta sin uso de DikiTracker.
2. Sacar dump final fresco de IONOS.
3. Importarlo en `dikitracker-db`.
4. Publicar la ruta `/dikitracker/` en el `edge-caddy` del VPS.
5. Verificar login y escrituras en `paanomads.com/dikitracker/`.
6. Mantener IONOS vivo unos dias como red de seguridad.
7. Cancelar Hosting Plus solo cuando el VPS ya este verificado y respaldado.

## Despues del corte

- backup inmediato de la base ya migrada
- revision de logs de Apache/PHP y MySQL
- documentar credenciales y backups en la guia operativa del VPS
- si quieres, retirar mas tarde las referencias antiguas a `ngakkhor.com` que ya no se usen
