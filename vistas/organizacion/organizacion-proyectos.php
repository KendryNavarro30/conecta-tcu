<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Mis proyectos publicados</title>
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
                <a href="organizacion-proyectos.php" class="org-activo" aria-current="page">Mis proyectos</a>
                <a href="organizacion-postulaciones.php">Postulaciones</a>
                <a href="organizacion-perfil.php">Mi organización</a>
        </div>
    </nav>
    <main class="container org-contenido" id="contenido">
        <div class="org-titulo-pagina">
            <div><p class="etiqueta">NECESIDADES QUE YA COMPARTISTE</p><h1>Mis proyectos publicados</h1><p class="org-descripcion">Consultá las publicaciones de tu organización y continuá con la revisión de estudiantes.</p></div>
            <a class="btn btn-primary" href="organizacion-publicar.php">Nuevo proyecto +</a>
        </div>
        <article class="org-proyecto" id="proyecto-01">
            <div class="org-proyecto-superior"><p class="org-codigo">PROYECTO 01</p><span class="org-estado">En selección</span></div>
            <h2>Sistema de inventario solidario</h2><p class="org-descripcion">Organizar las entradas y salidas de materiales donados mediante un sistema sencillo de inventario.</p>
            <div class="org-datos-proyecto"><span>Bases de datos</span><span>Mixta</span><span>2 cupos</span><span>San José, Costa Rica</span></div>
            <div class="row"><div class="col-sm-7"><h3>Actividades propuestas</h3><p>Análisis de necesidades, diseño de la base de datos y registro de productos.</p></div><div class="col-sm-5"><h3>Requisitos</h3><p>Conocimientos básicos de bases de datos y desarrollo web.</p></div></div>
            <div class="org-proyecto-pie"><p>Fundación Puentes</p><a class="btn btn-light" href="organizacion-revision.php#postulante-lucia">Revisar estudiantes →</a></div>
        </article>
        <article class="org-proyecto" id="proyecto-02">
            <div class="org-proyecto-superior"><p class="org-codigo">PROYECTO 02</p><span class="org-estado">Recibiendo postulaciones</span></div>
            <h2>Sitio web para nuestra comunidad</h2><p class="org-descripcion">Presentar los servicios, actividades y medios de contacto de la fundación en un sitio accesible.</p>
            <div class="org-datos-proyecto"><span>Desarrollo web</span><span>Virtual</span><span>1 cupo</span><span>San José, Costa Rica</span></div>
            <div class="row"><div class="col-sm-7"><h3>Actividades propuestas</h3><p>Organización de contenidos, diseño de pantallas y desarrollo de un sitio informativo.</p></div><div class="col-sm-5"><h3>Requisitos</h3><p>Manejo básico de HTML, CSS y JavaScript.</p></div></div>
            <div class="org-proyecto-pie"><p>Fundación Puentes</p><a class="btn btn-light" href="organizacion-revision.php#postulante-andrea">Revisar estudiante →</a></div>
        </article>
        <article class="org-proyecto" id="proyecto-03">
            <div class="org-proyecto-superior"><p class="org-codigo">PROYECTO 03</p><span class="org-estado">Recibiendo postulaciones</span></div>
            <h2>Talleres de alfabetización digital</h2><p class="org-descripcion">Acompañar a personas de la comunidad en el uso de herramientas digitales de uso cotidiano.</p>
            <div class="org-datos-proyecto"><span>Capacitación digital</span><span>Presencial</span><span>2 cupos</span><span>San José, Costa Rica</span></div>
            <div class="row"><div class="col-sm-7"><h3>Actividades propuestas</h3><p>Preparación de materiales, sesiones prácticas y guía para utilizar correo y documentos.</p></div><div class="col-sm-5"><h3>Requisitos</h3><p>Facilidad para explicar herramientas y disposición para trabajar con la comunidad.</p></div></div>
            <div class="org-proyecto-pie"><p>Fundación Puentes</p><a class="btn btn-light" href="organizacion-postulaciones.php">Consultar postulaciones →</a></div>
        </article>
        <p class="org-aclaracion">Estos estados corresponden a la publicación. La selección de estudiantes requiere después la aprobación de su universidad.</p>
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
