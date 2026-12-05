<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Perfil de la organización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" href="../../css/organizacion.css">
</head>
<body class="org-pagina">
    <header class="encabezado">
        <div class="container barra">
            <a class="marca" href="../../index.html">Conecta <strong>TCU</strong></a>
            <p class="org-rol">ESPACIO DE ORGANIZACIÓN</p>
            <div class="org-cuenta">
                <a class="org-avatar" href="organizacion-perfil.php" aria-label="Ver perfil de Fundación Puentes">FP</a>
                <div><a href="organizacion-perfil.php">Fundación Puentes</a><span>Organización de ejemplo</span></div>
            </div>
        </div>
    </header>
    <nav class="org-navegacion" aria-label="Opciones de la organización">
        <div class="container org-enlaces">
                <a href="organizacion-panel.php">Resumen</a>
                <a href="organizacion-publicar.php">Publicar proyecto</a>
                <a href="organizacion-proyectos.php">Mis proyectos</a>
                <a href="organizacion-postulaciones.php">Postulaciones</a>
                <a href="organizacion-perfil.php" class="org-activo" aria-current="page">Mi organización</a>
        </div>
    </nav>
    <main class="container org-contenido" id="contenido">
        <div class="org-titulo-pagina">
            <div><p class="etiqueta">TU ORGANIZACIÓN EN CONECTA TCU</p><h1>Perfil de la organización</h1><p class="org-descripcion">Mantené clara la información que permite a los estudiantes conocer su propósito.</p></div>
            
        </div>
        <div class="row">
            <section class="col-sm-8"><div class="card org-tarjeta"><div class="card-body">
                <h2>Información de contacto</h2><p class="org-descripcion"> Actualiza la información de contacto de tu organización.</p>
                <form id="org-form-perfil">
                    <input type="hidden" name="csrf_token"
                     value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
                    <div class="org-campo"><label class="form-label" for="org-perfil-nombre">Nombre de la organización</label><input class="form-control" id="org-perfil-nombre" name="nombre" maxlength="100" value="Fundación Puentes" required></div>
                    <div class="row">
                        <div class="col-sm-6 org-campo"><label class="form-label" for="org-perfil-tipo">Tipo de organización</label><select class="form-select" id="org-perfil-tipo" name="tipo" required><option value="Fundación">Fundación</option><option value="Asociación">Asociación</option><option value="Institución comunitaria">Institución comunitaria</option></select></div>
                        <div class="col-sm-6 org-campo"><label class="form-label" for="org-perfil-encargado">Persona encargada</label><input class="form-control" id="org-perfil-encargado" name="encargado" maxlength="100" value="María Vargas" required></div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 org-campo"><label class="form-label" for="org-perfil-correo">Correo electrónico</label><input class="form-control" id="org-perfil-correo" name="correo" type="email" maxlength="120" value="contacto@example.org" required></div>
                        <div class="col-sm-5 org-campo"><label class="form-label" for="org-perfil-telefono">Teléfono</label><input class="form-control" id="org-perfil-telefono" name="telefono" type="tel" maxlength="8" value="22223333" required><p class="ayuda">8 dígitos, sin espacios ni guiones.</p></div>
                    </div>
                    <div class="org-campo"><label class="form-label" for="org-perfil-direccion">Ubicación</label><input class="form-control" id="org-perfil-direccion" name="direccion" maxlength="160" value="San José, Costa Rica" required></div>
                    <div class="org-campo"><label class="form-label" for="org-perfil-descripcion">Descripción de la organización</label><textarea class="form-control" id="org-perfil-descripcion" name="descripcion" rows="4" maxlength="800" required>Promovemos oportunidades de aprendizaje y apoyo comunitario mediante proyectos sociales y tecnológicos.</textarea></div>
                    <p class="org-mensaje" id="org-mensaje-perfil" role="status" aria-live="polite"></p>
                    <button class="btn btn-primary" id="org-boton-perfil" type="submit" disabled>
                     Guardar cambios
                    </button>
                </form>
            </div></div></section>
            <aside class="col-sm-4"><section class="org-resumen-perfil" aria-labelledby="org-vista-nombre"><p class="org-avatar org-avatar-grande" aria-hidden="true">O</p><p class="etiqueta">ASÍ SE PRESENTA TU ORGANIZACIÓN</p><h2 id="org-vista-nombre">Fundación Puentes</h2><p class="org-tipo-perfil" id="org-vista-tipo">Fundación</p><p id="org-vista-descripcion">Promovemos oportunidades de aprendizaje y apoyo comunitario mediante proyectos sociales y tecnológicos.</p><div class="org-contacto"><p id="org-vista-encargado">María Vargas</p><p id="org-vista-correo">contacto@example.org</p><p id="org-vista-telefono">22223333</p><p id="org-vista-direccion">San José, Costa Rica</p></div></section></aside>
        </div>
        
    </main>
    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>
    <script src="../../js/organizacion.js"></script>
</body>
</html>
