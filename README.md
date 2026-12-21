# API de paradas de autobús EMT de València

API REST en PHP (sin frameworks) con los datos abiertos de las paradas de la EMT de València.
Funciona con 2 contenedores Docker: **web** (PHP 8.3 + Apache, puerto 8080) y **db** (MySQL 8.4).

## Cómo arrancarlo

```
docker compose up -d
```

La primera vez, importa las paradas abriendo http://localhost:8080/importar.php

## Endpoints

| Endpoint | Qué devuelve |
|---|---|
| `paradas.php` | Todas las paradas, de 50 en 50 (`?pagina=2&por_pagina=20`, máx. 200) |
| `paradas.php?parada=1044` | Una parada por su número |
| `paradas.php?linea=95` | Paradas de una línea |
| `paradas.php?nombre=colon` | Paradas cuyo nombre contiene un texto |
| `cercanas.php?lat=39.4699&lon=-0.3763&radio=300` | Paradas cercanas a un punto, por distancia (metros) |
| `lineas.php` | Líneas con su número de paradas |

## Fuente de los datos

Geoportal del Ayuntamiento de València (datos abiertos, capa de paradas de la EMT).
