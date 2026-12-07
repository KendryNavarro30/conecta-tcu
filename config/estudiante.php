<?php
// Funciones comunes del perfil de estudiante.
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/conexion.php';
date_default_timezone_set('America/Costa_Rica');

function e_url($ruta = '') {
    return '/conecta-tcu/' . ltrim($ruta, '/');
}

function e_h($valor) {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function e_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function e_csrf() {
    echo '<input type="hidden" name="csrf_token" value="' . e_h(e_token()) . '">';
}

function e_comprobar_token() {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(e_token(), $token)) {
        throw new DomainException('El formulario venció. Vuelve a abrirlo e inténtalo de nuevo.');
    }
}

function e_texto($datos, $campo, $nombre, $minimo, $maximo) {
    $valor = $datos[$campo] ?? '';
    if (!is_string($valor) || !preg_match('//u', $valor)) {
        throw new DomainException('Revisa el campo ' . $nombre . '.');
    }
    $valor = trim($valor);
    $longitud = preg_match_all('/./us', $valor);
    if ($longitud < $minimo || $longitud > $maximo || strpos($valor, "\0") !== false) {
        throw new DomainException($nombre . ': ingresa entre ' . $minimo . ' y ' . $maximo . ' caracteres.');
    }
    return $valor;
}

function e_entero($datos, $campo, $minimo = 1, $maximo = 2147483647) {
    $valor = $datos[$campo] ?? null;
    if (!is_scalar($valor) || !preg_match('/^[0-9]+$/D', (string) $valor)
        || (float) $valor < $minimo || (float) $valor > $maximo) {
        throw new DomainException('Selecciona una opción válida para ' . str_replace('_', ' ', $campo) . '.');
    }
    return (int) $valor;
}

function e_correo($datos) {
    $correo = strtolower(e_texto($datos, 'correo', 'Correo', 5, 150));
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('Escribe un correo electrónico válido.');
    }
    return $correo;
}

function e_clave($datos, $campo = 'clave') {
    $clave = $datos[$campo] ?? '';
    if (!is_string($clave) || !preg_match('//u', $clave) || preg_match_all('/./us', $clave) < 8
        || trim($clave) === '' || strlen($clave) > 72 || strpos($clave, "\0") !== false) {
        throw new DomainException('Usa una contraseña de al menos 8 caracteres y como máximo 72 bytes.');
    }
    return $clave;
}

function e_mensaje($texto, $tipo = 'exito') {
    $_SESSION['e_mensaje'] = ['texto' => $texto, 'tipo' => $tipo];
}

function e_redirigir($ruta) {
    header('Location: ' . e_url($ruta), true, 303);
    exit;
}

function e_anterior($campo, $defecto = '') {
    return $_SESSION['e_anteriores'][$campo] ?? $defecto;
}

function e_estado($estado) {
    $etiquetas = [
        'PUBLICADO' => 'Publicado', 'CERRADO' => 'Cerrado', 'FINALIZADO' => 'Finalizado',
        'PENDIENTE' => 'Pendiente', 'ACEPTADA' => 'Aceptada', 'RECHAZADA' => 'Rechazada',
        'RETIRADA' => 'Retirada', 'APROBADA' => 'Aprobada', 'EN_CURSO' => 'En curso',
        'EN_REVISION' => 'En revisión', 'APROBADO' => 'Aprobado', 'RECHAZADO' => 'Rechazado'
    ];
    return $etiquetas[$estado] ?? $estado;
}

function e_insignia($estado) {
    echo '<span class="e-estado ' . e_h(strtolower($estado)) . '">' . e_h(e_estado($estado)) . '</span>';
}

function e_fecha($fecha) {
    return $fecha ? date('d/m/Y', strtotime($fecha)) : 'Sin fecha';
}

function e_horas($horas) {
    return number_format((float) $horas, 2, ',', '.');
}

function e_modelo() {
    require_once __DIR__ . '/../modelos/EstudianteModelo.php';
    static $modelo;
    if (!$modelo) {
        $modelo = new EstudianteModelo(conectar());
    }
    return $modelo;
}

