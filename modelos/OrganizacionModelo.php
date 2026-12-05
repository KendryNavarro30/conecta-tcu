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

function listarProyectos($idOrganizacion) {

    $conexion = conectar();

    $consulta = "SELECT p.*,
                    (
                        SELECT COUNT(*)
                        FROM POSTULACION po
                        WHERE po.id_proyecto = p.id_proyecto
                    ) AS total_postulaciones,
                    (
                        SELECT COUNT(*)
                        FROM POSTULACION po
                        WHERE po.id_proyecto = p.id_proyecto
                        AND po.estado = 'ACEPTADA'
                    ) AS cupos_ocupados
                 FROM PROYECTO p
                 WHERE p.id_organizacion = ?
                 ORDER BY p.fecha_publicacion DESC,
                          p.id_proyecto DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $proyectos = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $proyectos;
}

function obtenerProyecto(
    $idProyecto,
    $idOrganizacion
) {

    $conexion = conectar();

    $consulta = "SELECT *
                 FROM PROYECTO
                 WHERE id_proyecto = ?
                 AND id_organizacion = ?
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idProyecto,
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $proyecto = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $proyecto;
}

function actualizarProyecto(
    $idProyecto,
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

    $consulta = "UPDATE PROYECTO
                 SET titulo = ?,
                     descripcion_necesidad = ?,
                     area = ?,
                     modalidad = ?,
                     ubicacion = ?,
                     cupos = ?,
                     requisitos = ?,
                     actividades_propuestas = ?
                 WHERE id_proyecto = ?
                 AND id_organizacion = ?
                 AND estado = 'PUBLICADO'
                 AND ? >= (
                     SELECT COUNT(*)
                     FROM POSTULACION
                     WHERE POSTULACION.id_proyecto = PROYECTO.id_proyecto
                     AND estado = 'ACEPTADA'
                 )";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "sssssissiii",
        $titulo,
        $descripcion,
        $area,
        $modalidad,
        $ubicacion,
        $cupos,
        $requisitos,
        $actividades,
        $idProyecto,
        $idOrganizacion,
        $cupos
    );

    mysqli_stmt_execute($sentencia);

    $filasAfectadas = mysqli_stmt_affected_rows($sentencia);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $filasAfectadas;
}

function cerrarProyecto(
    $idProyecto,
    $idOrganizacion
) {

    $conexion = conectar();

    $consulta = "UPDATE PROYECTO
                 SET estado = 'CERRADO'
                 WHERE id_proyecto = ?
                 AND id_organizacion = ?
                 AND estado = 'PUBLICADO'";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idProyecto,
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $filasAfectadas = mysqli_stmt_affected_rows($sentencia);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $filasAfectadas > 0;
}