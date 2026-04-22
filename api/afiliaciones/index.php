<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Afiliaciones',
    ['centro', 'linaje', 'rol', 'desde', 'hasta', 'estado'],
    function($b, $user) {
        return [
            'uuid'       => generateUUID(),
            'usuario_id' => $user['id'],
            'centro'     => trim($b['centro'] ?? ''),
            'linaje'     => trim($b['linaje'] ?? ''),
            'rol'        => $b['rol']    ?? 'member',
            'desde'      => $b['desde'] ?? null,
            'hasta'      => $b['hasta'] ?? null,
            'estado'     => $b['estado'] ?? 'activa',
        ];
    }
);
