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

// Registrar un nuevo proyecto
function registrarProyecto($idUsuario) {

    // Obtener la organización autenticada
    $organizacion = obtenerOrganizacion($idUsuario);

    if (!$organizacion) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró la organización."
        ]);
    }

    // Campos obligatorios
    $campos = [
        "nombre",
        "area",
        "modalidad",
        "ubicacion",
        "cupos",
        "descripcion",
        "actividades",
        "requisitos"
    ];

    foreach ($campos as $campo) {

        if (
            !isset($_POST[$campo])
            || !is_string($_POST[$campo])
            || trim($_POST[$campo]) === ""
        ) {

            responder(400, [
                "success" => false,
                "mensaje" => "Debe completar todos los campos del proyecto."
            ]);
        }
    }

    // Obtener los datos
    $idOrganizacion = (int) $organizacion["id_organizacion"];
    $titulo = trim($_POST["nombre"]);
    $area = trim($_POST["area"]);
    $modalidad = trim($_POST["modalidad"]);
    $ubicacion = trim($_POST["ubicacion"]);
    $descripcion = trim($_POST["descripcion"]);
    $actividades = trim($_POST["actividades"]);
    $requisitos = trim($_POST["requisitos"]);

    // Validar cantidad de cupos
    $cupos = filter_var(
        $_POST["cupos"],
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1,
                "max_range" => 10
            ]
        ]
    );

    if ($cupos === false) {

        responder(400, [
            "success" => false,
            "mensaje" => "Ingrese una cantidad entera entre 1 y 10 cupos."
        ]);
    }

    // Validar longitud de los campos
    if (
        mb_strlen($titulo) > 80
        || mb_strlen($ubicacion) > 120
        || mb_strlen($descripcion) > 800
        || mb_strlen($actividades) > 800
        || mb_strlen($requisitos) > 600
    ) {

        responder(400, [
            "success" => false,
            "mensaje" => "Uno o más campos superan la longitud permitida."
        ]);
    }

    // Validar área de trabajo
    $areasPermitidas = [
        "Desarrollo web",
        "Bases de datos",
        "Soporte tecnológico",
        "Capacitación digital"
    ];

    if (!in_array($area, $areasPermitidas, true)) {

        responder(400, [
            "success" => false,
            "mensaje" => "El área de trabajo no es válida."
        ]);
    }

    // Validar modalidad
    $modalidadesPermitidas = [
        "Presencial",
        "Virtual",
        "Mixta"
    ];

    if (!in_array($modalidad, $modalidadesPermitidas, true)) {

        responder(400, [
            "success" => false,
            "mensaje" => "La modalidad no es válida."
        ]);
    }

    // Registrar el proyecto
    $idProyecto = publicarProyecto(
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

    if ($idProyecto > 0) {

        responder(201, [
            "success" => true,
            "mensaje" => "Proyecto publicado correctamente.",
            "id_proyecto" => $idProyecto
        ]);
    }

    responder(500, [
        "success" => false,
        "mensaje" => "No se pudo publicar el proyecto."
    ]);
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
$accion = $_POST["accion"] ?? "actualizar_perfil";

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

        // Identificar la operación solicitada
if ($accion === "publicar_proyecto") {

    registrarProyecto($idUsuario);
}

if ($accion !== "actualizar_perfil") {

    responder(400, [
        "success" => false,
        "mensaje" => "La acción solicitada no es válida."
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