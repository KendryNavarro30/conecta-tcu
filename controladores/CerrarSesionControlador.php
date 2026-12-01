<?php

require_once __DIR__ . "/../config/sesion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vistas/acceso/login.php");
    exit;
}

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token)
    || !isset($_SESSION["csrf_token"])
    || !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Solicitud inválida. Vuelve a intentarlo.");
}

$parametros = session_get_cookie_params();

// Vaciar y destruir la sesión
$_SESSION = [];
session_destroy();

// Eliminar la cookie de sesión
setcookie(session_name(), "", [
    "expires" => time() - 3600,
    "path" => $parametros["path"],
    "domain" => $parametros["domain"],
    "secure" => $parametros["secure"],
    "httponly" => $parametros["httponly"],
    "samesite" => $parametros["samesite"] ?? "Lax"
]);

header("Location: ../vistas/acceso/login.php");
exit;