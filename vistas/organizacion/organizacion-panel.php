<?php
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../modelos/OrganizacionModelo.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

try {
    $organizacion = obtenerOrganizacion($usuarioActual["id_usuario"]);

    if (!$organizacion) {
        http_response_code(404);
        exit("No se encontró la organización.");
    }

    $proyectos = listarProyectos($organizacion["id_organizacion"]);
    $postulaciones = listarPostulaciones($organizacion["id_organizacion"]);
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit("No se pudo cargar el panel. Inténtalo nuevamente.");
}

$totalPublicados = 0;
$totalPendientes = 0;
$estudiantesSeleccionados = [];

foreach ($proyectos as $proyecto) {
    if ($proyecto["estado"] === "PUBLICADO") {
        $totalPublicados++;
    }
}

foreach ($postulaciones as $postulacion) {
    if ($postulacion["estado"] === "PENDIENTE") {
        $totalPendientes++;
    }

    if ($postulacion["estado"] === "ACEPTADA") {
        $estudiantesSeleccionados[$postulacion["id_estudiante"]] = true;
    }
}

$totalSeleccionados = count($estudiantesSeleccionados);

// Mostrar primero las postulaciones más recientes.
usort($postulaciones, function ($primera, $segunda) {
    $orden = strcmp($segunda["fecha_postulacion"], $primera["fecha_postulacion"]);
    if ($orden === 0) {
        return (int) $segunda["id_postulacion"] - (int) $primera["id_postulacion"];
    }
    return $orden;
});
$recientes = array_slice($postulaciones, 0, 3);

function textoPanel($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}


$estadosPanel = [
    "PENDIENTE" => "Pendiente de revisión",
    "ACEPTADA" => "Aceptada",
    "RECHAZADA" => "Rechazada",
    "RETIRADA" => "Retirada"
];
require_once __DIR__ . "/partes/datos-organizacion.php";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Panel de la organización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" href="../../css/organizacion.css">
</head>

<body class="org-pagina">
    <?php require __DIR__ . "/partes/menu-organizacion.php"; ?>
    <main class="container org-contenido" id="contenido">
        <section class="org-bienvenida" aria-labelledby="org-bienvenida-titulo">
            <div>
                <p class="etiqueta">CONECTAMOS CONOCIMIENTO CON PROPÓSITO</p>
                <h1 id="org-bienvenida-titulo">Una idea puede abrir<br>nuevas oportunidades.</h1>
                <p>Bienvenida, <?= textoPanel($organizacion["nombre"]) ?>. Publicá una necesidad y encontrá estudiantes que quieran aportar a tu comunidad.</p>
                <a class="btn btn-primary org-boton-dorado" href="organizacion-publicar.php">Publicar un proyecto <span aria-hidden="true">→</span></a>
            </div>
            <div class="org-sello" aria-hidden="true"><span>CONOCIMIENTO</span><strong>+</strong><span>COMUNIDAD</span></div>
        </section>
        <section class="row org-estadisticas" aria-label="Resumen de la organización">
            <div class="col-sm-4">
                <article class="org-metrica"><span>PROYECTOS PUBLICADOS</span><strong id="org-total-publicados"><?= $totalPublicados ?></strong>
                    <p>Necesidades que buscan apoyo.</p>
                </article>
            </div>
            <div class="col-sm-4">
                <article class="org-metrica"><span>POSTULACIONES POR REVISAR</span><strong id="org-total-pendientes"><?= $totalPendientes ?></strong>
                    <p>Estudiantes que quieren participar.</p>
                </article>
            </div>
            <div class="col-sm-4">
                <article class="org-metrica"><span>ESTUDIANTES SELECCIONADOS</span><strong id="org-total-seleccionados"><?= $totalSeleccionados ?></strong>
                    <p>Personas aceptadas en tus proyectos.</p>
                </article>
            </div>
        </section>
        <div class="row">
            <section class="col-sm-8" aria-labelledby="org-recientes">
                <div class="org-encabezado-seccion">
                    <div>
                        <p class="etiqueta">TU ACTIVIDAD</p>
                        <h2 id="org-recientes">Postulaciones recientes</h2>
                    </div><a href="organizacion-postulaciones.php">Ver todas →</a>
                </div>
                <?php if (!$recientes): ?>
                    <p class="org-descripcion">Todavía no hay postulaciones para tus proyectos.</p>
                <?php endif; ?>

                <?php foreach ($recientes as $postulacion): ?>
                    <article class="org-lista-persona">
                        <span class="org-iniciales" aria-hidden="true">
                            <?= textoPanel(orgInicialesCabecera($postulacion["nombre"] . " " . $postulacion["apellidos"])) ?>
                        </span>
                        <div>
                            <h3><?= textoPanel($postulacion["nombre"] . " " . $postulacion["apellidos"]) ?></h3>
                            <p><?= textoPanel($postulacion["carrera"] ?: "Carrera sin indicar") ?>
                                · <?= textoPanel($postulacion["proyecto"]) ?>
                            </p>
                            <span class="org-estado">
                                <?= textoPanel($estadosPanel[$postulacion["estado"]] ?? $postulacion["estado"]) ?>
                            </span>
                        </div>
                        <a class="btn btn-light"
                           href="organizacion-revision.php?id_postulacion=<?= (int) $postulacion["id_postulacion"] ?>">
                            <?= $postulacion["estado"] === "PENDIENTE" ? "Revisar" : "Ver detalle" ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </section>
            <aside class="col-sm-4">
                <div class="org-guia">
                    <p class="etiqueta">CADA PASO CUENTA</p>
                    <h2>De la necesidad<br>a la colaboración.</h2>
                    <ol>
                        <li><strong>Publicá</strong> una necesidad clara.</li>
                        <li><strong>Revisá</strong> las postulaciones.</li>
                        <li><strong>Seleccioná</strong> a los estudiantes.</li>
                        <li><strong>Esperá</strong> la aprobación universitaria antes de la asignación.</li>
                    </ol><a href="organizacion-proyectos.php">Consultar mis proyectos →</a>
                </div>
            </aside>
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
