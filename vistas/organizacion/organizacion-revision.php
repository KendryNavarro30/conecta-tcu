<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Revisión de postulantes</title>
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
            <div><p class="etiqueta">UNA DECISIÓN QUE ABRE EL SIGUIENTE PASO</p><h1>Revisar postulaciones</h1><p class="org-descripcion">Consultá los perfiles y registrá una decisión para cada estudiante.</p></div>
            <a class="btn btn-light" href="organizacion-postulaciones.php">← Volver al listado</a>
        </div>
        <div class="org-aviso">Las decisiones de esta vista son temporales. Una selección permite continuar con la solicitud a la universidad; la aprobación universitaria se gestiona en su módulo.</div>
        <article class="card org-tarjeta org-postulante" id="postulante-lucia">
            <div class="card-body">
                <div class="org-encabezado-postulante"><div class="org-identidad"><span class="org-iniciales" aria-hidden="true">LM</span><div><p class="etiqueta">POSTULACIÓN RECIBIDA</p><h2>Lucía Mora</h2><p class="org-descripcion">Ingeniería en Sistemas · Universidad de ejemplo</p></div></div><p id="org-estado-lucia" class="org-estado" role="status">Pendiente de revisión</p></div>
                <p class="org-proyecto-elegido"><strong>Proyecto:</strong> Sistema de inventario solidario</p>
                <div class="row"><div class="col-sm-7"><h3>Motivo para participar</h3><p>Quiero aplicar mis conocimientos para que la organización pueda llevar un mejor control de sus donaciones.</p><h3>Conocimientos</h3><p>HTML, CSS y fundamentos de bases de datos.</p></div><div class="col-sm-5"><h3>Disponibilidad</h3><p>Disponibilidad virtual entre semana y presencial los sábados.</p><p class="org-aclaracion">Datos ficticios para presentar el flujo de revisión.</p></div></div>
                <div class="org-decision"><label class="form-label" for="org-decision-lucia">Decisión de la organización</label><select class="form-select" id="org-decision-lucia"><option value="">Seleccioná una opción</option><option value="seleccionar">Seleccionar estudiante</option><option value="no-seleccionar">No seleccionar</option><option value="pendiente">Mantener pendiente</option></select><button class="btn btn-primary" id="org-guardar-lucia" type="button">Registrar decisión</button></div>
                <p class="org-mensaje" id="org-mensaje-lucia" role="status" aria-live="polite"></p>
            </div>
        </article>
        <article class="card org-tarjeta org-postulante" id="postulante-daniel">
            <div class="card-body">
                <div class="org-encabezado-postulante"><div class="org-identidad"><span class="org-iniciales" aria-hidden="true">DS</span><div><p class="etiqueta">POSTULACIÓN RECIBIDA</p><h2>Daniel Solís</h2><p class="org-descripcion">Ingeniería Informática · Universidad de ejemplo</p></div></div><p id="org-estado-daniel" class="org-estado" role="status">Pendiente de revisión</p></div>
                <p class="org-proyecto-elegido"><strong>Proyecto:</strong> Sistema de inventario solidario</p>
                <div class="row"><div class="col-sm-7"><h3>Motivo para participar</h3><p>Me interesa colaborar con una solución que facilite el trabajo diario y el registro de materiales.</p><h3>Conocimientos</h3><p>Modelado de datos y manejo básico de SQL.</p></div><div class="col-sm-5"><h3>Disponibilidad</h3><p>Disponibilidad mixta por las tardes.</p><p class="org-aclaracion">Datos ficticios para presentar el flujo de revisión.</p></div></div>
                <div class="org-decision"><label class="form-label" for="org-decision-daniel">Decisión de la organización</label><select class="form-select" id="org-decision-daniel"><option value="">Seleccioná una opción</option><option value="seleccionar">Seleccionar estudiante</option><option value="no-seleccionar">No seleccionar</option><option value="pendiente">Mantener pendiente</option></select><button class="btn btn-primary" id="org-guardar-daniel" type="button">Registrar decisión</button></div>
                <p class="org-mensaje" id="org-mensaje-daniel" role="status" aria-live="polite"></p>
            </div>
        </article>
        <article class="card org-tarjeta org-postulante" id="postulante-andrea">
            <div class="card-body">
                <div class="org-encabezado-postulante"><div class="org-identidad"><span class="org-iniciales" aria-hidden="true">AR</span><div><p class="etiqueta">POSTULACIÓN RECIBIDA</p><h2>Andrea Rojas</h2><p class="org-descripcion">Ingeniería en Sistemas · Universidad de ejemplo</p></div></div><p id="org-estado-andrea" class="org-estado" role="status">Pendiente de revisión</p></div>
                <p class="org-proyecto-elegido"><strong>Proyecto:</strong> Sitio web para nuestra comunidad</p>
                <div class="row"><div class="col-sm-7"><h3>Motivo para participar</h3><p>Me gustaría ayudar a que más personas conozcan los servicios y las actividades de la fundación.</p><h3>Conocimientos</h3><p>HTML, CSS, JavaScript y organización de contenidos.</p></div><div class="col-sm-5"><h3>Disponibilidad</h3><p>Disponibilidad virtual por las noches.</p><p class="org-aclaracion">Datos ficticios para presentar el flujo de revisión.</p></div></div>
                <div class="org-decision"><label class="form-label" for="org-decision-andrea">Decisión de la organización</label><select class="form-select" id="org-decision-andrea"><option value="">Seleccioná una opción</option><option value="seleccionar">Seleccionar estudiante</option><option value="no-seleccionar">No seleccionar</option><option value="pendiente">Mantener pendiente</option></select><button class="btn btn-primary" id="org-guardar-andrea" type="button">Registrar decisión</button></div>
                <p class="org-mensaje" id="org-mensaje-andrea" role="status" aria-live="polite"></p>
            </div>
        </article>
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
