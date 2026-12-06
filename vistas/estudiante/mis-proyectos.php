<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Mi TCU'; $pagina='tcu'; $subtitulo='Lleva el seguimiento de tus proyectos asignados, tus horas y la entrega final.';
$asignaciones=$modelo->asignaciones($perfil['id_estudiante']);
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$asignaciones): ?><div class="e-vacio"><h2>Aún no tienes proyectos asignados</h2><p>Tu proyecto aparecerá aquí cuando la universidad apruebe la solicitud y registre la asignación.</p><a class="e-boton" href="estado-solicitud.php">Consultar solicitudes</a></div><?php endif; ?>
<?php foreach ($asignaciones as $a): ?>
<article class="e-tarjeta dorada"><div class="e-fila"><h2><?= e_h($a['titulo']) ?></h2><?php e_insignia($a['estado']); ?></div><div class="e-datos"><span><?= e_h($a['organizacion']) ?></span><span>Inicio: <?= e_fecha($a['fecha_inicio'] ?: $a['fecha_asignacion']) ?></span><span><?= e_h($a['modalidad']) ?></span></div><p class="e-texto"><?= e_h($a['actividades_propuestas']) ?></p>
<progress class="e-progreso" max="<?= (int)$a['horas_estimadas'] ?>" value="<?= (float)$a['horas_registradas'] ?>" aria-label="Horas completadas"></progress><p><strong><?= e_horas($a['horas_registradas']) ?></strong> de <?= (int)$a['horas_estimadas'] ?> horas registradas</p>
<?php if ($a['id_entrega']): ?><div class="e-datos"><span>Revisión de la organización: <?php e_insignia($a['estado_revision_org']); ?></span><span>Revisión de la universidad: <?php e_insignia($a['estado_revision_uni']); ?></span></div><?php endif; ?>
<div class="e-acciones"><?php if ($modelo->permiteAvance($a)): ?><a class="e-boton" href="registrar-avance.php?id=<?= (int)$a['id_asignacion'] ?>">Registrar avance</a><?php endif; ?><a class="e-boton secundario" href="historial-avances.php?id=<?= (int)$a['id_asignacion'] ?>">Ver historial</a><a class="e-boton secundario" href="entrega-final.php?id=<?= (int)$a['id_asignacion'] ?>"><?= $a['id_entrega']?'Consultar entrega final':'Preparar entrega final' ?></a></div></article>
<?php endforeach; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
