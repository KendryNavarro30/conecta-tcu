<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Encuentra tu próximo proyecto'; $pagina='proyectos'; $subtitulo='Busca una oportunidad relacionada con tus habilidades y con la forma en que deseas colaborar.';
try {
    $busqueda=e_texto($_GET,'buscar','Búsqueda',0,150); $area=e_texto($_GET,'area','Área',0,100); $modalidad=e_texto($_GET,'modalidad','Modalidad',0,30);
} catch (DomainException $error) {
    http_response_code(400); e_mensaje('Revisa los filtros de búsqueda.','error'); $busqueda=''; $area=''; $modalidad='';
}
$proyectos=$modelo->proyectos($perfil['id_estudiante'],$busqueda,$area,$modalidad);
$areas=$modelo->filtros('area'); $modalidades=$modelo->filtros('modalidad');
require __DIR__ . '/partes/cabecera.php';
?>
<section class="e-tarjeta"><form class="e-filtros" method="get">
<div class="e-campo"><label for="buscar">¿Qué te gustaría hacer?</label><input type="search" id="buscar" name="buscar" maxlength="150" value="<?= e_h($busqueda) ?>" placeholder="Proyecto, organización o palabra clave"></div>
<div class="e-campo"><label for="area">Área</label><select id="area" name="area"><option value="">Todas las áreas</option><?php foreach ($areas as $a): ?><option <?= $area===$a['valor']?'selected':'' ?>><?= e_h($a['valor']) ?></option><?php endforeach; ?></select></div>
<div class="e-campo"><label for="modalidad">Modalidad</label><select id="modalidad" name="modalidad"><option value="">Todas</option><?php foreach ($modalidades as $m): ?><option <?= $modalidad===$m['valor']?'selected':'' ?>><?= e_h($m['valor']) ?></option><?php endforeach; ?></select></div><button class="e-boton" type="submit">Buscar</button>
</form><div class="e-acciones"><small class="e-ayuda"><?= count($proyectos) ?> proyecto(s) encontrado(s).</small><a href="proyectos.php">Limpiar filtros</a></div></section>
<?php if (!$proyectos): ?><div class="e-vacio"><h2>No hay proyectos para mostrar</h2><p>Prueba otra búsqueda o vuelve más tarde para consultar nuevas oportunidades.</p></div><?php endif; ?>
<div class="e-grid"><?php foreach ($proyectos as $p): $cupos=max(0,(int)$p['cupos']-(int)$p['ocupados']); ?>
<article class="e-tarjeta dorada"><div class="e-fila"><p class="e-etiqueta"><?= e_h($p['area']) ?></p><?php e_insignia($p['estado']); ?></div><h2><?= e_h($p['titulo']) ?></h2><p><strong><?= e_h($p['organizacion']) ?></strong></p><p><?= e_h($p['descripcion_necesidad']) ?></p><div class="e-datos"><span><?= e_h($p['modalidad']) ?></span><span><?= e_h($p['ubicacion'] ?: 'Ubicación por coordinar') ?></span><span><?= $cupos ?> cupo(s) disponible(s)</span></div><?php if ($p['mi_estado']): ?><p>Tu postulación: <?php e_insignia($p['mi_estado']); ?></p><?php endif; ?><a class="e-boton" href="detalle-proyecto.php?id=<?= (int)$p['id_proyecto'] ?>">Ver proyecto</a></article>
<?php endforeach; ?></div>
<?php require __DIR__ . '/partes/pie.php'; ?>
