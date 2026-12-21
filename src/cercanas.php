<?php
require 'conexion.php';

if (!isset($_GET['lat'], $_GET['lon']) || !is_numeric($_GET['lat']) || !is_numeric($_GET['lon'])) {
    responder(['error' => 'Debes indicar lat y lon numéricos. Ejemplo: ?lat=39.4699&lon=-0.3763'], 400);
}

$lat   = (float) $_GET['lat'];
$lon   = (float) $_GET['lon'];
$radio = isset($_GET['radio']) ? (int) $_GET['radio'] : 300;

if ($radio < 1 || $radio > 5000) {
    responder(['error' => 'El radio tiene que estar entre 1 y 5000 metros'], 400);
}

$sql = "SELECT *,
            ROUND(6371000 * ACOS(LEAST(1,
                COS(RADIANS(?)) * COS(RADIANS(latitud)) * COS(RADIANS(longitud) - RADIANS(?))
                + SIN(RADIANS(?)) * SIN(RADIANS(latitud))
            ))) AS distancia
        FROM paradas
        HAVING distancia <= ?
        ORDER BY distancia";

$stmt = $pdo->prepare($sql);
$stmt->execute([$lat, $lon, $lat, $radio]);
$paradas = $stmt->fetchAll();

responder([
    'total' => count($paradas),
    'radio_m' => $radio,
    'paradas' => $paradas,
]);