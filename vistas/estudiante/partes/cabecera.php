<?php
if (!function_exists('e_h')) {
    http_response_code(404);
    exit;
}
$pagina = $pagina ?? '';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e_h($titulo) ?> | Conecta TCU</title>
    <link rel="stylesheet" href="<?= e_url('css/estudiante.css') ?>">
    <script src="<?= e_url('js/estudiante.js') ?>" defer></script>
</head>
<body>
<a class="e-saltar" href="#contenido">Ir al contenido</a>
<header class="e-barra">
    <div class="e-contenedor e-barra-interior">
        <a class="e-marca" href="<?= e_url('index.html') ?>">Conecta <strong>TCU</strong></a>
        <span class="e-submarca">Conocimiento con propósito</span>
        <?php if ($perfil): ?>
        <div class="e-cuenta"><span><?= e_h($perfil['nombre']) ?> · Estudiante</span>
            <form action="<?= e_url('controladores/CerrarSesionControlador.php') ?>" method="post">
                <?php e_csrf(); ?><button class="e-enlace" type="submit">Cerrar sesión</button>
            </form>
        </div>
        <?php else: ?>
        <a class="e-boton secundario" href="<?= e_url('vistas/acceso/login.php') ?>">Iniciar sesión</a>
        <?php endif; ?>
    </div>
</header>
<?php if ($perfil): ?>
<nav class="e-navegacion" aria-label="Menú de estudiante"><div class="e-contenedor">
<?php foreach (['panel'=>['panel-estudiante.php','Mi panel'], 'proyectos'=>['proyectos.php','Buscar proyectos'],
    'postulaciones'=>['mis-postulaciones.php','Mis postulaciones'], 'solicitudes'=>['estado-solicitud.php','Mis solicitudes'],
    'tcu'=>['mis-proyectos.php','Mi TCU'], 'perfil'=>['perfil-estudiante.php','Mi perfil']] as $clave=>$enlace): ?>
    <a href="<?= e_url('vistas/estudiante/'.$enlace[0]) ?>" <?= $pagina===$clave?'class="activo" aria-current="page"':'' ?>><?= e_h($enlace[1]) ?></a>
<?php endforeach; ?>
</div></nav>
<?php endif; ?>
<main class="e-contenedor e-principal" id="contenido">
    <div class="e-titulo"><p class="e-etiqueta"><?= $perfil?'ESPACIO DEL ESTUDIANTE':'TU TCU COMIENZA AQUÍ' ?></p>
        <h1><?= e_h($titulo) ?></h1><p><?= e_h($subtitulo ?? '') ?></p>
    </div>
    <?php if (isset($_SESSION['e_mensaje'])): $aviso=$_SESSION['e_mensaje']; unset($_SESSION['e_mensaje']); ?>
    <div class="e-aviso <?= e_h($aviso['tipo']) ?>" role="<?= $aviso['tipo']==='error'?'alert':'status' ?>"><?= e_h($aviso['texto']) ?></div>
    <?php endif; ?>
