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

// Consultar las postulaciones de la organización
function listarPostulaciones(
    $idOrganizacion,
    $idProyecto = 0
) {

    $conexion = conectar();

    $consulta = "SELECT
                    po.id_postulacion,
                    po.id_proyecto,
                    po.id_estudiante,
                    po.motivacion,
                    po.disponibilidad,
                    po.estado,
                    po.fecha_postulacion,
                    po.fecha_decision,
                    po.observacion_org,
                    p.titulo AS proyecto,
                    p.cupos,
                    p.estado AS estado_proyecto,
                    e.nombre,
                    e.apellidos,
                    e.carrera,
                    u.nombre AS universidad
                 FROM POSTULACION po
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN UNIVERSIDAD u
                    ON e.id_universidad = u.id_universidad
                 WHERE p.id_organizacion = ?
                 AND (? = 0 OR p.id_proyecto = ?)
                 ORDER BY
                    CASE
                        WHEN po.estado = 'PENDIENTE' THEN 0
                        ELSE 1
                    END,
                    po.fecha_postulacion DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "iii",
        $idOrganizacion,
        $idProyecto,
        $idProyecto
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $postulaciones = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $postulaciones;
}

// Consultar el detalle de una postulación
function obtenerPostulacion(
    $idPostulacion,
    $idOrganizacion
) {

    $conexion = conectar();

    $consulta = "SELECT
                    po.*,
                    p.titulo AS proyecto,
                    p.estado AS estado_proyecto,
                    p.cupos,
                    e.nombre,
                    e.apellidos,
                    e.carrera,
                    e.telefono,
                    e.habilidades,
                    us.correo,
                    u.nombre AS universidad,
                    (
                        SELECT COUNT(*)
                        FROM POSTULACION pa
                        WHERE pa.id_proyecto = p.id_proyecto
                        AND pa.estado = 'ACEPTADA'
                    ) AS cupos_ocupados
                 FROM POSTULACION po
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 INNER JOIN USUARIO us
                    ON e.id_usuario = us.id_usuario
                 INNER JOIN UNIVERSIDAD u
                    ON e.id_universidad = u.id_universidad
                 WHERE po.id_postulacion = ?
                 AND p.id_organizacion = ?
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idPostulacion,
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $postulacion = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $postulacion;
}

// Aceptar o rechazar una postulación
function actualizarEstadoPostulacion(
    $idPostulacion,
    $idOrganizacion,
    $estado,
    $observacion
) {

    if (!in_array($estado, ["ACEPTADA", "RECHAZADA"], true)) {

        return "ESTADO_INVALIDO";
    }

    $conexion = conectar();

    mysqli_begin_transaction($conexion);

    try {

        // Identificar el proyecto y bloquearlo temporalmente
        $consulta = "SELECT
                        p.id_proyecto,
                        p.cupos,
                        p.estado AS estado_proyecto
                     FROM PROYECTO p
                     WHERE p.id_organizacion = ?
                     AND p.id_proyecto = (
                         SELECT po.id_proyecto
                         FROM POSTULACION po
                         WHERE po.id_postulacion = ?
                     )
                     FOR UPDATE";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ii",
            $idOrganizacion,
            $idPostulacion
        );

        mysqli_stmt_execute($sentencia);

        $resultado = mysqli_stmt_get_result($sentencia);

        $proyecto = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($sentencia);

        if (!$proyecto) {

            mysqli_rollback($conexion);

            return "NO_ENCONTRADA";
        }

        $idProyecto = (int) $proyecto["id_proyecto"];

        // Consultar y bloquear la postulación
        $consulta = "SELECT estado
                     FROM POSTULACION
                     WHERE id_postulacion = ?
                     AND id_proyecto = ?
                     FOR UPDATE";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ii",
            $idPostulacion,
            $idProyecto
        );

        mysqli_stmt_execute($sentencia);

        $resultado = mysqli_stmt_get_result($sentencia);

        $postulacion = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($sentencia);

        if (!$postulacion) {

            mysqli_rollback($conexion);

            return "NO_ENCONTRADA";
        }

        // Verificar que la postulación esté pendiente
        if ($postulacion["estado"] !== "PENDIENTE") {

            mysqli_rollback($conexion);

            return "NO_PENDIENTE";
        }

        // Impedir decisiones en proyectos finalizados
        if ($proyecto["estado_proyecto"] === "FINALIZADO") {

            mysqli_rollback($conexion);

            return "PROYECTO_FINALIZADO";
        }

        // Comprobar los cupos antes de aceptar
