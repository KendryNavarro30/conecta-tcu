<?php
require __DIR__ . '/partes/inicio.php';
try { $id=e_entero($_GET,'id'); } catch (DomainException $error) { e_no_encontrado(); }
$proyecto=$modelo->proyecto($id,$perfil['id_estudiante']); if (!$proyecto) e_no_encontrado();
$titulo=$proyecto['titulo']; $pagina='proyectos'; $subtitulo=$proyecto['organizacion'];
$cupos=max(0,(int)$proyecto['cupos']-(int)$proyecto['ocupados']);
require __DIR__ . '/partes/cabecera.php';
?>
<div class="e-lateral"><section>
<article class="e-tarjeta"><div class="e-fila"><h2>Acerca del proyecto</h2><?php e_insignia($proyecto['estado']); ?></div><div class="e-datos"><span><?= e_h($proyecto['area']) ?></span><span><?= e_h($proyecto['modalidad']) ?></span><span><?= e_h($proyecto['ubicacion']) ?></span></div><p class="e-texto"><?= e_h($proyecto['descripcion_necesidad']) ?></p><hr class="e-separador"><h3>Actividades propuestas</h3><p class="e-texto"><?= e_h($proyecto['actividades_propuestas'] ?: 'Las actividades se coordinarán con la organización.') ?></p><h3>Requisitos</h3><p class="e-texto"><?= e_h($proyecto['requisitos'] ?: 'Consulta los requisitos con la organización.') ?></p></article>
<?php if ($proyecto['mi_estado']): ?><div class="e-tarjeta"><h2>Ya enviaste una postulación</h2><p>Estado actual: <?php e_insignia($proyecto['mi_estado']); ?></p><a class="e-boton" href="mis-postulaciones.php">Consultar respuesta</a></div>
<?php elseif ($proyecto['estado']==='PUBLICADO' && $cupos>0): ?>
<section class="e-tarjeta dorada" id="postular"><h2>Postularme a este proyecto</h2><p>Cuéntale a la organización por qué te interesa participar.</p>
<form class="e-form" action="<?= e_url('controladores/EstudianteControlador.php') ?>" method="post" data-guardar>
<?php e_csrf(); ?><input type="hidden" name="accion" value="postular"><input type="hidden" name="id_proyecto" value="<?= (int)$id ?>">
<div class="e-campo"><label for="motivacion">Motivación *</label><textarea id="motivacion" name="motivacion" minlength="10" maxlength="3000" required><?= e_h(e_anterior('motivacion')) ?></textarea></div>
<div class="e-campo"><label for="disponibilidad">Disponibilidad *</label><input id="disponibilidad" name="disponibilidad" minlength="3" maxlength="255" required placeholder="Ejemplo: lunes y miércoles por la tarde" value="<?= e_h(e_anterior('disponibilidad')) ?>"></div>
<div><button class="e-boton" type="submit" data-texto="Enviar postulación">Enviar postulación</button></div></form></section>
<?php else: ?><div class="e-nota">Este proyecto no recibe postulaciones en este momento.</div><?php endif; ?>
</section><aside class="e-tarjeta azul"><p class="e-etiqueta">ORGANIZACIÓN BENEFICIADA</p><h2><?= e_h($proyecto['organizacion']) ?></h2><p><?= e_h($proyecto['descripcion_org']) ?></p><p><strong><?= $cupos ?></strong> cupo(s) disponible(s)</p><a class="e-boton dorado" href="proyectos.php">Volver a proyectos</a></aside></div>
<?php require __DIR__ . '/partes/pie.php'; ?>
