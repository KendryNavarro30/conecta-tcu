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

// Validar los datos de un proyecto
function validarDatosProyecto() {

    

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

        return [
        "titulo" => $titulo,
        "descripcion" => $descripcion,
        "area" => $area,
        "modalidad" => $modalidad,
        "ubicacion" => $ubicacion,
        "cupos" => $cupos,
        "requisitos" => $requisitos,
        "actividades" => $actividades
    ];
}

// Registrar un nuevo proyecto
function registrarProyecto($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $datos = validarDatosProyecto();

    $idProyecto = publicarProyecto(
    $idOrganizacion,
    $datos["titulo"],
    $datos["descripcion"],
    $datos["area"],
    $datos["modalidad"],
    $datos["ubicacion"],
    $datos["cupos"],
    $datos["requisitos"],
    $datos["actividades"]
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

// Obtener el ID de la organización autenticada
function obtenerIdOrganizacion($idUsuario) {

    $organizacion = obtenerOrganizacion($idUsuario);

    if (!$organizacion) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró la organización."
        ]);
    }

    return (int) $organizacion["id_organizacion"];
}


// Validar el identificador de un proyecto
function validarIdProyecto($valor) {

    $idProyecto = filter_var(
        $valor,
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1
            ]
        ]
    );

    if ($idProyecto === false) {

        responder(400, [
            "success" => false,
            "mensaje" => "El identificador del proyecto no es válido."
        ]);
    }

    return $idProyecto;
}


// Consultar todos los proyectos propios
function consultarProyectos($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $proyectos = listarProyectos($idOrganizacion);

    responder(200, [
        "success" => true,
        "proyectos" => $proyectos,
        "total" => count($proyectos)
    ]);
}


// Consultar un proyecto específico
function consultarProyecto($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idProyecto = validarIdProyecto(
        $_GET["id_proyecto"] ?? ""
    );

    $proyecto = obtenerProyecto(
        $idProyecto,
        $idOrganizacion
    );

    if (!$proyecto) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró el proyecto."
        ]);
    }

    responder(200, [
        "success" => true,
        "proyecto" => $proyecto
    ]);
}


// Editar un proyecto
function editarProyecto($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idProyecto = validarIdProyecto(
        $_POST["id_proyecto"] ?? ""
    );

    $proyecto = obtenerProyecto(
        $idProyecto,
        $idOrganizacion
    );

    if (!$proyecto) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró el proyecto."
        ]);
    }

    if ($proyecto["estado"] !== "PUBLICADO") {

        responder(409, [
            "success" => false,
            "mensaje" => "Solo se pueden editar proyectos publicados."
        ]);
    }

    $datos = validarDatosProyecto();

    $filasAfectadas = actualizarProyecto(
        $idProyecto,
        $idOrganizacion,
        $datos["titulo"],
        $datos["descripcion"],
        $datos["area"],
        $datos["modalidad"],
        $datos["ubicacion"],
        $datos["cupos"],
        $datos["requisitos"],
        $datos["actividades"]
    );

    if ($filasAfectadas > 0) {

        responder(200, [
            "success" => true,
            "mensaje" => "Proyecto actualizado correctamente."
        ]);
    }

    // Verificar si los datos permanecen iguales
    $proyectoActual = obtenerProyecto(
        $idProyecto,
        $idOrganizacion
    );

    if (
        $proyectoActual
        && $proyectoActual["estado"] === "PUBLICADO"
        && $proyectoActual["titulo"] === $datos["titulo"]
        && $proyectoActual["descripcion_necesidad"] === $datos["descripcion"]
        && $proyectoActual["area"] === $datos["area"]
        && $proyectoActual["modalidad"] === $datos["modalidad"]
        && $proyectoActual["ubicacion"] === $datos["ubicacion"]
        && (int) $proyectoActual["cupos"] === $datos["cupos"]
        && $proyectoActual["requisitos"] === $datos["requisitos"]
        && $proyectoActual["actividades_propuestas"] === $datos["actividades"]
    ) {

        responder(200, [
            "success" => true,
            "mensaje" => "El proyecto no presenta cambios."
        ]);
    }

    responder(409, [
        "success" => false,
        "mensaje" => "No se pudo actualizar el proyecto. Verifique su estado y los cupos ocupados."
    ]);
}