function e_iniciar() {
    $usuario = exigirPerfil('ESTUDIANTE');
    try {
        $modelo = e_modelo();
        $perfil = $modelo->perfil($usuario['id_usuario']);
        if (!$perfil) {
            http_response_code(403);
            exit('Tu cuenta no tiene un perfil de estudiante activo. Consulta con el encargado del proyecto.');
        }
        return [$modelo, $perfil];
    } catch (mysqli_sql_exception $error) {
        error_log($error->getMessage());
        http_response_code(503);
        exit('No se pudo abrir la base de datos. Inicia MySQL y revisa config/conexion.php.');
    }
}

function e_no_encontrado() {
    http_response_code(404);
    exit('No se encontró el registro solicitado o no pertenece a tu cuenta.');
}

function e_ruta_archivo($ruta) {
    if (!preg_match('~^almacenamiento/documentos/[a-f0-9]{32}\.dat$~D', (string) $ruta)) {
        throw new RuntimeException('Ruta de archivo inválida.');
    }
    return dirname(__DIR__) . '/' . $ruta;
}

function e_eliminar_archivo($ruta) {
    try {
        $archivo = e_ruta_archivo($ruta);
        if (is_file($archivo) && !unlink($archivo)) {
            error_log('No se pudo eliminar un archivo anterior de Conecta TCU.');
        }
    } catch (RuntimeException $error) {
        error_log($error->getMessage());
    }
}

function e_subir($campo, &$creados, $multiple = false) {
    if (!isset($_FILES[$campo])) {
        return [];
    }
    $entrada = $_FILES[$campo];
    if (!is_array($entrada) || !isset($entrada['error'], $entrada['name'], $entrada['tmp_name'], $entrada['size'])) {
        throw new DomainException('El archivo recibido no es válido.');
    }
    $archivos = [];
    if ($multiple) {
        if (!is_array($entrada['error']) || count($entrada['error']) > 3) {
            throw new DomainException('Puedes adjuntar hasta tres documentos por envío.');
        }
        foreach ($entrada['error'] as $i => $codigo) {
            $archivos[] = ['error' => $codigo, 'name' => $entrada['name'][$i] ?? null,
                'tmp_name' => $entrada['tmp_name'][$i] ?? null, 'size' => $entrada['size'][$i] ?? null];
        }
    } else {
        $archivos[] = $entrada;
    }
    $permitidos = [
        'pdf' => ['application/pdf'], 'png' => ['image/png'],
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
        'zip' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip']
    ];
    $resultado = [];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($archivos as $archivo) {
        if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new DomainException('No se pudo subir el archivo. El máximo por archivo es 2 MB.');
        }
        if (!is_string($archivo['name']) || !is_string($archivo['tmp_name'])
            || !is_numeric($archivo['size']) || $archivo['size'] < 1 || $archivo['size'] > 2 * 1024 * 1024
            || !is_uploaded_file($archivo['tmp_name'])) {
            throw new DomainException('Adjunta un archivo válido de hasta 2 MB.');
        }
        $nombre = basename(str_replace('\\', '/', $archivo['name']));
        if (preg_match('/[\x00-\x1f\x7f]/', $nombre) || !preg_match('//u', $nombre)
            || preg_match_all('/./us', $nombre) > 255) {
            throw new DomainException('Revisa el nombre del archivo.');
        }
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        $tipo = $finfo->file($archivo['tmp_name']);
        if (!isset($permitidos[$extension]) || !in_array($tipo, $permitidos[$extension], true)) {
            throw new DomainException('Se permiten PDF, PNG, JPG, DOCX y ZIP. El contenido debe coincidir con el formato.');
        }
        $ruta = 'almacenamiento/documentos/' . bin2hex(random_bytes(16)) . '.dat';
        $destino = e_ruta_archivo($ruta);
        if (!is_dir(dirname($destino)) || !is_writable(dirname($destino))) {
            throw new DomainException('La carpeta almacenamiento/documentos debe permitir guardar archivos.');
        }
        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            throw new DomainException('No se pudo guardar el archivo. Inténtalo de nuevo.');
        }
        $creados[] = $ruta;
        $resultado[] = ['nombre' => $nombre, 'ruta' => $ruta, 'tipo' => $tipo];
    }
    return $resultado;
}
