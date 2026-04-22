# DikiTracker

Aplicacion web PHP para guardar palabras de Diki y notas asociadas, preparada para vivir en `https://paanomads.com/dikitracker/`.

## Lo importante

- app viva original descargada del hosting compartido de IONOS
- stack VPS preparado en `Infra/`
- base exportada localmente en `dumps/` y excluida de Git
- despliegue objetivo: `/opt/dikitracker`
- ruta publica objetivo: `/dikitracker/`

## Estructura

- `index.php`, `add_word.php`, `get_words.php`, `save_note.php`, etc.: aplicacion PHP real
- `db.php`: conexion MySQL basada en variables de entorno del VPS
- `css/`, `js/`, `versionesantiguas/`: activos y versiones historicas descargadas del hosting
- `Infra/`: Docker, Apache y snippet de Caddy para el VPS
- `Docs/VPS-Migration.md`: runbook de corte
