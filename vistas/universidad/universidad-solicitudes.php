<?php

require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../modelos/UniversidadModelo.php";

$usuarioActual = exigirPerfil("UNIVERSIDAD");

$universidad = obtenerUniversidad($usuarioActual["id_usuario"]);

if (!$universidad) {
    exit("No se encontró la universidad.");
}

$solicitudes = listarSolicitudesUniversidad(
    $universidad["id_universidad"]
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conecta TCU: gestión de solicitudes y aprobación de proyectos de trabajo comunal universitario.">
  <title>Solicitudes recibidas | Conecta TCU</title>
  <link rel="stylesheet" href="../../css/universidad.css">
  
</head>
<body data-pagina="listado">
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
  <div><span class="etiqueta">BANDEJA DE ENTRADA</span>
    <h1>Cada solicitud es una oportunidad de ayudar.</h1>
    <p>Encuentra fácilmente las propuestas presentadas por estudiantes y revisa la información antes de tomar una decisión.</p></div>
  <aside class="hero-tarjeta"><span class="etiqueta">ORGANIZA TU REVISIÓN</span>
    <div class="destacado-titulo">Encuentra lo que necesitas.</div>
    <p>Utiliza los filtros para localizar una solicitud por nombre, proyecto o estado.</p>
    <ul><li><strong>Busca:</strong> por estudiante, proyecto u organización.</li>
      <li><strong>Filtra:</strong> pendientes, aprobadas o rechazadas.</li>
      <li><strong>Abre:</strong> el detalle para registrar tu decisión.</li></ul></aside>
</div></section>
<main class="contenedor seccion" id="contenido">
<div class="encabezado-seccion"><div><span class="etiqueta">BANDEJA DE SOLICITUDES</span>
  <h2 class="titulo-elegante">Solicitudes recibidas</h2>
  <p>Universidad: <strong><?= htmlspecialchars($universidad["nombre"]) ?></strong></p>
</div><a class="boton boton-contorno" href="universidad-panel.php">Volver al panel</a></div>
<section class="panel"><div class="filtros"><div class="campo"><label for="filtroTexto">Buscar solicitud</label>
  <input id="filtroTexto" type="search" placeholder="Nombre, proyecto u organización"></div><div class="campo">
    <label for="filtroEstado">Filtrar por estado</label><select id="filtroEstado">
      <option>Todas</option><option>Pendiente</option><option>Aprobada</option>
      <option>Rechazada</option></select></div></div>
  <p id="cantidadResultados" class="resumen" aria-live="polite"></p>
  <div class="tabla-contenedor"><table class="tabla"><thead>
    <tr><th>N.º</th><th>Estudiante</th><th>Proyecto</th>
      <th>Fecha</th><th>Estado</th><th>Acción</th></tr>
    </thead><tbody id="tablaSolicitudes">

    <?php foreach ($solicitudes as $solicitud): ?>

        <tr>
            <td>
                #<?= (int)$solicitud["id_solicitud"] ?>
            </td>

            <td>
                <?= htmlspecialchars($solicitud["nombre"] . " " . $solicitud["apellidos"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($solicitud["proyecto"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($solicitud["fecha_envio"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($solicitud["estado"]) ?>
            </td>

            <td>
                <a class="boton boton-azul boton-pequeno"
                   href="universidad-revision.php?id=<?= (int)$solicitud["id_solicitud"] ?>">
                    Revisar
                </a>
            </td>
        </tr>

    <?php endforeach; ?>

</tbody></table></div>
  <div id="tablaVacia" class="oculto">No hay solicitudes que coincidan con los filtros. Revisa también el nombre de la universidad en Mi perfil.</div>
</section>
</main>
<footer class="pie-pagina"><div class="contenedor pie-interior"><div>
  <strong>Conecta TCU</strong> · Tecnología con propósito social.</div>
  <div>Proyecto académico · <a href="../../index.html">Volver al inicio</a></div></div></footer>
</body>
</html>
