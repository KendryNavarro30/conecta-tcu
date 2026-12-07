<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Publicar proyecto</title>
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
                <a href="organizacion-publicar.php" class="org-activo" aria-current="page">Publicar proyecto</a>
                <a href="organizacion-proyectos.php">Mis proyectos</a>
                <a href="organizacion-postulaciones.php">Postulaciones</a>
                <a href="organizacion-perfil.php">Mi organización</a>
        </div>
    </nav>
    <main class="container org-contenido" id="contenido">
        <div class="org-titulo-pagina">
            <div><p class="etiqueta">UNA NECESIDAD, UNA OPORTUNIDAD</p><h1>Publicar un proyecto</h1><p class="org-descripcion">Contanos qué necesita tu organización y cómo pueden aportar los estudiantes.</p></div>
            
        </div>
        <div class="row">
            <section class="col-sm-8">
                <div class="card org-tarjeta"><div class="card-body">
                    <h2>Información del proyecto</h2><p class="org-descripcion">Completá todos los campos con la información del proyecto que deseás publicar.</p>
            
                    <form id="org-form-publicar">
                        <input type="hidden" name="csrf_token"
                         value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

                        <input type="hidden" name="accion" value="publicar_proyecto">

                        <div class="org-campo"><label class="form-label" for="org-nombre-proyecto">Nombre del proyecto</label><input class="form-control" id="org-nombre-proyecto" name="nombre" maxlength="80" type="text" required></div>
                        <div class="row">
                            <div class="col-sm-6 org-campo"><label class="form-label" for="org-area">Área de trabajo</label><select class="form-select" id="org-area" name="area" required><option value="">Seleccioná un área</option><option value="Desarrollo web">Desarrollo web</option><option value="Bases de datos">Bases de datos</option><option value="Soporte tecnológico">Soporte tecnológico</option><option value="Capacitación digital">Capacitación digital</option></select></div>
                            <div class="col-sm-6 org-campo"><label class="form-label" for="org-modalidad">Modalidad</label><select class="form-select" id="org-modalidad" name="modalidad" required><option value="">Seleccioná una modalidad</option><option value="Presencial">Presencial</option><option value="Virtual">Virtual</option><option value="Mixta">Mixta</option></select></div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8 org-campo"><label class="form-label" for="org-ubicacion">Ubicación de la organización</label><input class="form-control" id="org-ubicacion" name="ubicacion" maxlength="120" type="text" required></div>
                            <div class="col-sm-4 org-campo"><label class="form-label" for="org-cupos">Cupos disponibles</label><input class="form-control" id="org-cupos" name="cupos" type="number" min="1" max="10" step="1" required><p class="ayuda">De 1 a 10 estudiantes por proyecto.</p></div>
                        </div>
                        <div class="org-campo"><label class="form-label" for="org-descripcion-proyecto">Necesidad que se desea resolver</label><textarea class="form-control" id="org-descripcion-proyecto" name="descripcion" rows="3" maxlength="800" required></textarea></div>
                        <div class="org-campo"><label class="form-label" for="org-actividades">Actividades propuestas</label><textarea class="form-control" id="org-actividades" name="actividades" rows="3" maxlength="800" required></textarea></div>
                        <div class="org-campo"><label class="form-label" for="org-requisitos">Requisitos para participar</label><textarea class="form-control" id="org-requisitos" name="requisitos" rows="3" maxlength="600" required></textarea></div>
                        <p class="org-mensaje" id="org-mensaje-publicar" role="status" aria-live="polite"></p>
                        <div class="org-acciones">
    <button class="btn btn-primary" id="org-boton-publicar" type="submit">
        Publicar proyecto
    </button>

    <a class="btn btn-light" href="organizacion-proyectos.php">
        Volver a mis proyectos
    </a>
</div>
                    </form>
                </div></div>
            </section>
            <aside class="col-sm-4"><div class="org-guia"><p class="etiqueta">ANTES DE PUBLICAR</p><h2>Una propuesta clara conecta mejor.</h2><ul><li>Explicá el problema que necesita atención.</li><li>Indicá actividades concretas y alcanzables.</li><li>Definí los conocimientos que requiere el estudiante.</li></ul><p>Seleccionar a un estudiante es el paso previo a la revisión de su universidad.</p></div><div id="org-resultado-publicacion" class="org-resultado" role="status" aria-live="polite"></div></aside>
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
