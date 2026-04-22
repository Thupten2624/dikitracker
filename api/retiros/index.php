<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Retiros',
    ['nombre', 'nodo_id', 'maestro_id', 'tipo', 'inicio', 'fin', 'total', 'notas'],
    function($b, $user) {
        if (empty($b['nombre'])) jsonError('El nombre es obligatorio');
        return [
            'uuid'       => generateUUID(),
            'usuario_id' => $user['id'],
            'nombre'     => trim($b['nombre']),
            'nodo_id'    => $b['nodo_id']    ?? null,
            'maestro_id' => $b['maestro_id'] ?? null,
            'tipo'       => $b['tipo']       ?? null,
            'inicio'     => $b['inicio']     ?? null,
            'fin'        => $b['fin']        ?? null,
            'total'      => (int)($b['total'] ?? 0),
            'notas'      => $b['notas']      ?? null,
        ];
    }
);
