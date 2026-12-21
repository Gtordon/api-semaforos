<?php
require 'conexion.php';

$parametros = http_build_query([
    'where' => '1=1',
    'outFields' => '*',
    'outSR' => '4326',
    'f' => 'geojson',
]);

$url = 'https://geoportal.valencia.es/server/rest/services/OPENDATA/Trafico/MapServer/226/query?' . $parametros;

$json = @file_get_contents($url);
if($json === false){
    responder(['error' => 'No ha sido posible descargar los datos del ayuntamiento'], 502);
}
$datos = json_decode($json, true);

if(!isset($datos['features'])){
    responder(['error' => 'La respuesta del ayuntamiento no tiene el formato esperado'], 502);
}

$sql = "INSERT INTO paradas
            (id_parada, denominacion, numportal, lineas, url_llegadas, latitud, longitud)
        VALUES
            (:id_parada, :denominacion, :numportal, :lineas, :url_llegadas, :latitud, :longitud)
        AS nueva
        ON DUPLICATE KEY UPDATE
            denominacion = nueva.denominacion,
            numportal    = nueva.numportal,
            lineas       = nueva.lineas,
            url_llegadas = nueva.url_llegadas,
            latitud      = nueva.latitud,
            longitud     = nueva.longitud";

$stmt = $pdo->prepare($sql);

$importadas = 0;

$pdo->beginTransaction();

foreach ($datos['features'] as $feature) {

    if (empty($feature['geometry'])) {
        continue;
    }

    $p      = $feature['properties'];
    $coords = $feature['geometry']['coordinates'];

    $stmt->execute([
        ':id_parada'    => $p['id_parada'],
        ':denominacion' => trim($p['denominacion']),
        ':numportal'    => $p['numportal'],
        ':lineas'       => $p['lineas'],
        ':url_llegadas' => $p['proximas_llegadas'],
        ':latitud'      => $coords[1],
        ':longitud'     => $coords[0],
    ]);

    $importadas++;
}

$pdo->commit();

responder([
    'mensaje' => 'Paradas importadas correctamente',
    'importadas' => $importadas,
]);