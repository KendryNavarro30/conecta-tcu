<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name("CONECTATCU");

    session_start([
        "use_strict_mode" => true,
        "cookie_httponly" => true,
        "cookie_samesite" => "Lax",
        "cookie_secure" => !empty($_SERVER["HTTPS"])
            && $_SERVER["HTTPS"] !== "off",
        "cookie_path" => "/conecta-tcu/"
    ]);
}
function exigirPerfil($perfil) {
    header("Cache-Control: no-store");

    if (!isset(
        $_SESSION["usuario"]["id_usuario"],
        $_SESSION["usuario"]["rol"]
    )) {
        header("Location: /conecta-tcu/vistas/acceso/login.php");
        exit;
    }

    if ($_SESSION["usuario"]["rol"] !== $perfil) {
        http_response_code(403);
        exit("No tienes permiso para acceder a esta página.");
    }

    return $_SESSION["usuario"];
}