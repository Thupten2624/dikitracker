<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../crud.php';

crudHandler(
    'Votos_Usuario',
    ['tipo', 'maestro_id', 'fecha', 'estado', 'notas'],
    function($b, $user) {
        return [
            'uuid'            => generateUUID(),
            'usuario_id'      => $user['id'],
            'tipo'            => $b['tipo']       ?? 'refugio',
            'maestro_id'      => $b['maestro_id'] ?? null,
            'fecha'           => $b['fecha']      ?? null,
            'estado'          => $b['estado']     ?? 'activo',
            'notas'           => $b['notas']      ?? null,
            'nivel_acceso_id' => 4,
        ];
    }
);
