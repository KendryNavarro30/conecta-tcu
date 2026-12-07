<?php

require_once __DIR__ . "/../config/sesion.php";
require_once __DIR__ . "/../modelos/UniversidadModelo.php";

header("Content-Type: application/json; charset=UTF-8");

function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

$usuarioActual = exigirPerfil("UNIVERSIDAD");

try {

    $universidad = obtenerUniversidad(
        $usuarioActual["id_usuario"]
    );

    if (!$universidad) {
        responder(404, [
            "mensaje" => "No se encontró la universidad."
        ]);
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        responder(405, [
            "mensaje" => "Método no permitido."
        ]);
    }

    $token = $_POST["csrf_token"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        responder(403, [
            "mensaje" => "Token de seguridad inválido."
        ]);
    }

    $accion = $_POST["accion"] ?? "actualizar_solicitud";

if ($accion === "actualizar_perfil") {

    $campos = [
        "nombre",
        "encargado",
        "correo",
        "telefono",
        "direccion"
    ];

    foreach ($campos as $campo) {

        if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {

            responder(400, [
                "mensaje" => "Los datos ingresados no son válidos."
            ]);
        }
    }

    $nombre = trim($_POST["nombre"]);
    $encargado = trim($_POST["encargado"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);
    $direccion = trim($_POST["direccion"]);

    if ($nombre === "" || $encargado === "" || $correo === "") {

        responder(400, [
            "mensaje" => "Debe completar los campos obligatorios."
        ]);
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        responder(400, [
            "mensaje" => "El correo electrónico no es válido."
        ]);
    }

    if (
        mb_strlen($nombre) > 150 ||
        mb_strlen($encargado) > 150 ||
        mb_strlen($correo) > 100 ||
        mb_strlen($telefono) > 20 ||
        mb_strlen($direccion) > 255
    ) {

        responder(400, [
            "mensaje" => "Uno o más campos superan la longitud permitida."
        ]);
    }

    $resultado = actualizarPerfilUniversidad(
        $usuarioActual["id_usuario"],
        $nombre,
        $encargado,
        $correo,
        $telefono,
        $direccion
    );

    if (!$resultado) {

        responder(500, [
            "mensaje" => "No se pudo actualizar el perfil."
        ]);
    }

    responder(200, [
        "exito" => true,
        "mensaje" => "Perfil actualizado correctamente."
    ]);
}

// Procesar la revisión de la entrega final
if (($_POST["accion"] ?? "") === "revisar_entrega_final") {

    $idEntrega = filter_var(
        $_POST["id_entrega"] ?? null,
        FILTER_VALIDATE_INT
    );

    $estado = $_POST["estado"] ?? "";

    $observacion = trim($_POST["observaciones"] ?? "");

    if (!$idEntrega || $idEntrega < 1) {

        responder(400, [
            "mensaje" => "Entrega final no válida."
        ]);
    }

    if (!in_array($estado, ["APROBADO", "RECHAZADO"], true)) {

        responder(400, [
            "mensaje" => "Estado de revisión no válido."
        ]);
    }

    if ($estado === "RECHAZADO" && $observacion === "") {

        responder(400, [
            "mensaje" => "Debe indicar el motivo del rechazo."
        ]);
    }

    if (mb_strlen($observacion) > 1200) {

        responder(400, [
            "mensaje" => "Las observaciones son demasiado extensas."
        ]);
    }

    $resultado = revisarEntregaFinalUniversidad(
        $idEntrega,
        $universidad["id_universidad"],
        $estado,
        $observacion
    );

    if (!$resultado) {

        responder(409, [
            "mensaje" => "No se pudo registrar la revisión."
        ]);
    }

    responder(200, [
        "exito" => true,
        "mensaje" => "Revisión de entrega final registrada correctamente."
    ]);
}

    $idSolicitud = filter_var(
        $_POST["id_solicitud"] ?? null,
        FILTER_VALIDATE_INT
    );

    $estado = $_POST["estado"] ?? "";
    $observacion = trim($_POST["observaciones"] ?? "");

    if (!$idSolicitud || $idSolicitud < 1) {
        responder(400, [
            "mensaje" => "Solicitud inválida."
        ]);
    }

    if (!in_array($estado, ["APROBADA", "RECHAZADA"], true)) {
        responder(400, [
            "mensaje" => "Estado inválido."
        ]);
    }

    if ($estado === "RECHAZADA" && $observacion === "") {
        responder(400, [
            "mensaje" => "Debe indicar el motivo del rechazo."
        ]);
    }

    if (mb_strlen($observacion) > 1200) {
        responder(400, [
            "mensaje" => "Las observaciones son demasiado extensas."
        ]);
    }

    $resultado = actualizarEstadoSolicitud(
        $idSolicitud,
        $universidad["id_universidad"],
        $estado,
        $observacion
    );

    if (!$resultado) {
        responder(409, [
            "mensaje" => "No se pudo actualizar la solicitud."
        ]);
    }

    responder(200, [
        "exito" => true,
        "mensaje" => "Solicitud actualizada correctamente."
    ]);

} catch (mysqli_sql_exception $error) {

    responder(500, [
        "mensaje" => "Error al procesar la solicitud."
    ]);
}