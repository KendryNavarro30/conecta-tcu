<?php

require_once __DIR__ . "/../config/sesion.php";
require_once __DIR__ . "/../modelos/OrganizacionModelo.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");


function responder($codigo, $datos) {

    http_response_code($codigo);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE);

    exit;
}


if (!isset($_SESSION["usuario"]["id_usuario"])) {

    responder(401, [
        "success" => false,
        "mensaje" => "Debe iniciar sesión."
    ]);
}

if (($_SESSION["usuario"]["rol"] ?? "") !== "ORGANIZACION") {

    responder(403, [
        "success" => false,
        "mensaje" => "No tiene permisos para realizar esta acción."
    ]);
}

$idUsuario = (int) $_SESSION["usuario"]["id_usuario"];

$metodo = $_SERVER["REQUEST_METHOD"];

try {

    
    if ($metodo === "GET") {

        $organizacion = obtenerOrganizacion($idUsuario);

        if (!$organizacion) {

            responder(404, [
                "success" => false,
                "mensaje" => "No se encontró la organización."
            ]);
        }

        responder(200, [
            "success" => true,
            "organizacion" => $organizacion
        ]);
    }

    
    if ($metodo === "POST") {

        $token = $_POST["csrf_token"] ?? "";

        if (
            !is_string($token)
            || $token === ""
            || !isset($_SESSION["csrf_token"])
            || !hash_equals($_SESSION["csrf_token"], $token)
        ) {

            responder(403, [
                "success" => false,
                "mensaje" => "Token de seguridad inválido."
            ]);
        }

       
        $campos = [
            "nombre",
            "tipo",
            "encargado",
            "correo",
            "telefono",
            "direccion",
            "descripcion"
        ];

        foreach ($campos as $campo) {

            if (
                !isset($_POST[$campo])
                || !is_string($_POST[$campo])
                || trim($_POST[$campo]) === ""
            ) {

                responder(400, [
                    "success" => false,
                    "mensaje" => "Debe completar todos los campos."
                ]);
            }
        }

        
        $nombre = trim($_POST["nombre"]);
        $tipo = trim($_POST["tipo"]);
        $encargado = trim($_POST["encargado"]);
        $correo = trim($_POST["correo"]);
        $telefono = trim($_POST["telefono"]);
        $ubicacion = trim($_POST["direccion"]);
        $descripcion = trim($_POST["descripcion"]);

        
        if (
            mb_strlen($nombre) > 100
            || mb_strlen($encargado) > 100
            || mb_strlen($correo) > 120
            || mb_strlen($ubicacion) > 160
            || mb_strlen($descripcion) > 800
        ) {

            responder(400, [
                "success" => false,
                "mensaje" => "Uno o más campos superan la longitud permitida."
            ]);
        }

        
        $tiposPermitidos = [
            "Fundación",
            "Asociación",
            "Institución comunitaria"
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {

            responder(400, [
                "success" => false,
                "mensaje" => "El tipo de organización no es válido."
            ]);
        }

     
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            responder(400, [
                "success" => false,
                "mensaje" => "El correo electrónico no es válido."
            ]);
        }

        
        if (!preg_match("/^[0-9]{8}$/", $telefono)) {

            responder(400, [
                "success" => false,
                "mensaje" => "El teléfono debe contener 8 dígitos."
            ]);
        }

        
        if (!obtenerOrganizacion($idUsuario)) {

            responder(404, [
                "success" => false,
                "mensaje" => "No se encontró la organización."
            ]);
        }

        
        $resultado = actualizarOrganizacion(
            $idUsuario,
            $nombre,
            $tipo,
            $encargado,
            $correo,
            $telefono,
            $ubicacion,
            $descripcion
        );

        if ($resultado) {

            responder(200, [
                "success" => true,
                "mensaje" => "Perfil actualizado correctamente."
            ]);
        }

        responder(500, [
            "success" => false,
            "mensaje" => "No se pudo actualizar el perfil."
        ]);
    }

    header("Allow: GET, POST");

    responder(405, [
        "success" => false,
        "mensaje" => "Método no permitido."
    ]);

} catch (mysqli_sql_exception $error) {

    error_log($error->getMessage());

    responder(500, [
        "success" => false,
        "mensaje" => "Ocurrió un error en la base de datos."
    ]);
}