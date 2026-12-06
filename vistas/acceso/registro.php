<?php
require_once __DIR__ . '/../../config/estudiante.php';
if (isset($_SESSION['usuario']['rol'])) {
    $paneles = ['ESTUDIANTE'=>'estudiante/panel-estudiante.php','ORGANIZACION'=>'organizacion/organizacion-panel.php','UNIVERSIDAD'=>'universidad/universidad-panel.php'];
    if (isset($paneles[$_SESSION['usuario']['rol']])) e_redirigir('vistas/'.$paneles[$_SESSION['usuario']['rol']]);
}
$perfil = null;
$titulo = 'Crea tu cuenta de estudiante';
$subtitulo = 'Conecta tus conocimientos con un proyecto que aporte a tu comunidad.';
$universidades = [];
try { $universidades = e_modelo()->universidades(); }
catch (mysqli_sql_exception $error) { error_log($error->getMessage()); e_mensaje('No se pudieron cargar las universidades. Inténtalo nuevamente más tarde.','error'); }
require __DIR__ . '/../estudiante/partes/cabecera.php';
?>
<div class="e-lateral">
<section class="e-tarjeta dorada">
    <h2>Información de tu cuenta</h2><p class="e-ayuda">Los campos con * son obligatorios.</p>
    <?php if (!$universidades): ?><div class="e-nota">Todavía no hay universidades disponibles. Solicita al encargado que registre tu institución.</div><?php endif; ?>
    <form class="e-form" method="post" action="<?= e_url('controladores/EstudianteControlador.php') ?>" data-guardar>
        <?php e_csrf(); ?><input type="hidden" name="accion" value="registrar">
        <div class="e-campos">
            <div class="e-campo"><label for="nombre">Nombre *</label><input id="nombre" name="nombre" maxlength="100" autocomplete="given-name" required value="<?= e_h(e_anterior('nombre')) ?>"></div>
            <div class="e-campo"><label for="apellidos">Apellidos *</label><input id="apellidos" name="apellidos" maxlength="150" autocomplete="family-name" required value="<?= e_h(e_anterior('apellidos')) ?>"></div>
        </div>
        <div class="e-campos">
            <div class="e-campo"><label for="nombre_usuario">Nombre de usuario *</label><input id="nombre_usuario" name="nombre_usuario" minlength="4" maxlength="50" pattern="[a-zA-Z0-9_.\-]+" autocomplete="username" required value="<?= e_h(e_anterior('nombre_usuario')) ?>"><small>Sin espacios ni tildes. Ejemplo: kendry.navarro</small></div>
            <div class="e-campo"><label for="correo">Correo electrónico *</label><input type="email" id="correo" name="correo" maxlength="150" autocomplete="email" required value="<?= e_h(e_anterior('correo')) ?>"></div>
        </div>
        <div class="e-campos">
            <div class="e-campo"><label for="id_universidad">Universidad *</label><select id="id_universidad" name="id_universidad" required><option value="">Selecciona tu universidad</option><?php foreach ($universidades as $u): ?><option value="<?= (int)$u['id_universidad'] ?>" <?= (string)e_anterior('id_universidad')===(string)$u['id_universidad']?'selected':'' ?>><?= e_h($u['nombre']) ?></option><?php endforeach; ?></select></div>
            <div class="e-campo"><label for="carrera">Carrera *</label><input id="carrera" name="carrera" minlength="2" maxlength="150" required value="<?= e_h(e_anterior('carrera')) ?>"></div>
        </div>
        <div class="e-campo"><label for="telefono">Teléfono</label><input type="tel" id="telefono" name="telefono" maxlength="20" autocomplete="tel" value="<?= e_h(e_anterior('telefono')) ?>"></div>
        <div class="e-campo"><label for="habilidades">Habilidades e intereses</label><textarea id="habilidades" name="habilidades" maxlength="500" placeholder="Cuéntanos qué sabes hacer y en qué te gustaría colaborar."><?= e_h(e_anterior('habilidades')) ?></textarea></div>
        <div class="e-campos">
            <div class="e-campo"><label for="clave">Contraseña *</label><input type="password" id="clave" name="clave" minlength="8" maxlength="72" autocomplete="new-password" required><small>Usa al menos 8 caracteres. Máximo: 72 bytes.</small></div>
            <div class="e-campo"><label for="confirmar_clave">Confirmar contraseña *</label><input type="password" id="confirmar_clave" name="confirmar_clave" minlength="8" maxlength="72" autocomplete="new-password" required></div>
        </div>
        <div><button type="submit" class="e-boton" data-texto="Crear mi cuenta" <?= !$universidades?'disabled':'' ?>>Crear mi cuenta</button></div>
    </form>
</section>
<aside class="e-tarjeta azul"><p class="e-etiqueta">TU PRÓXIMO PASO</p><h2>Encuentra una oportunidad para aportar.</h2><ol class="e-lista"><li>Crea tu cuenta e inicia sesión.</li><li>Busca un proyecto relacionado con tus habilidades.</li><li>Postúlate y espera la respuesta de la organización.</li><li>Solicita la aprobación de tu universidad.</li></ol><a class="e-boton dorado" href="<?= e_url('vistas/acceso/login.php') ?>">Ya tengo una cuenta</a></aside>
</div>
<?php require __DIR__ . '/../estudiante/partes/pie.php'; ?>
