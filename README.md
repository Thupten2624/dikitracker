# DikiTracker

Aplicacion web/PWA de seguimiento de practicas y sesiones, preparada para vivir dentro de `https://paanomads.com/dikitracker/`.

## Estructura

- `index.html`, `manifest.json`, `sw.js`: frontend PWA
- `api/`: backend PHP
- `dikitracker.sql`: esquema historico de referencia
- `Infra/`: despliegue para VPS con Apache/PHP, MySQL 8 y Caddy
- `Docs/VPS-Migration.md`: runbook de migracion desde IONOS

## Objetivo de despliegue

- dominio publico: `paanomads.com`
- ruta publica: `/dikitracker/`
- API encapsulada: `/dikitracker/api/*`
- stack remoto recomendado: `/opt/dikitracker`
