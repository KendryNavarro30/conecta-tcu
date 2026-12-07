<?php
require_once __DIR__ . "/../../../config/sesion.php";
require_once __DIR__ . "/../../../modelos/OrganizacionModelo.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

try {
    if (!isset($organizacion)) {
        $organizacion = obtenerOrganizacion($usuarioActual["id_usuario"]);
    }

    if (!$organizacion) {
        http_response_code(404);
        exit("No se encontró la organización.");
    }
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit("No se pudo cargar la organización. Inténtalo nuevamente.");
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function orgTextoCabecera($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

function orgInicialesCabecera($nombre) {
    $palabras = preg_split('/\s+/u', trim($nombre), -1, PREG_SPLIT_NO_EMPTY);
    $iniciales = "";
    foreach (array_slice($palabras, 0, 2) as $palabra) {
        $iniciales .= mb_substr($palabra, 0, 1, "UTF-8");
    }
    return mb_strtoupper($iniciales, "UTF-8");
}