if ($estado === "ACEPTADA") {

    $consulta = "SELECT id_postulacion
                 FROM POSTULACION
                 WHERE id_proyecto = ?
                 AND estado = 'ACEPTADA'
                 FOR UPDATE";

    $sentencia = mysqli_prepare(
        $conexion,
        $consulta
    );

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idProyecto
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result(
        $sentencia
    );

    $cuposOcupados = mysqli_num_rows($resultado);

    mysqli_stmt_close($sentencia);

    if ($cuposOcupados >= (int) $proyecto["cupos"]) {

        mysqli_rollback($conexion);

        return "SIN_CUPOS";
    }
}

        // Registrar la decisión de la organización
        $consulta = "UPDATE POSTULACION
                     SET estado = ?,
                         observacion_org = ?,
                         fecha_decision = NOW()
                     WHERE id_postulacion = ?
                     AND id_proyecto = ?
                     AND estado = 'PENDIENTE'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ssii",
            $estado,
            $observacion,
            $idPostulacion,
            $idProyecto
        );

        mysqli_stmt_execute($sentencia);

        $filasAfectadas = mysqli_stmt_affected_rows(
            $sentencia
        );

        mysqli_stmt_close($sentencia);

        if ($filasAfectadas !== 1) {

            mysqli_rollback($conexion);

            return "NO_ACTUALIZADA";
        }

        mysqli_commit($conexion);

        return "OK";

    } catch (Throwable $error) {

        mysqli_rollback($conexion);

        throw $error;

    } finally {

        mysqli_close($conexion);
    }
}

// Consultar los avances de los estudiantes
function listarAvances($idOrganizacion) {

    $conexion = conectar();

    $consulta = "SELECT
                    av.id_avance,
                    av.id_asignacion,
                    p.id_proyecto,
                    av.titulo,
                    av.descripcion,
                    av.horas,
                    av.fecha_registro,
                    av.nombre_archivo,
                    p.titulo AS proyecto,
                    e.nombre,
                    e.apellidos
                 FROM AVANCE av
                 INNER JOIN ASIGNACION a
                    ON av.id_asignacion = a.id_asignacion
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 WHERE p.id_organizacion = ?
                 ORDER BY av.fecha_registro DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idOrganizacion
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

// Obtener el archivo de evidencia de un avance
function obtenerEvidencia(
    $idAvance,
    $idOrganizacion
) {

    $conexion = conectar();

    $consulta = "SELECT
                    av.ruta_evidencia,
                    av.nombre_archivo,
                    av.tipo_archivo
                 FROM AVANCE av
                 INNER JOIN ASIGNACION a
                    ON av.id_asignacion = a.id_asignacion
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 WHERE av.id_avance = ?
                 AND p.id_organizacion = ?
                 AND av.ruta_evidencia IS NOT NULL
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idAvance,
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $evidencia = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $evidencia;
}

// Consultar las entregas finales de los estudiantes
function listarEntregasFinales($idOrganizacion) {

    $conexion = conectar();

    $consulta = "SELECT
                    ef.id_entrega,
                    ef.id_asignacion,
                    ef.descripcion_resultados,
                    ef.nombre_archivo,
                    ef.fecha_entrega,
                    ef.estado_revision_org,
                    ef.estado_revision_uni,
                    ef.observacion_org,
                    ef.fecha_revision_org,
                    p.titulo AS proyecto,
                    e.nombre,
                    e.apellidos
                 FROM ENTREGA_FINAL ef
                 INNER JOIN ASIGNACION a
                    ON ef.id_asignacion = a.id_asignacion
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 WHERE p.id_organizacion = ?
                 ORDER BY ef.fecha_entrega DESC";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "i",
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $entregas = mysqli_fetch_all(
        $resultado,
        MYSQLI_ASSOC
    );

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $entregas;
}

// Obtener el archivo de una entrega final
function obtenerArchivoEntrega(
    $idEntrega,
    $idOrganizacion
) {

    $conexion = conectar();

    $consulta = "SELECT
                    ef.ruta_archivo,
                    ef.nombre_archivo,
                    ef.tipo_archivo
                 FROM ENTREGA_FINAL ef
                 INNER JOIN ASIGNACION a
                    ON ef.id_asignacion = a.id_asignacion
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 WHERE ef.id_entrega = ?
                 AND p.id_organizacion = ?
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ii",
        $idEntrega,
        $idOrganizacion
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);

    $archivo = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $archivo;
}

