<?php
require __DIR__ . '/partes/inicio.php';
$pagina='solicitudes'; $titulo='Solicitar aprobación universitaria';
$subtitulo='Envía las actividades y los documentos del proyecto que la organización ya aceptó.';
$postulaciones=$modelo->postulaciones($perfil['id_estudiante']);
$disponibles=array_values(array_filter($postulaciones,function($p){ return $p['estado']==='ACEPTADA' && (!$p['id_solicitud'] || ($p['estado_solicitud']==='RECHAZADA' && !$p['id_asignacion'])); }));
$seleccion=null;
if (isset($_GET['postulacion'])) {
    try { $id=e_entero($_GET,'postulacion'); } catch (DomainException $error) { e_no_encontrado(); }
    foreach ($disponibles as $p) if ((int)$p['id_postulacion']===$id) $seleccion=$p;
    if (!$seleccion) e_no_encontrado();
} elseif ($disponibles) { $seleccion=$disponibles[0]; }
$solicitud=$seleccion && $seleccion['id_solicitud'] ? $modelo->solicitud($seleccion['id_solicitud'],$perfil['id_estudiante']) : null;
$documentos=$solicitud ? $modelo->documentos($solicitud['id_solicitud'],$perfil['id_estudiante']) : [];
if ($solicitud) $titulo='Corregir solicitud universitaria';
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$seleccion): ?><div class="e-vacio"><h2>No tienes solicitudes por enviar</h2><p>Primero necesitas una postulación aceptada por la organización. Las solicitudes pendientes o aprobadas se consultan en Mis solicitudes.</p><div class="e-acciones"><a class="e-boton" href="mis-postulaciones.php">Ver postulaciones</a><a class="e-boton secundario" href="estado-solicitud.php">Ver solicitudes</a></div></div>
<?php else: ?>
<section class="e-tarjeta"><form method="get" class="e-filtros"><div class="e-campo"><label for="postulacion">Proyecto</label><select id="postulacion" name="postulacion"><?php foreach ($disponibles as $p): ?><option value="<?= (int)$p['id_postulacion'] ?>" <?= $p['id_postulacion']===$seleccion['id_postulacion']?'selected':'' ?>><?= e_h($p['titulo']) ?></option><?php endforeach; ?></select></div><div><button class="e-boton secundario" type="submit">Seleccionar proyecto</button></div></form></section>
<div class="e-lateral"><section class="e-tarjeta dorada"><h2><?= e_h($seleccion['titulo']) ?></h2><p><?= e_h($seleccion['organizacion']) ?></p>
<?php if ($solicitud): ?><div class="e-nota"><strong>Observación de la universidad</strong><br><?= e_h($solicitud['motivo_respuesta'] ?: 'Revisa tu propuesta y envíala nuevamente.') ?></div><?php endif; ?>
<form class="e-form" method="post" action="<?= e_url('controladores/EstudianteControlador.php') ?>" enctype="multipart/form-data" data-guardar>
<?php e_csrf(); ?><input type="hidden" name="accion" value="solicitud"><input type="hidden" name="id_postulacion" value="<?= (int)$seleccion['id_postulacion'] ?>">
<div class="e-campo"><label for="actividades_propuestas">Actividades que realizarás *</label><textarea id="actividades_propuestas" name="actividades_propuestas" minlength="10" maxlength="6000" required><?= e_h(e_anterior('actividades_propuestas',$solicitud['actividades_propuestas'] ?? '')) ?></textarea></div>
<div class="e-campo"><label for="horas_estimadas">Horas estimadas de TCU *</label><input type="number" id="horas_estimadas" name="horas_estimadas" min="1" max="1000" step="1" required value="<?= e_h(e_anterior('horas_estimadas',$solicitud['horas_estimadas'] ?? 150)) ?>"></div>
<?php if ($documentos): ?><div><h3>Documentos actuales</h3><p class="e-ayuda">Conserva los documentos correctos y marca los que deseas quitar.</p><ul class="e-documentos"><?php foreach ($documentos as $d): ?><li><a href="<?= e_url('controladores/DescargaControlador.php?tipo=documento&id='.(int)$d['id_documento']) ?>"><?= e_h($d['nombre_archivo']) ?></a><label><input type="checkbox" name="quitar_documentos[]" value="<?= (int)$d['id_documento'] ?>"> Quitar</label></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="e-campo"><label for="documentos"><?= $documentos?'Agregar o reemplazar documentos':'Documentos de apoyo *' ?></label><input type="file" id="documentos" name="documentos[]" multiple accept=".pdf,.png,.jpg,.jpeg,.docx,.zip" <?= !$documentos?'required':'' ?>><small>Hasta tres documentos en total, de máximo 2 MB cada uno. PDF, PNG, JPG, DOCX o ZIP. Si hay un error, vuelve a seleccionar los archivos.</small></div>
<div class="e-acciones"><button class="e-boton" type="submit" data-texto="Enviar solicitud"><?= $solicitud?'Reenviar solicitud corregida':'Enviar solicitud' ?></button><a href="estado-solicitud.php">Volver a mis solicitudes</a></div>
</form></section><aside class="e-tarjeta azul"><p class="e-etiqueta">UNIVERSIDAD QUE REVISARÁ TU PROPUESTA</p><h2><?= e_h($perfil['universidad']) ?></h2><p><?= e_h($perfil['nombre'].' '.$perfil['apellidos']) ?></p><p><?= e_h($perfil['carrera']) ?></p><hr class="e-separador"><p>Revisa tus actividades y adjunta documentos legibles. Podrás consultar la respuesta y sus observaciones desde tu cuenta.</p></aside></div>
<?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
