<?php

require_once __DIR__ . "/../../modelos/UniversidadModelo.php";
require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("UNIVERSIDAD");

$universidad = obtenerUniversidad($usuarioActual["id_usuario"]);

if (!$universidad) {
    exit("No se encontró la universidad.");
}

$idSolicitud = (int)($_GET["id"] ?? 0);

$proyecto = obtenerProyectoAprobado(
    $idSolicitud,
    $universidad["id_universidad"]
);

if (!$proyecto) {
    http_response_code(404);
    exit("No se encontró el proyecto aprobado.");
}

$avances = listarAvancesUniversidad(
    $idSolicitud,
    $universidad["id_universidad"]
);

$entregaFinal = obtenerEntregaFinalUniversidad(
    $idSolicitud,
    $universidad["id_universidad"]
);

$horasRegistradas = 0;

foreach ($avances as $avance) {
    $horasRegistradas += (float)$avance["horas"];
}

$horasEstimadas = (float)$proyecto["horas_estimadas"];

$porcentaje = 0;

if ($horasEstimadas > 0) {
    $porcentaje = ($horasRegistradas / $horasEstimadas) * 100;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalle del proyecto | Conecta TCU</title>

    <link rel="stylesheet" href="../../css/universidad.css">
</head>

<body>

<header class="barra-superior">
    <div class="contenedor barra-interior">

        <a class="marca" href="../../index.html">
            Conecta <span>TCU</span>
        </a>

        <nav class="navegacion">
            <a href="universidad-panel.php">Panel</a>
            <a href="universidad-solicitudes.php">Solicitudes</a>
            <a href="universidad-perfil.php">Mi perfil</a>
            <a href="../../index.html">Inicio</a>
        </nav>

        <div class="acciones-cabecera">
            <span class="sello">Universidad</span>
        </div>

    </div>
</header>

<main class="contenedor seccion">

    <h1>Detalle del proyecto aprobado</h1>

    <p>Consultá la información y el estado del proyecto.</p>

    <a href="universidad-proyectos-aprobados.php"
       class="boton boton-azul">
        Volver a proyectos aprobados
    </a>

    <div class="panel">

        <h2 class="titulo-elegante">
            <?= htmlspecialchars($proyecto["proyecto"]) ?>
        </h2>

        <p>
            <strong>Número de solicitud:</strong>
            <?= (int)$proyecto["id_solicitud"] ?>
        </p>

        <p>
            <strong>Estudiante:</strong>
            <?= htmlspecialchars($proyecto["nombre"] . " " . $proyecto["apellidos"]) ?>
        </p>

        <p>
            <strong>Carrera:</strong>
            <?= htmlspecialchars($proyecto["carrera"]) ?>
        </p>

        <p>
            <strong>Organización:</strong>
            <?= htmlspecialchars($proyecto["organizacion"]) ?>
        </p>

        <p>
            <strong>Universidad:</strong>
            <?= htmlspecialchars($proyecto["universidad"]) ?>
        </p>

        <p>
            <strong>Descripción del proyecto:</strong>
            <?= htmlspecialchars($proyecto["descripcion_necesidad"] ?? "") ?>
        </p>

        <p>
            <strong>Actividades propuestas:</strong>
            <?= htmlspecialchars($proyecto["actividades_propuestas"] ?? "") ?>
        </p>

        <p>
            <strong>Horas estimadas:</strong>
            <?= (int)$proyecto["horas_estimadas"] ?> horas
        </p>

        <p>
            <strong>Estado de solicitud:</strong>
            <?= htmlspecialchars($proyecto["estado_solicitud"]) ?>
        </p>

        <p>
            <strong>Estado de asignación:</strong>
            <?= htmlspecialchars($proyecto["estado_asignacion"] ?? "Sin asignar") ?>
        </p>

        <p>
            <strong>Fecha de inicio:</strong>
            <?= htmlspecialchars($proyecto["fecha_inicio"] ?? "Sin definir") ?>
        </p>

        <p>
            <strong>Observaciones de la universidad:</strong>
            <?= htmlspecialchars($proyecto["motivo_respuesta"] ?? "Sin observaciones") ?>
        </p>

    </div>

    <div class="panel" style="margin-top:20px">

    <h2 class="titulo-elegante">
        Seguimiento del proyecto
    </h2>

    <p>
        <strong>Horas registradas:</strong>
        <?= number_format($horasRegistradas, 2) ?> horas
    </p>

    <p>
        <strong>Horas estimadas:</strong>
        <?= number_format($horasEstimadas, 2) ?> horas
    </p>

    <p>
        <strong>Porcentaje de progreso:</strong>
        <?= number_format($porcentaje, 2) ?>%
    </p>

    <div style="background:#e5e5e5;
                height:12px;
                border-radius:10px;
                overflow:hidden;">

        <div style="background:#b49a60;
                    height:100%;
                    width:<?= min(100, max(0, $porcentaje)) ?>%;">
        </div>

    </div>

</div>

<div class="panel" style="margin-top:20px">

    <h2 class="titulo-elegante">
        Avances registrados
    </h2>

    <?php if (empty($avances)): ?>

        <p>El estudiante todavía no ha registrado avances.</p>

    <?php else: ?>

        <?php foreach ($avances as $avance): ?>

            <div class="panel" style="margin-top:15px">

                <h3>
                    <?= htmlspecialchars($avance["titulo"]) ?>
                </h3>

                <p>
                    <strong>Descripción:</strong>
                    <?= htmlspecialchars($avance["descripcion"]) ?>
                </p>

                <p>
                    <strong>Horas registradas:</strong>
                    <?= number_format($avance["horas"], 2) ?> horas
                </p>

                <p>
                    <strong>Fecha de registro:</strong>
                    <?= htmlspecialchars($avance["fecha_registro"]) ?>
                </p>

                <?php if (!empty($avance["nombre_archivo"])): ?>

                    <p>
                        <strong>Evidencia:</strong>
                        <?= htmlspecialchars($avance["nombre_archivo"]) ?>
                    </p>

                    <a class="boton boton-contorno"
                       href="../../controladores/DescargaControlador.php?tipo=avance&id=<?= (int)$avance["id_avance"] ?>">
                        Descargar evidencia
                    </a>

                <?php else: ?>

                    <p>No hay evidencia adjunta.</p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<div class="panel" style="margin-top:20px">

    <h2 class="titulo-elegante">
        Entrega final del proyecto
    </h2>

    <?php if (!$entregaFinal): ?>

        <p>El estudiante todavía no ha realizado la entrega final.</p>

    <?php else: ?>

        <p>
            <strong>Resultados del proyecto:</strong>
            <?= htmlspecialchars($entregaFinal["descripcion_resultados"]) ?>
        </p>

        <p>
            <strong>Fecha de entrega:</strong>
            <?= htmlspecialchars($entregaFinal["fecha_entrega"]) ?>
        </p>

        <p>
            <strong>Documento final:</strong>
            <?= htmlspecialchars($entregaFinal["nombre_archivo"]) ?>
        </p>

        <a class="boton boton-contorno"
           href="../../controladores/DescargaControlador.php?tipo=entrega&id=<?= (int)$entregaFinal["id_entrega"] ?>">
            Descargar entrega final
        </a>

        <p style="margin-top:20px">
            <strong>Estado de revisión de la organización:</strong>
            <?= htmlspecialchars($entregaFinal["estado_revision_org"]) ?>
        </p>

        <p>
            <strong>Observaciones de la organización:</strong>
            <?= htmlspecialchars($entregaFinal["observacion_org"] ?? "Sin observaciones") ?>
        </p>

        <p>
            <strong>Estado de revisión de la universidad:</strong>
            <?= htmlspecialchars($entregaFinal["estado_revision_uni"]) ?>
        </p>

        <p>
            <strong>Observaciones de la universidad:</strong>
            <?= htmlspecialchars($entregaFinal["observacion_uni"] ?? "Sin observaciones") ?>
        </p>

        <p>
            <strong>Fecha de revisión universitaria:</strong>
            <?= htmlspecialchars($entregaFinal["fecha_revision_uni"] ?? "Pendiente de revisión") ?>
        </p>

        <?php if (
    $entregaFinal["estado_revision_uni"] === "PENDIENTE"
    && $entregaFinal["estado_revision_org"] !== "RECHAZADO"
    && $proyecto["estado_asignacion"] === "EN_REVISION"
): ?>

    <form id="formEntregaFinal" style="margin-top:20px">

        <input type="hidden" name="accion"
               value="revisar_entrega_final">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

        <input type="hidden" name="id_entrega"
               value="<?= (int)$entregaFinal["id_entrega"] ?>">

        <div class="campo">

            <label for="observacionesEntrega">
                Observaciones o motivo de rechazo
            </label>

            <textarea
                id="observacionesEntrega"
                name="observaciones"
                maxlength="1200"
                placeholder="Escribe las observaciones de la entrega final."></textarea>

        </div>

        <div id="mensajeEntrega" class="oculto"
             role="status" aria-live="polite"></div>

        <div class="panel-acciones">

            <button type="button"
                    class="boton boton-azul"
                    onclick="revisarEntrega('APROBADO')">
                Aprobar entrega final
            </button>

            <button type="button"
                    class="boton boton-rojo"
                    onclick="revisarEntrega('RECHAZADO')">
                Rechazar entrega final
            </button>

        </div>

    </form>

<?php endif; ?>

    <?php endif; ?>

</div>

</main>

<footer class="pie-pagina">
    <div class="contenedor pie-interior">

        <div>
            <strong>Conecta TCU</strong>
            <p>Conocimiento con propósito.</p>
        </div>

        <div>
            Proyecto académico · Grupo 4 · SC-502 · 2026
        </div>

    </div>
</footer>

<script>

async function revisarEntrega(estado) {

    const formulario = document.getElementById("formEntregaFinal");

    const datos = new FormData(formulario);

    datos.append("estado", estado);

    const mensaje = document.getElementById("mensajeEntrega");

    try {

        const respuesta = await fetch(
            "../../controladores/UniversidadControlador.php",
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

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

        mensaje.textContent = "No se pudo procesar la revisión.";
    }
}

</script>

</body>
</html>