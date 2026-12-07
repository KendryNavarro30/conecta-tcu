<?php

require_once __DIR__ . "/../config/conexion.php";

// Obtener la información de la universidad
function obtenerUniversidad($idUsuario) {

    $conexion = conectar();

    $consulta = "SELECT
                u.*,
                us.correo
             FROM UNIVERSIDAD u
             INNER JOIN USUARIO us
                ON u.id_usuario = us.id_usuario
             WHERE u.id_usuario = ?
             LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idUsuario
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $universidad = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $universidad;
}

// Consultar los proyectos aprobados por la universidad
function listarProyectosAprobados($idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    sa.id_solicitud,
                    a.id_asignacion,
                    p.id_proyecto,
                    p.titulo AS proyecto,
                    e.nombre,
                    e.apellidos,
                    e.carrera,
                    o.nombre AS organizacion,
                    u.nombre AS universidad,
                    sa.horas_estimadas,
                    sa.estado AS estado_solicitud,
                    a.estado AS estado_asignacion,
                    a.fecha_asignacion
                 FROM SOLICITUD_APROBACION sa
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN ORGANIZACION o
                    ON p.id_organizacion = o.id_organizacion
                 INNER JOIN UNIVERSIDAD u
                    ON sa.id_universidad = u.id_universidad
                 LEFT JOIN ASIGNACION a
                    ON sa.id_solicitud = a.id_solicitud
                 WHERE sa.id_universidad = ?
                 AND sa.estado = 'APROBADA'
                 ORDER BY sa.fecha_respuesta DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idUniversidad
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

// Consultar el detalle de un proyecto aprobado
function obtenerProyectoAprobado($idSolicitud, $idUniversidad) {


    $conexion = conectar();

    $consulta = "SELECT
                    sa.id_solicitud,
                    p.titulo AS proyecto,
                    p.descripcion_necesidad,
                    e.nombre,
                    e.apellidos,
                    e.carrera,
                    o.nombre AS organizacion,
                    u.nombre AS universidad,
                    sa.actividades_propuestas,
                    sa.horas_estimadas,
                    sa.estado AS estado_solicitud,
                    sa.motivo_respuesta,
                    a.estado AS estado_asignacion,
                    a.fecha_inicio
                 FROM SOLICITUD_APROBACION sa
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN ORGANIZACION o
                    ON p.id_organizacion = o.id_organizacion
                 INNER JOIN UNIVERSIDAD u
                    ON sa.id_universidad = u.id_universidad
                 LEFT JOIN ASIGNACION a
                    ON sa.id_solicitud = a.id_solicitud
                 WHERE sa.id_solicitud = ?
                 AND sa.id_universidad = ?
                 AND sa.estado = 'APROBADA'
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idSolicitud,
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $proyecto = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $proyecto;
}

// Consultar las solicitudes de la universidad
function listarSolicitudesUniversidad($idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    sa.id_solicitud,
                    e.nombre,
                    e.apellidos,
                    p.titulo AS proyecto,
                    sa.fecha_envio,
                    sa.estado
                 FROM SOLICITUD_APROBACION sa
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 WHERE sa.id_universidad = ?
                 ORDER BY sa.fecha_envio DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $solicitudes = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $solicitudes;
}

// Consultar el detalle de una solicitud de la universidad
function obtenerSolicitudUniversidad($idSolicitud, $idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    sa.id_solicitud,
                    sa.fecha_envio,
                    sa.estado,
                    sa.actividades_propuestas,
                    sa.horas_estimadas,
                    sa.motivo_respuesta,
                    e.nombre,
                    e.apellidos,
                    e.carrera,
                    p.titulo AS proyecto,
                    p.descripcion_necesidad,
                    o.nombre AS organizacion,
                    u.nombre AS universidad
                 FROM SOLICITUD_APROBACION sa
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ORGANIZACION o
                    ON p.id_organizacion = o.id_organizacion
                 INNER JOIN UNIVERSIDAD u
                    ON sa.id_universidad = u.id_universidad
                 WHERE sa.id_solicitud = ?
                 AND sa.id_universidad = ?
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idSolicitud,
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $solicitud = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $solicitud;
}

// Registrar la decisión de la universidad
function actualizarEstadoSolicitud(
    $idSolicitud,
    $idUniversidad,
    $estado,
    $observacion
) {

    if (!in_array($estado, ["APROBADA", "RECHAZADA"], true)) {
        return false;
    }

    $conexion = conectar();

    mysqli_begin_transaction($conexion);

    try {

        $consulta = "UPDATE SOLICITUD_APROBACION
                     SET estado = ?,
                         motivo_respuesta = ?,
                         fecha_respuesta = NOW()
                     WHERE id_solicitud = ?
                     AND id_universidad = ?
                     AND estado = 'PENDIENTE'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ssii",
            $estado,
            $observacion,
            $idSolicitud,
            $idUniversidad
        );

        mysqli_stmt_execute($sentencia);

        $filasAfectadas = mysqli_stmt_affected_rows($sentencia);

        mysqli_stmt_close($sentencia);

        if ($filasAfectadas !== 1) {

            mysqli_rollback($conexion);
            mysqli_close($conexion);

            return false;
        }

        // Crear la asignación si la solicitud fue aprobada
        if ($estado === "APROBADA") {

            $consulta = "INSERT INTO ASIGNACION (
                            id_solicitud,
                            fecha_inicio,
                            estado
                         )
                         VALUES (?, CURDATE(), 'EN_CURSO')";

            $sentencia = mysqli_prepare($conexion, $consulta);

            mysqli_stmt_bind_param(
                $sentencia,
                "i",
                $idSolicitud
            );

            mysqli_stmt_execute($sentencia);

            mysqli_stmt_close($sentencia);
        }

        mysqli_commit($conexion);

        mysqli_close($conexion);

        return true;

    } catch (mysqli_sql_exception $error) {

        mysqli_rollback($conexion);

        mysqli_close($conexion);

        throw $error;
    }
}

