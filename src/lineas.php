<?php
require 'conexion.php';

$stmt = $pdo->query('SELECT lineas FROM paradas WHERE lineas IS NOT NULL');
$filas = $stmt->fetchALL();

$contador = [];

foreach($filas as $fila){
    $lineas = explode(',', $fila['lineas']);

    foreach($lineas as $linea){
        $linea = trim($linea);
        if($linea === '' ) continue;

        if(!isset($contador[$linea])){
            $contador[$linea] = 0;
        }
        $contador[$linea]++;
    }
}

arsort($contador);

$resultado = [];
foreach($contador as $linea => $num){
    $resultado[] = ['linea' => (string) $linea, 'paradas' => $num];
}

responder([
    'total_lineas' => count($resultado),
    'lineas' => $resultado,
]);