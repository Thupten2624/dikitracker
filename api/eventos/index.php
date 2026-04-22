<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Eventos',
    ['titulo', 'tipo', 'maestro_id', 'inicio', 'fin', 'lugar', 'descripcion'],
    function($b, $user) {
        if (empty($b['titulo'])) jsonError('El título es obligatorio');
        return [
            'uuid'            => generateUUID(),
            'usuario_id'      => $user['id'],
            'titulo'          => trim($b['titulo']),
            'tipo'            => $b['tipo']       ?? 'teaching',
            'maestro_id'      => $b['maestro_id'] ?? null,
            'inicio'          => $b['inicio']     ?? null,
            'fin'             => $b['fin']         ?? null,
            'lugar'           => $b['lugar']       ?? null,
            'descripcion'     => $b['descripcion'] ?? null,
            'nivel_acceso_id' => 2,
        ];
    }
);