// Cerrar un proyecto
function finalizarPublicacion($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idProyecto = validarIdProyecto(
        $_POST["id_proyecto"] ?? ""
    );

    $proyecto = obtenerProyecto(
        $idProyecto,
        $idOrganizacion
    );

    if (!$proyecto) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró el proyecto."
        ]);
    }

    if ($proyecto["estado"] !== "PUBLICADO") {

        responder(409, [
            "success" => false,
            "mensaje" => "El proyecto no se encuentra publicado."
        ]);
    }

    $resultado = cerrarProyecto(
        $idProyecto,
        $idOrganizacion
    );

    if ($resultado) {

        responder(200, [
            "success" => true,
            "mensaje" => "Proyecto cerrado correctamente."
        ]);
    }

    responder(409, [
        "success" => false,
        "mensaje" => "No se pudo cerrar el proyecto."
    ]);
}

// Validar el identificador de una postulación
function validarIdPostulacion($valor) {

    $idPostulacion = filter_var(
        $valor,
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1
            ]
        ]
    );

    if ($idPostulacion === false) {

        responder(400, [
            "success" => false,
            "mensaje" => "El identificador de la postulación no es válido."
        ]);
    }

    return $idPostulacion;
}

// Consultar las postulaciones de la organización
function consultarPostulaciones($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $filtro = $_GET["id_proyecto"] ?? "0";

    $idProyecto = filter_var(
        $filtro,
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 0
            ]
        ]
    );

    if ($idProyecto === false) {

        responder(400, [
            "success" => false,
            "mensaje" => "El filtro de proyecto no es válido."
        ]);
    }

    // Verificar que el proyecto pertenezca a la organización
    if (
        $idProyecto > 0
        && !obtenerProyecto($idProyecto, $idOrganizacion)
    ) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró el proyecto."
        ]);
    }

    $postulaciones = listarPostulaciones(
        $idOrganizacion,
        $idProyecto
    );

    responder(200, [
        "success" => true,
        "postulaciones" => $postulaciones,
        "total" => count($postulaciones)
    ]);
}

// Consultar el detalle de una postulación
function consultarPostulacion($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idPostulacion = validarIdPostulacion(
        $_GET["id_postulacion"] ?? ""
    );

    $postulacion = obtenerPostulacion(
        $idPostulacion,
        $idOrganizacion
    );

    if (!$postulacion) {

        responder(404, [
            "success" => false,
            "mensaje" => "No se encontró la postulación."
        ]);
    }

    $postulacion["cupos_disponibles"] = max(
        0,
        (int) $postulacion["cupos"]
        - (int) $postulacion["cupos_ocupados"]
    );

    responder(200, [
        "success" => true,
        "postulacion" => $postulacion
    ]);
}

// Registrar la aceptación o rechazo de una postulación
function decidirPostulacion($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idPostulacion = validarIdPostulacion(
        $_POST["id_postulacion"] ?? ""
    );

    $estado = $_POST["estado"] ?? "";

    $observacion = $_POST["observacion"] ?? "";

    // Validar la decisión
    if (!in_array($estado, ["ACEPTADA", "RECHAZADA"], true)) {

        responder(400, [
            "success" => false,
            "mensaje" => "La decisión seleccionada no es válida."
        ]);
    }

    // Validar las observaciones
    if (!is_string($observacion)) {

        responder(400, [
            "success" => false,
            "mensaje" => "La observación no es válida."
        ]);
    }

    $observacion = trim($observacion);

    if (mb_strlen($observacion) > 500) {

        responder(400, [
            "success" => false,
            "mensaje" => "La observación no puede superar los 500 caracteres."
        ]);
    }

    // Registrar la decisión en el modelo
    $resultado = actualizarEstadoPostulacion(
        $idPostulacion,
        $idOrganizacion,
        $estado,
        $observacion
    );

    switch ($resultado) {

        case "OK":

            responder(200, [
                "success" => true,
                "mensaje" => $estado === "ACEPTADA"
                    ? "Postulación aceptada correctamente. Pendiente de aprobación universitaria."
                    : "Postulación rechazada correctamente.",
                "estado" => $estado
            ]);

            break;

        case "NO_ENCONTRADA":

            responder(404, [
                "success" => false,
                "mensaje" => "No se encontró la postulación."
            ]);

            break;

        case "NO_PENDIENTE":

            responder(409, [
                "success" => false,
                "mensaje" => "Esta postulación ya no se encuentra pendiente."
            ]);

            break;

        case "SIN_CUPOS":

            responder(409, [
                "success" => false,
                "mensaje" => "El proyecto no tiene cupos disponibles."
            ]);

            break;

        case "PROYECTO_FINALIZADO":

            responder(409, [
                "success" => false,
                "mensaje" => "No se pueden registrar decisiones en un proyecto finalizado."
            ]);

            break;

        case "ESTADO_INVALIDO":

            responder(400, [
                "success" => false,
                "mensaje" => "El estado seleccionado no es válido."
            ]);

            break;

        case "NO_ACTUALIZADA":

            responder(409, [
                "success" => false,
                "mensaje" => "No se pudo actualizar la postulación."
            ]);

            break;

        default:

            responder(500, [
                "success" => false,
                "mensaje" => "Ocurrió un error al registrar la decisión."
            ]);
    }
}

