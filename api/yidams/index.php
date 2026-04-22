<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Yidams',
    ['nombre', 'categoria', 'escuela', 'descripcion'],
    function($b, $user) {
        if (empty($b['nombre'])) jsonError('El nombre es obligatorio');
        return [
            'uuid'            => generateUUID(),
            'usuario_id'      => $user['id'],
            'nombre'          => trim($b['nombre']),
            'categoria'       => $b['categoria']   ?? null,
            'escuela'         => $b['escuela']      ?? null,
            'descripcion'     => $b['descripcion']  ?? null,
            'nivel_acceso_id' => 1,
        ];
    }
);