// Registrar la revisión de una entrega final
function actualizarRevisionEntrega(
    $idEntrega,
    $idOrganizacion,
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
                     INNER JOIN POSTULACION po
                         ON sa.id_postulacion = po.id_postulacion
                     INNER JOIN PROYECTO p
                         ON po.id_proyecto = p.id_proyecto
                     SET ef.estado_revision_org = ?,
                         ef.observacion_org = ?,
                         ef.fecha_revision_org = NOW()
                     WHERE ef.id_entrega = ?
                     AND p.id_organizacion = ?
                     AND sa.estado = 'APROBADA'
                     AND a.estado = 'EN_REVISION'
                     AND ef.estado_revision_org = 'PENDIENTE'
                     AND ef.estado_revision_uni <> 'RECHAZADO'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param(
            $sentencia,
            "ssii",
            $estado,
            $observacion,
            $idEntrega,
            $idOrganizacion
        );

        mysqli_stmt_execute($sentencia);

        $filasAfectadas = mysqli_stmt_affected_rows($sentencia);

        mysqli_stmt_close($sentencia);

        if ($filasAfectadas !== 1) {
            mysqli_rollback($conexion);
            return false;
        }

        // Cerrar la asignación cuando ambas partes hayan aprobado.
        $consulta = "UPDATE ASIGNACION a
                     INNER JOIN ENTREGA_FINAL ef
                         ON a.id_asignacion = ef.id_asignacion
                     SET a.estado = 'FINALIZADO',
                         a.fecha_fin_real = CURDATE()
                     WHERE ef.id_entrega = ?
                     AND a.estado = 'EN_REVISION'
                     AND ef.estado_revision_org = 'APROBADO'
                     AND ef.estado_revision_uni = 'APROBADO'";

        $sentencia = mysqli_prepare($conexion, $consulta);

        mysqli_stmt_bind_param($sentencia, "i", $idEntrega);

        mysqli_stmt_execute($sentencia);

        mysqli_stmt_close($sentencia);

        mysqli_commit($conexion);

        return true;

    } catch (mysqli_sql_exception $error) {
        mysqli_rollback($conexion);

        throw $error;

    } finally {
        mysqli_close($conexion);
    }
}

// Consultar los proyectos asignados de la organización
function listarProyectosAsignados($idOrganizacion) {

    $conexion = conectar();

    $consulta = "SELECT
                    a.id_asignacion,
                    a.estado,
                    p.id_proyecto,
                    p.titulo AS proyecto,
                    p.descripcion_necesidad AS descripcion,
                    e.nombre,
                    e.apellidos,
                    COALESCE(
                        (SELECT SUM(av.horas)
                         FROM AVANCE av
                         WHERE av.id_asignacion = a.id_asignacion),
                        0
                    ) AS horas_registradas
                 FROM ASIGNACION a
                 INNER JOIN SOLICITUD_APROBACION sa
                    ON a.id_solicitud = sa.id_solicitud
                 INNER JOIN POSTULACION po
                    ON sa.id_postulacion = po.id_postulacion
                 INNER JOIN PROYECTO p
                    ON po.id_proyecto = p.id_proyecto
                 INNER JOIN ESTUDIANTE e
                    ON po.id_estudiante = e.id_estudiante
                 WHERE p.id_organizacion = ?
                 ORDER BY p.id_proyecto, e.nombre";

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