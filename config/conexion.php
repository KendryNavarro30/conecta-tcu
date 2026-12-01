<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar() {
    $servidor = "127.0.0.1";
    $usuario = "root";
    $clave = "";
    $base_datos = "conecta_tcu";
    $puerto = 3306;

    $conexion = mysqli_connect(
        $servidor,
        $usuario,
        $clave,
        $base_datos,
        $puerto
    );

    mysqli_set_charset($conexion, "utf8mb4");

    return $conexion;
}