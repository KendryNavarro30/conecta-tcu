<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("UNIVERSIDAD");

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conecta TCU: gestión de solicitudes y aprobación de proyectos de trabajo comunal universitario.">
  <title>Revisar solicitud | Conecta TCU</title>
  <link rel="stylesheet" href="../../css/universidad.css">
  <script src="../../js/universidad.js" defer></script>
</head>
<body data-pagina="revision">
<header class="barra-superior">
  <div class="contenedor barra-interior">
    <a class="marca" href="../../index.html" aria-label="Conecta TCU, ir al inicio">Conecta <span>TCU</span></a>
    <nav class="navegacion" aria-label="Navegación principal">
      <a href="universidad-panel.php">Panel</a>
<a href="universidad-solicitudes.php" class="activo" aria-current="page">Solicitudes</a>
<a href="universidad-perfil.php">Mi perfil</a>
<a href="../../index.html">Inicio</a>
    </nav>
    <div class="acciones-cabecera"><span class="sello">Universidad</span></div>
  </div>
</header>
<section class="hero"><div class="contenedor hero-interior">
  <div><span class="etiqueta">REVISIÓN DE LA UNIVERSIDAD</span>
    <h1>Una decisión clara para cada proyecto.</h1>
    <p>Revisa los datos, las actividades y el documento indicado por el estudiante antes de registrar tu respuesta.</p></div>
  <aside class="hero-tarjeta"><span class="etiqueta">CRITERIOS DE REVISIÓN</span>
    <div class="destacado-titulo">Acompañar también significa orientar.</div>
    <p>Una observación específica puede ayudar al estudiante a mejorar su propuesta.</p>
    <ul><li><strong>Revisa:</strong> objetivo y actividades del proyecto.</li><li>
      <strong>Comprueba:</strong> la información presentada.</li><li>
        <strong>Registra:</strong> aprobación o rechazo y el motivo.</li></ul></aside>
</div></section>
<main class="contenedor seccion" id="contenido">
<div class="encabezado-seccion"><div><span class="etiqueta">DETALLE DE LA PROPUESTA</span>
  <h2 class="titulo-elegante">Revisar solicitud</h2><p>Consulta los datos del estudiante y registra el resultado.</p>
</div><a class="boton boton-contorno" href="universidad-solicitudes.php">Volver al listado</a></div>
<div id="revisionNoEncontrada" class="mensaje error oculto">No se encontró la solicitud para esta universidad. Abre una solicitud desde la pantalla de solicitudes recibidas.</div>
<div id="contenidoRevision" class="cuadricula">
  <section class="panel"><div class="encabezado-seccion">
    <h3>Información presentada</h3><div id="estadoRevision"></div>
  </div><dl class="detalles" id="detallesSolicitud"></dl><p class="resumen" style="margin-top:18px">Los documentos se muestran solo por su nombre en este prototipo; no se pueden abrir o descargar porque no se suben a un servidor.</p></section>
  <section class="panel panel-crema"><h3>Decisión de la universidad</h3>
    <p class="resumen">Puedes dejar observaciones para orientar al estudiante. Si rechazas la solicitud, debes indicar el motivo.</p>
    <div class="campo"><label for="observaciones">Observaciones o motivo de rechazo</label>
      <textarea id="observaciones" maxlength="1200" placeholder="Ej. El proyecto cumple con los requisitos, o se necesita ampliar la descripción de las actividades."></textarea></div>
    <div id="mensajeRevision" class="oculto" role="status" aria-live="polite"></div>
    <div class="panel-acciones"><button type="button" class="boton boton-azul" id="aprobar">Aprobar solicitud</button>
      <button type="button" class="boton boton-rojo" id="rechazar">Rechazar solicitud</button></div>
  </section>
</div>
</main>
<footer class="pie-pagina"><div class="contenedor pie-interior"><div>
  <strong>Conecta TCU</strong> · Tecnología con propósito social.</div><div>Proyecto académico · <a href="../../index.html">Volver al inicio</a></div></div></footer>
</body>
</html>
