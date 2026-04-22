<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') jsonError('Método no permitido', 405);

$user = requireAuth();

jsonOk([
    'id'              => $user['id'],
    'uuid'            => $user['uuid'],
    'alias'           => $user['alias_publico'],
    'nombre_real'     => $user['nombre_real'],
    'email'           => $user['email'],
    'es_superusuario' => (bool)$user['es_superusuario'],
    'estado'          => $user['estado'],
    'idioma'          => $user['idioma_pref_id'],
    'ultimo_login'    => $user['ultimo_login'],
    'fecha_creacion'  => $user['fecha_creacion'],
]);
