<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Mis postulaciones'; $pagina='postulaciones'; $subtitulo='Consulta las respuestas de las organizaciones y continúa con la aprobación de tu universidad.';
$postulaciones=$modelo->postulaciones($perfil['id_estudiante']);
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$postulaciones): ?><div class="e-vacio"><h2>Todavía no has enviado postulaciones</h2><p>Busca un proyecto y cuéntale a la organización cómo te gustaría aportar.</p><a class="e-boton" href="proyectos.php">Buscar proyectos</a></div><?php endif; ?>
<?php foreach ($postulaciones as $p): ?>
<article class="e-tarjeta"><div class="e-fila"><h2><?= e_h($p['titulo']) ?></h2><?php e_insignia($p['estado']); ?></div><div class="e-datos"><span><?= e_h($p['organizacion']) ?></span><span>Enviada el <?= e_fecha($p['fecha_postulacion']) ?></span><?php if ($p['fecha_decision']): ?><span>Respuesta: <?= e_fecha($p['fecha_decision']) ?></span><?php endif; ?></div>
<p class="e-texto"><strong>Tu motivación:</strong> <?= e_h($p['motivacion']) ?></p><p><strong>Disponibilidad:</strong> <?= e_h($p['disponibilidad']) ?></p>
<?php if ($p['observacion_org']): ?><div class="e-nota"><strong>Respuesta de la organización</strong><br><?= e_h($p['observacion_org']) ?></div><?php elseif ($p['estado']==='PENDIENTE'): ?><p class="e-ayuda">La organización todavía no ha registrado una respuesta.</p><?php endif; ?>
<div class="e-acciones"><a class="e-boton secundario" href="detalle-proyecto.php?id=<?= (int)$p['id_proyecto'] ?>">Ver proyecto</a>
<?php if ($p['estado']==='ACEPTADA' && (!$p['id_solicitud'] || $p['estado_solicitud']==='RECHAZADA')): ?><a class="e-boton" href="solicitar-aprobacion.php?postulacion=<?= (int)$p['id_postulacion'] ?>"><?= $p['id_solicitud']?'Corregir solicitud':'Solicitar aprobación universitaria' ?></a><?php elseif ($p['id_solicitud']): ?><a class="e-boton" href="estado-solicitud.php#solicitud-<?= (int)$p['id_solicitud'] ?>">Ver solicitud universitaria</a><?php endif; ?>
</div></article>
<?php endforeach; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
