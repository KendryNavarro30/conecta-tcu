<?php

require_once __DIR__ . "/../config/sesion.php";
require_once __DIR__ . "/../modelos/UsuarioModelo.php";

function volverAlLogin($mensaje) {
    $_SESSION["error_login"] = $mensaje;

    header("Location: ../vistas/acceso/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vistas/acceso/login.php");
    exit;
}

// Revisar los campos recibidos
foreach (["usuario", "clave", "perfil"] as $campo) {
    if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {
        volverAlLogin("Completa los datos de acceso.");
    }
}

// Comprobar el token del formulario
$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token)
    || $token === ""
    || !isset($_SESSION["csrf_token"])
    || !hash_equals($_SESSION["csrf_token"], $token)
) {
    volverAlLogin("Vuelve a abrir el formulario e inténtalo nuevamente.");
}

$acceso = trim($_POST["usuario"]);
$clave = $_POST["clave"];
$perfil = strtoupper(trim($_POST["perfil"]));

$paneles = [
    "ESTUDIANTE" => "../vistas/estudiante/panel-estudiante.php",
    "ORGANIZACION" => "../vistas/organizacion/organizacion-panel.php",
    "UNIVERSIDAD" => "../vistas/universidad/universidad-panel.php"
];

if ($acceso === "" || $clave === "") {
    volverAlLogin("Completa el usuario y la contraseña.");
}

if (
    strlen($acceso) > 150
    || strlen($clave) > 4096
    || !isset($paneles[$perfil])
) {
    volverAlLogin("Revisa los datos de acceso.");
}

try {
    $usuario = buscarUsuarioPorAcceso($acceso);

    if (
        $usuario === null
        || !password_verify($clave, $usuario["clave_hash"])
        || $usuario["rol"] !== $perfil
    ) {
        volverAlLogin("Revisa el perfil, el usuario y la contraseña.");
    }

    // Renovar el identificador de sesión
    session_regenerate_id(true);

    // Guardar los datos del usuario autenticado
    $_SESSION["usuario"] = [
        "id_usuario" => (int) $usuario["id_usuario"],
        "id_rol" => (int) $usuario["id_rol"],
        "nombre_usuario" => $usuario["nombre_usuario"],
        "correo" => $usuario["correo"],
        "rol" => $usuario["rol"]
    ];

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    header("Location: " . $paneles[$usuario["rol"]]);
    exit;

} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());

    volverAlLogin("No se pudo iniciar sesión. Inténtalo nuevamente.");
}