// Actualizar los datos del perfil de la universidad
function actualizarPerfilUniversidad(
    $idUsuario,
    $nombre,
    $encargado,
    $correo,
    $telefono,
    $direccion
) {

    $conexion = conectar();

    mysqli_begin_transaction($conexion);

    try {

        $consulta = "UPDATE UNIVERSIDAD
                     SET nombre = ?,
                         persona_encargada = ?,
                         telefono = ?,
                         direccion = ?
                     WHERE id_usuario = ?";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ssssi",
            $nombre,
            $encargado,
            $telefono,
            $direccion,
            $idUsuario
        );

        mysqli_stmt_execute($sentencia);

        mysqli_stmt_close($sentencia);

        $consulta = "UPDATE USUARIO
                     SET correo = ?
                     WHERE id_usuario = ?";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "si",
            $correo,
            $idUsuario
        );

        mysqli_stmt_execute($sentencia);

        mysqli_stmt_close($sentencia);

        mysqli_commit($conexion);

        return true;

    } catch (Throwable $error) {

        mysqli_rollback($conexion);

        throw $error;

    } finally {

        mysqli_close($conexion);
    }
}

// Consultar los documentos adjuntos de una solicitud
function listarDocumentosSolicitud($idSolicitud, $idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    d.id_documento,
                    d.nombre_archivo,
                    d.tipo_archivo,
                    d.fecha_subida
                 FROM DOCUMENTO_SOLICITUD d
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON d.id_solicitud = sa.id_solicitud
                 WHERE d.id_solicitud = ?
                 AND sa.id_universidad = ?
                 ORDER BY d.fecha_subida DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idSolicitud,
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $documentos = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $documentos;
}

