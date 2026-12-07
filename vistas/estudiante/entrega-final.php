<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Entrega final'; $pagina='tcu'; $subtitulo='Comparte los resultados de tu proyecto y consulta las observaciones de su revisión.';
$asignaciones=$modelo->asignaciones($perfil['id_estudiante']); $asignacion=null;
if (isset($_GET['id'])) {
    try { $id=e_entero($_GET,'id'); } catch (DomainException $error) { e_no_encontrado(); }
    $asignacion=$modelo->asignacion($id,$perfil['id_estudiante']); if (!$asignacion) e_no_encontrado();
} elseif ($asignaciones) { $asignacion=$asignaciones[0]; }
$entrega=$asignacion ? $modelo->entrega($asignacion['id_asignacion'],$perfil['id_estudiante']) : null;
$corregir=$entrega && ($entrega['estado_revision_org']==='RECHAZADO' || $entrega['estado_revision_uni']==='RECHAZADO');
$horasCompletas=$asignacion && round((float)$asignacion['horas_registradas']*100)>=(int)$asignacion['horas_estimadas']*100;
$puedeEnviar=$asignacion && $asignacion['estado_solicitud']==='APROBADA' && $asignacion['estado']!=='FINALIZADO' && $horasCompletas && (!$entrega || $corregir);
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$asignacion): ?><div class="e-vacio"><h2>Aún no tienes proyectos asignados</h2><a class="e-boton" href="mis-proyectos.php">Volver a Mi TCU</a></div>
<?php else: ?>
<section class="e-tarjeta"><h2><?= e_h($asignacion['titulo']) ?></h2><p><?= e_h($asignacion['organizacion']) ?></p><p>Horas completadas: <strong><?= e_horas($asignacion['horas_registradas']) ?> de <?= (int)$asignacion['horas_estimadas'] ?></strong></p><div class="e-acciones"><a href="historial-avances.php?id=<?= (int)$asignacion['id_asignacion'] ?>">Consultar historial</a><a href="mis-proyectos.php">Cambiar de proyecto</a></div></section>
<?php if ($entrega): ?>
<section class="e-tarjeta dorada"><div class="e-fila"><h2>Última entrega enviada</h2><span class="e-ayuda"><?= e_fecha($entrega['fecha_entrega']) ?></span></div><p class="e-texto"><?= e_h($entrega['descripcion_resultados']) ?></p><a class="e-boton secundario" href="<?= e_url('controladores/DescargaControlador.php?tipo=entrega&id='.(int)$entrega['id_entrega']) ?>">Descargar <?= e_h($entrega['nombre_archivo']) ?></a><hr class="e-separador">
<div class="e-grid"><div><h3>Organización</h3><?php e_insignia($entrega['estado_revision_org']); ?><p class="e-nota"><?= e_h($entrega['observacion_org'] ?: 'Sin observaciones registradas.') ?></p></div><div><h3>Universidad</h3><?php e_insignia($entrega['estado_revision_uni']); ?><p class="e-nota"><?= e_h($entrega['observacion_uni'] ?: 'Sin observaciones registradas.') ?></p></div></div>
<?php if ($corregir): ?><p>Revisa las observaciones y envía una versión corregida. El nuevo archivo deberá ser revisado nuevamente por ambas partes.</p><?php else: ?><p class="e-ayuda">Las observaciones anteriores se conservan como referencia cuando se reenvía una corrección.</p><?php endif; ?>
</section><?php endif; ?>
<?php if (!$horasCompletas): ?><div class="e-nota">Antes de enviar la entrega final, debes registrar las horas aprobadas del proyecto y sus evidencias.</div><?php endif; ?>
<?php if ($puedeEnviar): ?>
<section class="e-tarjeta"><h2><?= $corregir?'Enviar entrega corregida':'Preparar entrega final' ?></h2>
<form class="e-form" method="post" action="<?= e_url('controladores/EstudianteControlador.php') ?>" enctype="multipart/form-data" data-guardar>
<?php e_csrf(); ?><input type="hidden" name="accion" value="entrega"><input type="hidden" name="id_asignacion" value="<?= (int)$asignacion['id_asignacion'] ?>">
<div class="e-campo"><label for="descripcion_resultados">Resultados del proyecto *</label><textarea id="descripcion_resultados" name="descripcion_resultados" minlength="10" maxlength="10000" required><?= e_h(e_anterior('descripcion_resultados',$entrega['descripcion_resultados'] ?? '')) ?></textarea></div>
<div class="e-campo"><label for="archivo_final">Archivo de la entrega final *</label><input type="file" id="archivo_final" name="archivo_final" accept=".pdf,.png,.jpg,.jpeg,.docx,.zip" required><small>PDF, PNG, JPG, DOCX o ZIP. Máximo 2 MB. Puedes comprimir el trabajo en un ZIP.</small></div>
<div><button class="e-boton" type="submit" data-texto="Enviar entrega final"><?= $corregir?'Reenviar entrega corregida':'Enviar entrega final' ?></button></div>
</form></section>
<?php elseif ($entrega && !$corregir): ?><div class="e-nota"><?= $entrega['estado_revision_org']==='APROBADO' && $entrega['estado_revision_uni']==='APROBADO' ? 'La entrega cuenta con ambas aprobaciones. La universidad gestiona el cierre del proyecto.' : 'Tu entrega está en revisión. Podrás reemplazarla si se solicita una corrección.' ?></div><?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
