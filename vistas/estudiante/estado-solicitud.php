<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conecta TCU: gestión de solicitudes y aprobación de proyectos de trabajo comunal universitario.">
  <title>Estado de mi solicitud | Conecta TCU</title>
  <link rel="stylesheet" href="../../css/universidad.css">
  <script src="../../js/universidad.js" defer></script>
</head>
<body data-pagina="estado">
<header class="barra-superior">
  <div class="contenedor barra-interior">
    <a class="marca" href="../../index.html" aria-label="Conecta TCU, ir al inicio">Conecta <span>TCU</span></a>
    <nav class="navegacion" aria-label="Navegación principal">
      <a href="panel-estudiante.php">Mi panel</a>
      <a href="proyectos.php">Proyectos</a>
      <a href="solicitar-aprobacion.php">Solicitar aprobación</a>
      <a href="estado-solicitud.php" class="activo" aria-current="page">Mi solicitud</a>
    </nav>
    <div class="acciones-cabecera"><a class="boton boton-azul boton-pequeno" href="../acceso/login.php">Ingresar</a></div>
  </div>
</header>
<section class="hero"><div class="contenedor hero-interior">
  <div><span class="etiqueta">SEGUIMIENTO DEL ESTUDIANTE</span><h1>Conoce el avance de tu solicitud.</h1><p>Consulta si tu propuesta está pendiente, aprobada o rechazada, y lee las observaciones registradas por la universidad.</p><div class="botones"><a class="boton boton-dorado" href="solicitar-aprobacion.php">Nueva solicitud</a></div></div>
  <aside class="hero-tarjeta"><span class="etiqueta">ESTADOS DE UNA SOLICITUD</span><div class="destacado-titulo">Cada respuesta te ayuda a avanzar.</div><p>Tu solicitud puede encontrarse en uno de estos estados:</p><ul><li><strong>Pendiente:</strong> esperando revisión.</li><li><strong>Aprobada:</strong> la universidad dio su visto bueno.</li><li><strong>Rechazada:</strong> revisa el motivo antes de volver a solicitar.</li></ul></aside>
</div></section>
<main class="contenedor seccion" id="contenido">
<div class="encabezado-seccion"><div><span class="etiqueta">CONSULTA</span><h2 class="titulo-elegante">Estado de mi solicitud</h2><p>Escribe el mismo correo que utilizaste al llenar el formulario.</p></div></div>
<div class="cuadricula cuadricula-lateral">
  <section class="panel"><form id="formularioConsulta" class="formulario">
    <div class="campo campo-completo"><label for="buscarCorreo">Correo del estudiante *</label><input id="buscarCorreo" type="email" required placeholder="nombre@correo.com"></div>
    <div class="campo campo-completo"><button class="boton boton-azul" type="submit">Consultar estado</button></div>
  </form><div id="resultadoEstado" style="margin-top:25px" aria-live="polite"><p class="resumen">Todavía no has consultado ninguna solicitud.</p></div></section>
  <aside class="panel panel-crema"><h3>¿Qué puedo hacer?</h3><p>Si la solicitud está pendiente, debes esperar la revisión de la universidad.</p><p>Si fue rechazada, lee las observaciones para entender qué debes corregir.</p><p class="resumen">En esta demostración, las solicitudes se consultan en el mismo navegador donde fueron guardadas.</p></aside>
</div>
</main>
<footer class="pie-pagina"><div class="contenedor pie-interior"><div><strong>Conecta TCU</strong> · Tecnología con propósito social.</div><div>Proyecto académico · <a href="../../index.html">Volver al inicio</a></div></div></footer>
</body>
</html>
