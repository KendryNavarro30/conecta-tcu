<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Historial de avances'; $pagina='tcu'; $subtitulo='Consulta las actividades registradas y descarga las evidencias de tu proyecto.';
$asignaciones=$modelo->asignaciones($perfil['id_estudiante']); $asignacion=null;
if (isset($_GET['id'])) {
    try { $id=e_entero($_GET,'id'); } catch (DomainException $error) { e_no_encontrado(); }
    $asignacion=$modelo->asignacion($id,$perfil['id_estudiante']); if (!$asignacion) e_no_encontrado();
} elseif ($asignaciones) { $asignacion=$asignaciones[0]; }
$avances=$asignacion ? $modelo->avances($asignacion['id_asignacion'],$perfil['id_estudiante']) : [];
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$asignacion): ?><div class="e-vacio"><h2>Aún no tienes proyectos asignados</h2><a class="e-boton" href="mis-proyectos.php">Volver a Mi TCU</a></div>
<?php else: ?>
<section class="e-tarjeta"><form class="e-filtros" method="get"><div class="e-campo"><label for="id">Proyecto asignado</label><select id="id" name="id"><?php foreach ($asignaciones as $a): ?><option value="<?= (int)$a['id_asignacion'] ?>" <?= $a['id_asignacion']===$asignacion['id_asignacion']?'selected':'' ?>><?= e_h($a['titulo']) ?></option><?php endforeach; ?></select></div><div><button class="e-boton secundario" type="submit">Consultar</button></div></form><hr class="e-separador"><div class="e-fila"><h2><?= e_h($asignacion['titulo']) ?></h2><span class="e-total"><?= e_horas($asignacion['horas_registradas']) ?> / <?= (int)$asignacion['horas_estimadas'] ?> horas</span></div><progress class="e-progreso" max="<?= (int)$asignacion['horas_estimadas'] ?>" value="<?= (float)$asignacion['horas_registradas'] ?>" aria-label="Horas completadas"></progress><div class="e-acciones"><?php if ($modelo->permiteAvance($asignacion)): ?><a class="e-boton" href="registrar-avance.php?id=<?= (int)$asignacion['id_asignacion'] ?>">Registrar avance</a><?php endif; ?><a class="e-boton secundario" href="entrega-final.php?id=<?= (int)$asignacion['id_asignacion'] ?>">Entrega final</a></div></section>
<?php if (!$avances): ?><div class="e-vacio"><h2>Todavía no hay avances registrados</h2><p>Registra tu primera actividad para comenzar a sumar las horas de tu proyecto.</p></div><?php endif; ?>
<?php foreach ($avances as $a): ?><article class="e-tarjeta"><div class="e-fila"><h2><?= e_h($a['titulo']) ?></h2><span class="e-estado en_curso"><?= e_horas($a['horas']) ?> horas</span></div><p class="e-datos">Fecha del avance: <?= e_fecha($a['fecha_registro']) ?></p><p class="e-texto"><?= e_h($a['descripcion']) ?></p><?php if ($a['ruta_evidencia']): ?><a class="e-boton secundario" href="<?= e_url('controladores/DescargaControlador.php?tipo=avance&id='.(int)$a['id_avance']) ?>">Descargar <?= e_h($a['nombre_archivo']) ?></a><?php endif; ?></article><?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