// Consultar los avances de un proyecto aprobado
function listarAvancesUniversidad($idSolicitud, $idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    av.id_avance,
                    av.titulo,
                    av.descripcion,
                    av.horas,
                    av.nombre_archivo,
                    av.fecha_registro
                 FROM AVANCE av
                 INNER JOIN ASIGNACION a
                    ON av.id_asignacion = a.id_asignacion
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 WHERE sa.id_solicitud = ?
                 AND sa.id_universidad = ?
                 AND sa.estado = 'APROBADA'
                 ORDER BY av.fecha_registro DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idSolicitud,
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $avances = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $avances;
}

// Consultar la entrega final de un proyecto aprobado
function obtenerEntregaFinalUniversidad($idSolicitud, $idUniversidad) {

    $conexion = conectar();

    $consulta = "SELECT
                    ef.id_entrega,
                    ef.descripcion_resultados,
                    ef.nombre_archivo,
                    ef.fecha_entrega,
                    ef.estado_revision_org,
                    ef.estado_revision_uni,
                    ef.observacion_org,
                    ef.observacion_uni,
                    ef.fecha_revision_org,
                    ef.fecha_revision_uni
                FROM ENTREGA_FINAL ef
                INNER JOIN ASIGNACION a
                    ON ef.id_asignacion = a.id_asignacion
                INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                WHERE sa.id_solicitud = ?
                AND sa.id_universidad = ?
                AND sa.estado = 'APROBADA'
                LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idSolicitud,
        $idUniversidad
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $entrega = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $entrega;
}

// Registrar la revisión universitaria de la entrega final
function revisarEntregaFinalUniversidad(
    $idEntrega,
    $idUniversidad,
    $estado,
    $observacion
) {

    if (!in_array($estado, ["APROBADO", "RECHAZADO"], true)) {
        return false;
    }

    $conexion = conectar();

    mysqli_begin_transaction($conexion);

    try {

        $consulta = "UPDATE ENTREGA_FINAL ef
                    INNER JOIN ASIGNACION a
                        ON ef.id_asignacion = a.id_asignacion
                    INNER JOIN SOLICITUD_APROBACION sa
                        ON a.id_solicitud = sa.id_solicitud
                    SET ef.estado_revision_uni = ?,
                        ef.observacion_uni = ?,
                        ef.fecha_revision_uni = NOW()
                    WHERE ef.id_entrega = ?
                    AND sa.id_universidad = ?
                    AND sa.estado = 'APROBADA'
                    AND a.estado = 'EN_REVISION'
                    AND ef.estado_revision_uni = 'PENDIENTE'
                    AND ef.estado_revision_org <> 'RECHAZADO'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ssii",
            $estado,
            $observacion,
            $idEntrega,
            $idUniversidad
        );

        mysqli_stmt_execute($sentencia);

        $filas = mysqli_stmt_affected_rows($sentencia);

        mysqli_stmt_close($sentencia);

        if ($filas != 1) {

            mysqli_rollback($conexion);
            mysqli_close($conexion);

            return false;
        }

        // Finalizar cuando ambas partes aprueben
        $consulta = "UPDATE ASIGNACION a
                    INNER JOIN ENTREGA_FINAL ef
                        ON a.id_asignacion = ef.id_asignacion
                    INNER JOIN SOLICITUD_APROBACION sa
                        ON a.id_solicitud = sa.id_solicitud
                    SET a.estado = 'FINALIZADO',
                        a.fecha_fin_real = CURDATE()
                    WHERE ef.id_entrega = ?
                    AND sa.id_universidad = ?
                    AND a.estado = 'EN_REVISION'
                    AND ef.estado_revision_org = 'APROBADO'
                    AND ef.estado_revision_uni = 'APROBADO'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ii",
            $idEntrega,
            $idUniversidad
        );

        mysqli_stmt_execute($sentencia);

        mysqli_stmt_close($sentencia);

        mysqli_commit($conexion);
        mysqli_close($conexion);

        return true;

    } catch (mysqli_sql_exception $error) {

        mysqli_rollback($conexion);
        mysqli_close($conexion);

        throw $error;
    }
}