<?php
require 'conexion.php';

if (isset($_GET['parada'])) {

    if (!ctype_digit($_GET['parada'])) {
        responder(['error' => 'El número de parada tiene que ser un número entero'], 400);
    }

    $stmt = $pdo->prepare('SELECT * FROM paradas WHERE id_parada = ?');
    $stmt->execute([$_GET['parada']]);
    $parada = $stmt->fetch();

    if (!$parada) {
        responder(['error' => 'Parada no encontrada'], 404);
    }

    responder($parada);
}

$sql    = 'SELECT * FROM paradas WHERE 1=1';
$params = [];

if (!empty($_GET['linea'])) {
    $sql     .= ' AND FIND_IN_SET(?, lineas)';
    $params[] = $_GET['linea'];
}

if (!empty($_GET['nombre'])) {
    $sql     .= ' AND denominacion LIKE ?';
    $params[] = '%' . $_GET['nombre'] . '%';
}

$pagina     = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
$por_pagina = isset($_GET['por_pagina']) ? (int) $_GET['por_pagina'] : 50;

if ($pagina < 1 || $por_pagina < 1 || $por_pagina > 200) {
    responder(['error' => 'pagina tiene que ser 1 o más, y por_pagina entre 1 y 200'], 400);
}

$stmt = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*)', $sql));
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();

$total_paginas = (int) ceil($total / $por_pagina);
$offset = ($pagina - 1) * $por_pagina;

$sql .= " ORDER BY id_parada LIMIT $por_pagina OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$paradas = $stmt->fetchAll();

responder([
    'total'         => $total,
    'pagina'        => $pagina,
    'por_pagina'    => $por_pagina,
    'total_paginas' => $total_paginas,
    'paradas'       => $paradas,
]);