// Consultar los avances de la organización
function consultarAvances($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $avances = listarAvances($idOrganizacion);

    responder(200, [
        "success" => true,
        "avances" => $avances,
        "total" => count($avances)
    ]);
}

// Consultar los proyectos asignados de la organización
function consultarProyectosAsignados($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $proyectos = listarProyectosAsignados($idOrganizacion);

    responder(200, [
        "success" => true,
        "proyectos" => $proyectos,
        "total" => count($proyectos)
    ]);
}


// Consultar las entregas finales
function consultarEntregasFinales($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $entregas = listarEntregasFinales($idOrganizacion);

    responder(200, [
        "success" => true,
        "entregas" => $entregas,
        "total" => count($entregas)
    ]);
}
// Registrar la decisión sobre una entrega final
function revisarEntrega($idUsuario) {

    $idOrganizacion = obtenerIdOrganizacion($idUsuario);

    $idEntrega = filter_var(
        $_POST["id_entrega"] ?? "",
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1
            ]
        ]
    );

    if ($idEntrega === false) {

        responder(400, [
            "success" => false,
            "mensaje" => "El identificador de la entrega no es válido."
        ]);
    }

    $estado = $_POST["estado"] ?? "";

    $observacion = $_POST["observacion"] ?? "";

    // Validar la decisión
    if (!in_array($estado, ["APROBADO", "RECHAZADO"], true)) {

        responder(400, [
            "success" => false,
            "mensaje" => "La decisión seleccionada no es válida."
        ]);
    }

    // Validar la observación
    if (!is_string($observacion)) {

        responder(400, [
            "success" => false,
            "mensaje" => "La observación no es válida."
        ]);
    }

    $observacion = trim($observacion);

    if (mb_strlen($observacion) > 500) {

        responder(400, [
            "success" => false,
            "mensaje" => "La observación no puede superar los 500 caracteres."
        ]);
    }

    // Registrar la revisión
    $resultado = actualizarRevisionEntrega(
        $idEntrega,
        $idOrganizacion,
        $estado,
        $observacion
    );

    if ($resultado) {

        responder(200, [
            "success" => true,
            "mensaje" => $estado === "APROBADO"
                ? "Entrega final aprobada correctamente."
                : "Entrega final rechazada correctamente.",
            "estado" => $estado
        ]);
    }

    responder(409, [
        "success" => false,
        "mensaje" => "No se pudo revisar la entrega. Verifique que exista, pertenezca a su organización y esté pendiente."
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

$accion = $metodo === "GET"
    ? ($_GET["accion"] ?? "obtener_perfil")
    : ($_POST["accion"] ?? "actualizar_perfil");

try {

    
    if ($metodo === "GET") {

        if ($accion === "listar_proyectos") {

        consultarProyectos($idUsuario);
    }

    if ($accion === "obtener_proyecto") {

        consultarProyecto($idUsuario);
    }

    if ($accion === "listar_postulaciones") {

    consultarPostulaciones($idUsuario);
}

if ($accion === "obtener_postulacion") {

    consultarPostulacion($idUsuario);
}

if ($accion === "listar_avances") {

    consultarAvances($idUsuario);
}

if ($accion === "listar_proyectos_asignados") {

    consultarProyectosAsignados($idUsuario);
}

if ($accion === "listar_entregas") {

    consultarEntregasFinales($idUsuario);
}

    if ($accion !== "obtener_perfil") {

        responder(400, [
            "success" => false,
            "mensaje" => "La acción solicitada no es válida."
        ]);
    }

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
// Identificar la operación solicitada
switch ($accion) {

    case "publicar_proyecto":
        registrarProyecto($idUsuario);
        break;

    case "actualizar_proyecto":
        editarProyecto($idUsuario);
        break;

    case "cerrar_proyecto":
        finalizarPublicacion($idUsuario);
        break;

        case "decidir_postulacion":
    decidirPostulacion($idUsuario);
    break;

    case "revisar_entrega":
    revisarEntrega($idUsuario);
    break;

    case "actualizar_perfil":
        break;

    default:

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