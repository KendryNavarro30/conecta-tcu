<?php

require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../modelos/UniversidadModelo.php";

$usuarioActual = exigirPerfil("UNIVERSIDAD");

$universidad = obtenerUniversidad($usuarioActual["id_usuario"]);

if (!$universidad) {
    exit("No se encontró la universidad.");
}

$idSolicitud = (int)($_GET["id"] ?? 0);

$solicitud = obtenerSolicitudUniversidad(
    $idSolicitud,
    $universidad["id_universidad"]
);

if (!$solicitud) {
    exit("No se encontró la solicitud.");
}

$documentos = listarDocumentosSolicitud(
    $idSolicitud,
    $universidad["id_universidad"]
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conecta TCU: gestión de solicitudes y aprobación de proyectos de trabajo comunal universitario.">
  <title>Revisar solicitud | Conecta TCU</title>
  <link rel="stylesheet" href="../../css/universidad.css">
  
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
    <h3>Información presentada</h3><div id="estadoRevision">
    <?= htmlspecialchars($solicitud["estado"]) ?>
</div>
  </div><dl class="detalles">

    <div>
        <dt>Número de solicitud</dt>
        <dd>#<?= (int)$solicitud["id_solicitud"] ?></dd>
    </div>

    <div>
        <dt>Fecha</dt>
        <dd><?= htmlspecialchars($solicitud["fecha_envio"]) ?></dd>
    </div>

    <div>
        <dt>Estudiante</dt>
        <dd><?= htmlspecialchars($solicitud["nombre"] . " " . $solicitud["apellidos"]) ?></dd>
    </div>

    <div>
        <dt>Universidad</dt>
        <dd><?= htmlspecialchars($solicitud["universidad"]) ?></dd>
    </div>

    <div>
        <dt>Carrera</dt>
        <dd><?= htmlspecialchars($solicitud["carrera"]) ?></dd>
    </div>

    <div>
        <dt>Proyecto</dt>
        <dd><?= htmlspecialchars($solicitud["proyecto"]) ?></dd>
    </div>

    <div>
        <dt>Organización</dt>
        <dd><?= htmlspecialchars($solicitud["organizacion"]) ?></dd>
    </div>

    <div>
        <dt>Horas estimadas</dt>
        <dd><?= (int)$solicitud["horas_estimadas"] ?> horas</dd>
    </div>

    <div>
        <dt>Descripción del proyecto</dt>
        <dd><?= htmlspecialchars($solicitud["descripcion_necesidad"] ?? "") ?></dd>
    </div>

    <div>
        <dt>Actividades propuestas</dt>
        <dd><?= htmlspecialchars($solicitud["actividades_propuestas"] ?? "") ?></dd>
    </div>

    <div>
        <dt>Estado</dt>
        <dd><?= htmlspecialchars($solicitud["estado"]) ?></dd>
    </div>

    <div>
        <dt>Observaciones</dt>
        <dd><?= htmlspecialchars($solicitud["motivo_respuesta"] ?? "Sin observaciones") ?></dd>
    </div>

</dl>

<h3 style="margin-top:18px">Documentos adjuntos</h3>

<?php if (empty($documentos)): ?>

    <p class="resumen">
        No hay documentos adjuntos en esta solicitud.
    </p>

<?php else: ?>

    <?php foreach ($documentos as $documento): ?>

        <div class="panel" style="margin-top:12px">

            <p>
                <strong>
                    <?= htmlspecialchars($documento["nombre_archivo"]) ?>
                </strong>
            </p>

            <p class="resumen">
                Fecha de subida:
                <?= htmlspecialchars($documento["fecha_subida"]) ?>
            </p>

            <a class="boton boton-contorno"
               href="../../controladores/DescargaControlador.php?tipo=documento&id=<?= (int)$documento["id_documento"] ?>">
                Descargar documento
            </a>

        </div>

    <?php endforeach; ?>

<?php endif; ?>

</section>
  <section class="panel panel-crema"><h3>Decisión de la universidad</h3>
    <p class="resumen">Puedes dejar observaciones para orientar al estudiante. Si rechazas la solicitud, debes indicar el motivo.</p>
    <?php if ($solicitud["estado"] == "PENDIENTE"): ?>

    <form id="formDecision">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

        <input type="hidden" name="id_solicitud"
            value="<?= (int)$solicitud["id_solicitud"] ?>">

        <div class="campo">

            <label for="observaciones">
                Observaciones o motivo de rechazo
            </label>

            <textarea
                id="observaciones"
                name="observaciones"
                maxlength="1200"
                placeholder="Escribe las observaciones de la universidad."></textarea>

        </div>

        <div id="mensajeRevision" class="oculto"
            role="status" aria-live="polite"></div>

        <div class="panel-acciones">

            <button type="button"
                class="boton boton-azul"
                id="aprobar">
                Aprobar solicitud
            </button>

            <button type="button"
                class="boton boton-rojo"
                id="rechazar">
                Rechazar solicitud
            </button>

        </div>

    </form>

<?php else: ?>

    <p>
        <strong>Esta solicitud ya fue resuelta por la universidad.</strong>
    </p>

    <p>
        Estado actual:
        <?= htmlspecialchars($solicitud["estado"]) ?>
    </p>

<?php endif; ?>
</section>
</div>
</main>
<footer class="pie-pagina"><div class="contenedor pie-interior"><div>
  <strong>Conecta TCU</strong> · Tecnología con propósito social.</div><div>Proyecto académico · <a href="../../index.html">Volver al inicio</a></div></div></footer>
<script>
const formulario = document.getElementById("formDecision");

if (formulario) {

    async function registrarDecision(estado) {

        const datos = new FormData(formulario);
        datos.append("estado", estado);

        const mensaje = document.getElementById("mensajeRevision");

        try {

            const respuesta = await fetch(
                "../../controladores/UniversidadControlador.php",
                {
                    method: "POST",
                    body: datos
                }
            );

            const resultado = await respuesta.json();

            mensaje.classList.remove("oculto");
            mensaje.textContent = resultado.mensaje;

            if (respuesta.ok && resultado.exito) {

                mensaje.className = "mensaje exito";

                setTimeout(function () {
                    location.reload();
                }, 1000);

            } else {

                mensaje.className = "mensaje error";

            }

        } catch (error) {

            mensaje.className = "mensaje error";
            mensaje.textContent = "No se pudo procesar la solicitud.";

        }
    }

    document.getElementById("aprobar").addEventListener("click", function () {
        registrarDecision("APROBADA");
    });

    document.getElementById("rechazar").addEventListener("click", function () {
        registrarDecision("RECHAZADA");
    });

}
</script>
</body>
</html>
