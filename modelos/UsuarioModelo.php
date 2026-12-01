<?php

require_once __DIR__ . "/../config/conexion.php";

function buscarUsuarioPorAcceso($acceso) {
    $conexion = conectar();

    $consulta = "SELECT
                    U.id_usuario,
                    U.id_rol,
                    U.nombre_usuario,
                    U.correo,
                    U.clave_hash,
                    U.activo,
                    R.nombre_rol AS rol
                 FROM USUARIO U
                 INNER JOIN ROL R ON U.id_rol = R.id_rol
                 WHERE (U.nombre_usuario = ? OR U.correo = ?)
                   AND U.activo = 1
                 LIMIT 1";

    $sentencia = mysqli_prepare($conexion, $consulta);

    mysqli_stmt_bind_param(
        $sentencia,
        "ss",
        $acceso,
        $acceso
    );

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);
    $usuario = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);
    mysqli_close($conexion);

    return $usuario;
}