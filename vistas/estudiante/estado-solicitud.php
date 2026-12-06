<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Mis solicitudes universitarias'; $pagina='solicitudes'; $subtitulo='Consulta el estado, los documentos enviados y las observaciones de tu universidad.';
$solicitudes=$modelo->solicitudes($perfil['id_estudiante']);
require __DIR__ . '/partes/cabecera.php';
?>
<div class="e-acciones" style="margin:0 0 24px"><a class="e-boton" href="solicitar-aprobacion.php">Preparar una solicitud</a></div>
<?php if (!$solicitudes): ?><div class="e-vacio"><h2>Todavía no has enviado solicitudes</h2><p>Después de que una organización acepte tu postulación, podrás solicitar la aprobación de tu universidad.</p><a href="mis-postulaciones.php">Consultar mis postulaciones</a></div><?php endif; ?>
<?php foreach ($solicitudes as $s): $documentos=$modelo->documentos($s['id_solicitud'],$perfil['id_estudiante']); ?>
<article class="e-tarjeta dorada" id="solicitud-<?= (int)$s['id_solicitud'] ?>"><div class="e-fila"><h2><?= e_h($s['titulo']) ?></h2><?php e_insignia($s['estado']); ?></div><div class="e-datos"><span>Solicitud #<?= (int)$s['id_solicitud'] ?></span><span><?= e_h($s['universidad']) ?></span><span>Enviada: <?= e_fecha($s['fecha_envio']) ?></span><span><?= (int)$s['horas_estimadas'] ?> horas propuestas</span></div><p><strong>Organización:</strong> <?= e_h($s['organizacion']) ?></p><p class="e-texto"><strong>Actividades:</strong> <?= e_h($s['actividades_propuestas']) ?></p>
<?php if ($s['motivo_respuesta']): ?><div class="e-nota"><strong>Última observación de la universidad</strong><br><?= e_h($s['motivo_respuesta']) ?><?php if ($s['fecha_respuesta']): ?><br>Respondida el <?= e_fecha($s['fecha_respuesta']) ?><?php endif; ?></div><?php endif; ?>
<?php if ($s['estado']==='PENDIENTE'): ?><p class="e-ayuda">La solicitud está esperando revisión. Las observaciones anteriores, si existen, se conservan como referencia.</p><?php endif; ?>
<ul class="e-documentos"><?php foreach ($documentos as $d): ?><li><a href="<?= e_url('controladores/DescargaControlador.php?tipo=documento&id='.(int)$d['id_documento']) ?>"><?= e_h($d['nombre_archivo']) ?></a><small class="e-ayuda">Documento adjunto</small></li><?php endforeach; ?></ul>
<?php if ($s['estado']==='RECHAZADA' && !$s['id_asignacion']): ?><a class="e-boton" href="solicitar-aprobacion.php?postulacion=<?= (int)$s['id_postulacion'] ?>">Corregir y reenviar solicitud</a><?php elseif ($s['estado']==='APROBADA' && $s['id_asignacion']): ?><a class="e-boton" href="historial-avances.php?id=<?= (int)$s['id_asignacion'] ?>">Continuar con mi TCU</a><?php elseif ($s['estado']==='APROBADA'): ?><div class="e-nota">La aprobación está registrada. Tu proyecto aparecerá en Mi TCU cuando la universidad cree la asignación.</div><?php endif; ?>
</article><?php endforeach; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
