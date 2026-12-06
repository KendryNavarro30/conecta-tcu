<?php
require_once __DIR__ . '/../config/estudiante.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Esta acción requiere enviar el formulario.');
}

$accion = $_POST['accion'] ?? '';
$accion = is_string($accion) ? $accion : '';
$idProyecto = (int) (is_scalar($_POST['id_proyecto'] ?? null) ? $_POST['id_proyecto'] : 0);
$idPostulacion = (int) (is_scalar($_POST['id_postulacion'] ?? null) ? $_POST['id_postulacion'] : 0);
$idAsignacion = (int) (is_scalar($_POST['id_asignacion'] ?? null) ? $_POST['id_asignacion'] : 0);
$rutas = [
    'registrar' => 'vistas/acceso/registro.php',
    'perfil' => 'vistas/estudiante/perfil-estudiante.php',
    'postular' => 'vistas/estudiante/detalle-proyecto.php?id=' . $idProyecto,
    'solicitud' => 'vistas/estudiante/solicitar-aprobacion.php?postulacion=' . $idPostulacion,
    'avance' => 'vistas/estudiante/registrar-avance.php?id=' . $idAsignacion,
    'entrega' => 'vistas/estudiante/entrega-final.php?id=' . $idAsignacion
];
$retorno = $rutas[$accion] ?? 'vistas/estudiante/panel-estudiante.php';
$creados = [];
$borrar = [];
$modelo = null;
$transaccion = false;

try {
    if (!isset($rutas[$accion])) {
        throw new DomainException('No se recibió un formulario válido. Si adjuntaste archivos, revisa su tamaño.');
    }
    e_comprobar_token();
    if ($accion === 'registrar') {
        if (isset($_SESSION['usuario'])) {
            throw new DomainException('Cierra tu sesión antes de crear otra cuenta.');
        }
        $modelo = e_modelo();
        $perfil = null;
    } else {
        [$modelo,$perfil] = e_iniciar();
    }
    $modelo->db->begin_transaction();
    $transaccion = true;
    switch ($accion) {
        case 'registrar':
            $modelo->registrar($_POST);
            $destino = 'vistas/acceso/login.php';
            $mensaje = 'Cuenta creada correctamente. Inicia sesión con el perfil Estudiante.';
            break;
        case 'perfil':
            $modelo->actualizarPerfil($perfil,$_POST);
            $destino = 'vistas/estudiante/perfil-estudiante.php';
            $mensaje = 'Tu perfil se actualizó correctamente.';
            break;
        case 'postular':
            $modelo->postular($perfil,$_POST);
            $destino = 'vistas/estudiante/mis-postulaciones.php';
            $mensaje = 'Postulación enviada. La organización revisará tu información.';
            break;
        case 'solicitud':
            $modelo->guardarSolicitud($perfil,$_POST,$creados,$borrar);
            $destino = 'vistas/estudiante/estado-solicitud.php';
            $mensaje = 'Solicitud enviada a tu universidad. Puedes consultar aquí su respuesta.';
            break;
        case 'avance':
            $modelo->registrarAvance($perfil,$_POST,$creados);
            $destino = 'vistas/estudiante/historial-avances.php?id='.$idAsignacion;
            $mensaje = 'Avance, horas y evidencia registrados correctamente.';
            break;
        case 'entrega':
            $modelo->guardarEntrega($perfil,$_POST,$creados,$borrar);
            $destino = 'vistas/estudiante/entrega-final.php?id='.$idAsignacion;
            $mensaje = 'Entrega final enviada a revisión de la organización y la universidad.';
            break;
    }
    $modelo->db->commit();
    $transaccion = false;
    foreach ($borrar as $ruta) {
        e_eliminar_archivo($ruta);
    }
    unset($_SESSION['e_anteriores']);
    if ($accion === 'registrar') {
        $_SESSION['error_login'] = $mensaje;
    } else {
        if ($accion === 'perfil') {
            $actualizado = $modelo->perfil($perfil['id_usuario']);
            $_SESSION['usuario']['correo'] = $actualizado['correo'];
        }
        e_mensaje($mensaje);
    }
    e_redirigir($destino);
} catch (Throwable $error) {
    if ($transaccion && $modelo) {
        $modelo->db->rollback();
    }
    foreach ($creados as $ruta) {
        e_eliminar_archivo($ruta);
    }
    if ($error instanceof DomainException) {
        $mensaje = $error->getMessage();
    } elseif ($error instanceof mysqli_sql_exception && $error->getCode() === 1062) {
        $mensaje = 'El usuario, correo o registro ya existe. Revisa tus datos antes de volver a enviarlo.';
    } else {
        error_log($error->getMessage());
        $mensaje = 'No se pudo guardar la información. Revisa que MySQL esté iniciado y que hayas instalado las tablas.';
    }
    $_SESSION['e_anteriores'] = [];
    foreach (['nombre','apellidos','nombre_usuario','correo','id_universidad','carrera','telefono','habilidades',
        'motivacion','disponibilidad','actividades_propuestas','horas_estimadas','titulo','descripcion','fecha','horas','descripcion_resultados'] as $campo) {
        if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
            $_SESSION['e_anteriores'][$campo] = substr($_POST[$campo],0,10000);
        }
    }
    e_mensaje($mensaje,'error');
    e_redirigir($retorno);
}
