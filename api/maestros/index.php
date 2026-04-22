<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Maestros',
    ['nombre', 'rol_id', 'linaje_principal_id', 'biografia'],
    function($b, $user) {
        if (empty($b['nombre'])) jsonError('El nombre es obligatorio');
        return [
            'nombre'             => trim($b['nombre']),
            'rol_id'             => $b['rol_id']              ?? null,
            'linaje_principal_id'=> $b['linaje_principal_id'] ?? null,
            'biografia'          => $b['biografia']           ?? null,
            'verificado'         => 0,
            'usuario_id'         => $user['id'],
        ];
    }
);
