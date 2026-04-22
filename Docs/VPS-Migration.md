# DikiTracker en el VPS

Objetivo: mover la aplicacion real de `DikiTracker` desde IONOS Hosting Plus a `https://paanomads.com/dikitracker/` sin perder datos.

## Situacion ya verificada

- el codigo vivo del hosting se ha descargado por SFTP y ya esta en este repo
- el dump real de la base esta guardado localmente en `dumps/dikitracker-live-20260422.sql`
- el stack privado del VPS ya existe en `/opt/dikitracker`
- `dikitracker-db` ya arranca sano en el VPS
- `dikitracker-web` ya arranca en privado en el VPS
- el proxy publico todavia no apunta a `/dikitracker/`, asi que no hemos tocado produccion publica

## Arquitectura objetivo

- codigo remoto: `/opt/dikitracker`
- proxy publico compartido: `/opt/edge-proxy`
- ruta publica final: `https://paanomads.com/dikitracker/`
- contenedores:
  - `dikitracker-web`
  - `dikitracker-db`
- base MySQL persistente en `/opt/dikitracker/mysql`

## Ficheros clave

- app PHP real: raiz del repo
- conexion DB del VPS: `db.php`
- stack Docker: `Infra/compose.prod.yaml`
- snippet Caddy: `Infra/Caddyfile.dikitracker.example`
- dump real: `dumps/dikitracker-live-20260422.sql`

## Corte seguro

1. sincronizar el codigo correcto al VPS
2. importar `dumps/dikitracker-live-20260422.sql` en `dikitracker-db`
3. probar internamente en el VPS
4. publicar la ruta `/dikitracker/` en el `edge-caddy`
5. verificar que `paanomads.com/` sigue bien y que `DikiTracker` funciona en su ruta nueva
6. dejar IONOS vivo unos dias antes de cancelarlo

## Importacion de la base en el VPS

```bash
cd /opt/dikitracker/Infra
docker compose --env-file ../.env.production -f compose.prod.yaml exec -T dikitracker-db \
  mysql -u"${NGAKKHOR_DB_USER}" -p"${NGAKKHOR_DB_PASSWORD}" "${NGAKKHOR_DB_NAME}" \
  < ../dumps/dikitracker-live-20260422.sql
```

## Publicacion en PAANOMADS

Dentro de `paanomads.com { ... }`:

```caddy
redir /dikitracker /dikitracker/ 308

handle_path /dikitracker/* {
    reverse_proxy dikitracker-web:80
}
```

Ese bloque debe quedar antes del `handle` final que manda trafico a WordPress.
