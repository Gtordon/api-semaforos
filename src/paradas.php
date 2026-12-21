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

$sql .= ' ORDER BY id_parada';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$paradas = $stmt->fetchAll();

responder([
    'total'   => count($paradas),
    'paradas' => $paradas,
]);