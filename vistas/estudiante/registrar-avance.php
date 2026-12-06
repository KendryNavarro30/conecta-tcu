<?php
require __DIR__ . '/partes/inicio.php';
$titulo='Registrar avance'; $pagina='tcu'; $subtitulo='Describe lo que realizaste, registra tus horas y adjunta una evidencia de tu trabajo.';
$asignaciones=$modelo->asignaciones($perfil['id_estudiante']); $asignacion=null;
if (isset($_GET['id'])) {
    try { $id=e_entero($_GET,'id'); } catch (DomainException $error) { e_no_encontrado(); }
    $asignacion=$modelo->asignacion($id,$perfil['id_estudiante']); if (!$asignacion) e_no_encontrado();
} else { foreach ($asignaciones as $a) if ($modelo->permiteAvance($a)) { $asignacion=$a; break; } }
require __DIR__ . '/partes/cabecera.php';
?>
<?php if (!$asignacion || !$modelo->permiteAvance($asignacion)): ?><div class="e-vacio"><h2>No tienes un proyecto disponible para registrar avances</h2><p>Necesitas una asignación aprobada y que su entrega final no esté esperando revisión ni finalizada.</p><a class="e-boton" href="mis-proyectos.php">Volver a Mi TCU</a></div>
<?php else: $inicio=$asignacion['fecha_inicio'] ?: substr($asignacion['fecha_asignacion'],0,10); ?>
<div class="e-lateral"><section class="e-tarjeta dorada"><h2><?= e_h($asignacion['titulo']) ?></h2>
<form class="e-form" action="<?= e_url('controladores/EstudianteControlador.php') ?>" method="post" enctype="multipart/form-data" data-guardar>
<?php e_csrf(); ?><input type="hidden" name="accion" value="avance"><input type="hidden" name="id_asignacion" value="<?= (int)$asignacion['id_asignacion'] ?>">
<div class="e-campo"><label for="titulo">Título del avance *</label><input id="titulo" name="titulo" minlength="3" maxlength="150" required value="<?= e_h(e_anterior('titulo')) ?>" placeholder="Ejemplo: Diseño de las pantallas principales"></div>
<div class="e-campo"><label for="descripcion">Actividades realizadas *</label><textarea id="descripcion" name="descripcion" minlength="10" maxlength="6000" required><?= e_h(e_anterior('descripcion')) ?></textarea></div>
<div class="e-campos"><div class="e-campo"><label for="fecha">Fecha del avance *</label><input type="date" id="fecha" name="fecha" min="<?= e_h($inicio) ?>" max="<?= date('Y-m-d') ?>" value="<?= e_h(e_anterior('fecha',date('Y-m-d'))) ?>" required></div><div class="e-campo"><label for="horas">Horas realizadas *</label><input type="number" id="horas" name="horas" min="0.01" max="24" step="0.01" required value="<?= e_h(e_anterior('horas')) ?>"><small>Hasta 24 horas por día, sin superar el total aprobado.</small></div></div>
<div class="e-campo"><label for="evidencia">Evidencia del avance *</label><input type="file" id="evidencia" name="evidencia" accept=".pdf,.png,.jpg,.jpeg,.docx,.zip" required><small>PDF, PNG, JPG, DOCX o ZIP. Máximo 2 MB.</small></div>
<div class="e-acciones"><button class="e-boton" type="submit" data-texto="Registrar avance">Registrar avance</button><a href="historial-avances.php?id=<?= (int)$asignacion['id_asignacion'] ?>">Ver historial</a></div>
</form></section><aside class="e-tarjeta azul"><p class="e-etiqueta">TU PROGRESO</p><h2><?= e_horas($asignacion['horas_registradas']) ?> de <?= (int)$asignacion['horas_estimadas'] ?> horas</h2><p><?= e_h($asignacion['organizacion']) ?></p><progress class="e-progreso" value="<?= (float)$asignacion['horas_registradas'] ?>" max="<?= (int)$asignacion['horas_estimadas'] ?>" aria-label="Horas completadas"></progress><p>Horas pendientes: <?= e_horas(max(0,$asignacion['horas_estimadas']-$asignacion['horas_registradas'])) ?></p><a class="e-boton dorado" href="mis-proyectos.php">Volver a Mi TCU</a></aside></div>
<?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
