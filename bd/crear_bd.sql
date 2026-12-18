USE paradas;

CREATE TABLE IF NOT EXISTS paradas (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    id_parada     INT UNSIGNED NOT NULL UNIQUE,
    denominacion  VARCHAR(100) NOT NULL,
    numportal     VARCHAR(30)  NULL,
    lineas        VARCHAR(150) NULL,
    url_llegadas  VARCHAR(255) NULL,
    latitud       DOUBLE       NOT NULL,
    longitud      DOUBLE       NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
