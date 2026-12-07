<?php
require_once __DIR__ . '/../config/estudiante.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Método no permitido.');
}
if (empty($_SESSION['usuario']['id_usuario']) || empty($_SESSION['usuario']['rol'])) {
    e_redirigir('vistas/acceso/login.php');
}
try {
    $id = e_entero($_GET,'id');
    $tipo = e_texto($_GET,'tipo','Tipo de archivo',1,15);
    $modelo = e_modelo();
    $usuario = $_SESSION['usuario'];
    $activo = $modelo->una('SELECT U.id_usuario FROM USUARIO U JOIN ROL R ON R.id_rol=U.id_rol
        WHERE U.id_usuario=? AND U.activo=1 AND R.nombre_rol=?', 'is', [$usuario['id_usuario'],$usuario['rol']]);
    $archivo = $activo ? $modelo->archivo($tipo,$id,$usuario) : null;
    if (!$archivo) {
        e_no_encontrado();
    }
    $ruta = e_ruta_archivo($archivo['ruta']);
    if (!is_file($ruta)) {
        e_no_encontrado();
    }
    session_write_close();
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="documento.' . strtolower(pathinfo($archivo['nombre_archivo'],PATHINFO_EXTENSION))
        . '"; filename*=UTF-8\'\'' . rawurlencode($archivo['nombre_archivo']));
    header('Content-Length: ' . filesize($ruta));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    readfile($ruta);
    exit;
} catch (DomainException $error) {
    e_no_encontrado();
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit('No se pudo descargar el archivo. Inténtalo de nuevo.');
}
