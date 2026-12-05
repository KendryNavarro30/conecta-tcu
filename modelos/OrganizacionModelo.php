<?php

require_once __DIR__ . "/../config/conexion.php";

function obtenerOrganizacion($idUsuario) {

    $conexion = conectar();

    $consulta = "SELECT *
                 FROM ORGANIZACION
                 WHERE id_usuario = ?
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idUsuario
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $organizacion = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $organizacion;
}

function actualizarOrganizacion(
    $idUsuario,
    $nombre,
    $tipo,
    $encargado,
    $correo,
    $telefono,
    $ubicacion,
    $descripcion
) {

    $conexion = conectar();

    $consulta = "UPDATE ORGANIZACION
                 SET nombre = ?,
                     tipo = ?,
                     persona_encargada = ?,
                     correo_contacto = ?,
                     telefono = ?,
                     ubicacion = ?,
                     descripcion = ?
                 WHERE id_usuario = ?";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "sssssssi",
        $nombre,
        $tipo,
        $encargado,
        $correo,
        $telefono,
        $ubicacion,
        $descripcion,
        $idUsuario
    );

    $resultado = mysqli_stmt_execute($sentencia);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $resultado;
}

function publicarProyecto(
    $idOrganizacion,
    $titulo,
    $descripcion,
    $area,
    $modalidad,
    $ubicacion,
    $cupos,
    $requisitos,
    $actividades
) {

    $conexion = conectar();

    $consulta = "INSERT INTO PROYECTO (
                    id_organizacion,
                    titulo,
                    descripcion_necesidad,
                    area,
                    modalidad,
                    ubicacion,
                    cupos,
                    requisitos,
                    actividades_propuestas
                 ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "isssssiss",
        $idOrganizacion,
        $titulo,
        $descripcion,
        $area,
        $modalidad,
        $ubicacion,
        $cupos,
        $requisitos,
        $actividades
    );

    mysqli_stmt_execute($sentencia);

    $idProyecto = mysqli_insert_id($conexion);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $idProyecto;
}