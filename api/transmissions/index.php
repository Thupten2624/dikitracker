<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Transmisiones',
    ['nodo_id', 'tipo', 'maestro_id', 'fecha', 'lugar', 'verificada', 'notas'],
    function($b, $user) {
        return [
            'uuid'             => generateUUID(),
            'usuario_id'       => $user['id'],
            'nodo_id'          => $b['nodo_id']    ?? null,
            'tipo'             => $b['tipo']        ?? 'wang',
            'maestro_id'       => $b['maestro_id']  ?? null,
            'fecha'            => $b['fecha']       ?? null,
            'lugar'            => $b['lugar']       ?? null,
            'verificada'       => $b['verificada']  ?? 0,
            'notas'            => $b['notas']       ?? null,
            'nivel_acceso_id'  => 4,
        ];
    }
);
