<?php
require __DIR__ . '/partes/inicio.php';
$titulo = 'Hola, '.$perfil['nombre']; $pagina='panel';
$subtitulo = 'Consulta tus oportunidades, revisa las respuestas y lleva al día tu trabajo comunal universitario.';
$postulaciones=$modelo->postulaciones($perfil['id_estudiante']);
$solicitudes=$modelo->solicitudes($perfil['id_estudiante']);
$asignaciones=$modelo->asignaciones($perfil['id_estudiante']);
$horas=array_sum(array_column($asignaciones,'horas_registradas'));
$avisos=$modelo->notificaciones($perfil['id_usuario']);
require __DIR__ . '/partes/cabecera.php';
?>
<div class="e-grid tres">
    <article class="e-tarjeta"><p class="e-etiqueta">POSTULACIONES ENVIADAS</p><p class="e-metrica"><?= count($postulaciones) ?></p><a href="mis-postulaciones.php">Consultar respuestas →</a></article>
    <article class="e-tarjeta"><p class="e-etiqueta">SOLICITUDES UNIVERSITARIAS</p><p class="e-metrica"><?= count($solicitudes) ?></p><a href="estado-solicitud.php">Revisar solicitudes →</a></article>
    <article class="e-tarjeta"><p class="e-etiqueta">HORAS REGISTRADAS</p><p class="e-metrica"><?= e_horas($horas) ?></p><a href="mis-proyectos.php">Ver mi seguimiento →</a></article>
</div>
<div class="e-lateral e-form-separado">
<section>
    <div class="e-tarjeta azul"><p class="e-etiqueta">UN PROYECTO, MUCHAS POSIBILIDADES</p><h2>Tus conocimientos pueden hacer la diferencia.</h2><p>Explora los proyectos de las organizaciones y encuentra una oportunidad relacionada con tu carrera.</p><a class="e-boton dorado" href="proyectos.php">Buscar proyectos</a></div>
    <?php if ($asignaciones): ?><h2>Tu trabajo en marcha</h2><?php foreach (array_slice($asignaciones,0,2) as $a): ?>
    <article class="e-tarjeta"><div class="e-fila"><h3><?= e_h($a['titulo']) ?></h3><?php e_insignia($a['estado']); ?></div><p class="e-datos"><?= e_h($a['organizacion']) ?></p><progress class="e-progreso" max="<?= (int)$a['horas_estimadas'] ?>" value="<?= (float)$a['horas_registradas'] ?>" aria-label="Horas completadas"></progress><p><?= e_horas($a['horas_registradas']) ?> de <?= (int)$a['horas_estimadas'] ?> horas</p><a href="historial-avances.php?id=<?= (int)$a['id_asignacion'] ?>">Ver seguimiento →</a></article>
    <?php endforeach; endif; ?>
</section>
<aside><section class="e-tarjeta dorada"><h2>Tu recorrido</h2><ol class="e-lista"><li>Completa tu perfil.</li><li>Postúlate a un proyecto.</li><li>Espera la aceptación de la organización.</li><li>Solicita la aprobación universitaria.</li><li>Registra avances, horas y evidencias.</li><li>Envía tu entrega final.</li></ol></section>
<section class="e-tarjeta"><h3>Avisos recientes</h3><?php if (!$avisos): ?><p class="e-ayuda">No tienes avisos nuevos. Revisa también las respuestas de tus postulaciones y solicitudes.</p><?php endif; ?><?php foreach ($avisos as $aviso): ?><div class="e-reciente"><strong><?= e_h($aviso['titulo']) ?></strong><p><?= e_h($aviso['mensaje']) ?></p><small class="e-ayuda"><?= e_fecha($aviso['fecha_creacion']) ?></small></div><?php endforeach; ?></section></aside>
</div>
<?php require __DIR__ . '/partes/pie.php'; ?>
