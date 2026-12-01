<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Postulaciones recibidas</title>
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
                <a href="organizacion-postulaciones.php" class="org-activo" aria-current="page">Postulaciones</a>
                <a href="organizacion-perfil.php">Mi organización</a>
        </div>
    </nav>
    <main class="container org-contenido" id="contenido">
        <div class="org-titulo-pagina">
            <div><p class="etiqueta">ESTUDIANTES CON GANAS DE APORTAR</p><h1>Postulaciones recibidas</h1><p class="org-descripcion">Revisá la información de cada estudiante antes de tomar una decisión.</p></div>
            
        </div>
        <section class="card org-tarjeta"><div class="card-body">
            <div class="org-filtro"><div><h2>Personas interesadas</h2><p class="org-descripcion" id="org-cantidad-postulaciones" role="status" aria-live="polite">3 postulaciones para revisar.</p></div><div><label class="form-label" for="org-filtro-proyecto">Filtrar por proyecto</label><select class="form-select" id="org-filtro-proyecto"><option value="todos">Todos los proyectos</option><option value="inventario">Sistema de inventario solidario</option><option value="web">Sitio web para nuestra comunidad</option><option value="talleres">Talleres de alfabetización digital</option></select></div></div>
            <div class="org-tabla-contenedor"><table class="org-tabla"><caption>Postulaciones recibidas por Fundación Puentes. Datos de ejemplo.</caption><thead><tr><th scope="col">Estudiante</th><th scope="col">Proyecto</th><th scope="col">Estado</th><th scope="col">Acción</th></tr></thead><tbody id="org-lista-postulaciones"><tr><th scope="row"><strong>Lucía Mora</strong><span class="org-secundario">Ingeniería en Sistemas</span></th><td>Sistema de inventario solidario</td><td><span class="org-estado">Pendiente</span></td><td><a class="org-enlace-tabla" href="organizacion-revision.php#postulante-lucia">Revisar postulación →</a></td></tr>
<tr><th scope="row"><strong>Daniel Solís</strong><span class="org-secundario">Ingeniería Informática</span></th><td>Sistema de inventario solidario</td><td><span class="org-estado">Pendiente</span></td><td><a class="org-enlace-tabla" href="organizacion-revision.php#postulante-daniel">Revisar postulación →</a></td></tr>
<tr><th scope="row"><strong>Andrea Rojas</strong><span class="org-secundario">Ingeniería en Sistemas</span></th><td>Sitio web para nuestra comunidad</td><td><span class="org-estado">Pendiente</span></td><td><a class="org-enlace-tabla" href="organizacion-revision.php#postulante-andrea">Revisar postulación →</a></td></tr></tbody></table></div>
        </div></section>
        <div class="org-aviso"><strong>Después de seleccionar:</strong> el estudiante debe solicitar la aprobación a su universidad. La selección de la organización todavía no equivale a una asignación definitiva.</div>
        <p class="org-demo">Vista de demostración · Datos ficticios. Los cambios se reinician al recargar o cambiar de página.</p>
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
