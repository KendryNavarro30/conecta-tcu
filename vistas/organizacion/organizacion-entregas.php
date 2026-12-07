<?php
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../modelos/OrganizacionModelo.php";

$usuarioActual = exigirPerfil("ORGANIZACION");
$organizacion = obtenerOrganizacion($usuarioActual["id_usuario"]);

if (!$organizacion) {
    http_response_code(404);
    exit("No se encontró la organización.");
}

$entregas = listarEntregasFinales($organizacion["id_organizacion"]);

function textoEntrega($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas finales | Conecta TCU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" href="../../css/organizacion.css">
</head>
<body class="org-pagina">
    <header class="encabezado">
        <div class="container barra">
            <a class="marca" href="../../index.html">Conecta <strong>TCU</strong></a>
            <p class="org-rol">ESPACIO DE ORGANIZACIÓN</p>
            <a href="organizacion-perfil.php">
                <?= textoEntrega($organizacion["nombre"]) ?>
            </a>
        </div>
    </header>

    <nav class="org-navegacion" aria-label="Opciones de la organización">
        <div class="container org-enlaces">
            <a href="organizacion-panel.php">Resumen</a>
            <a href="organizacion-publicar.php">Publicar proyecto</a>
            <a href="organizacion-proyectos.php">Mis proyectos</a>
            <a href="organizacion-postulaciones.php">Postulaciones</a>
            <a href="organizacion-seguimiento.php">Seguimiento</a>
            <a href="organizacion-entregas.php" class="org-activo" aria-current="page">Entregas finales</a>
            <a href="organizacion-perfil.php">Mi organización</a>
        </div>
    </nav>

    <main class="container org-contenido">
        <div class="org-titulo-pagina">
            <div>
                <p class="etiqueta">RESULTADOS DEL TRABAJO REALIZADO</p>
                <h1>Entregas finales</h1>
                <p class="org-descripcion">Descarga el trabajo y registra tu revisión.</p>
            </div>
        </div>

        <?php if (!$entregas): ?>
            <p class="alert alert-info">Todavía no hay entregas finales recibidas.</p>
        <?php endif; ?>

        <?php foreach ($entregas as $entrega): ?>
            <article class="card org-tarjeta mb-4">
                <div class="card-body">
                    <h2><?= textoEntrega($entrega["proyecto"]) ?></h2>
                    <p><strong>Estudiante:</strong>
                        <?= textoEntrega($entrega["nombre"] . " " . $entrega["apellidos"]) ?>
                    </p>
                    <p><strong>Fecha de entrega:</strong>
                        <?= textoEntrega($entrega["fecha_entrega"]) ?>
                    </p>
                    <p><?= nl2br(textoEntrega($entrega["descripcion_resultados"])) ?></p>

                    <a class="btn btn-light mb-3"
                       href="../../controladores/DescargaControlador.php?tipo=entrega&id=<?= (int) $entrega["id_entrega"] ?>">
                        Descargar <?= textoEntrega($entrega["nombre_archivo"]) ?>
                    </a>

                    <p><strong>Revisión de organización:</strong>
                        <?= textoEntrega($entrega["estado_revision_org"]) ?>
                    </p>
                    <p><strong>Revisión de universidad:</strong>
                        <?= textoEntrega($entrega["estado_revision_uni"]) ?>
                    </p>

                    <?php if (!empty($entrega["observacion_org"])): ?>
                        <p><strong>Tus observaciones:</strong>
                            <?= nl2br(textoEntrega($entrega["observacion_org"])) ?>
                        </p>
                    <?php endif; ?>

                    <?php if (
                        $entrega["estado_revision_org"] === "PENDIENTE"
                        && $entrega["estado_revision_uni"] !== "RECHAZADO"
                    ): ?>
                        <form class="org-form-entrega" method="post"
                              action="../../controladores/OrganizacionControlador.php">
                            <input type="hidden" name="csrf_token"
                                   value="<?= textoEntrega($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="accion" value="revisar_entrega">
                            <input type="hidden" name="id_entrega"
                                   value="<?= (int) $entrega["id_entrega"] ?>">

                            <div class="mb-3">
                                <label class="form-label" for="estado-<?= (int) $entrega["id_entrega"] ?>">Decisión</label>
                                <select class="form-select" name="estado"
                                        id="estado-<?= (int) $entrega["id_entrega"] ?>" required>
                                    <option value="">Selecciona una opción</option>
                                    <option value="APROBADO">Aprobar entrega</option>
                                    <option value="RECHAZADO">Rechazar entrega</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="observacion-<?= (int) $entrega["id_entrega"] ?>">
                                    Observaciones (indica el motivo si rechazas)
                                </label>
                                <textarea class="form-control" name="observacion"
                                          id="observacion-<?= (int) $entrega["id_entrega"] ?>"
                                          maxlength="500" rows="3"></textarea>
                            </div>

                            <p class="org-mensaje" role="status" aria-live="polite"></p>
                            <button class="btn btn-primary" type="submit">Registrar revisión</button>
                        </form>
                    <?php elseif ($entrega["estado_revision_org"] === "PENDIENTE"): ?>
                        <p>La universidad solicitó correcciones. Espera la nueva versión del estudiante.</p>
                    <?php else: ?>
                        <p>Tu revisión de esta entrega ya está registrada.</p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </main>

    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico, Grupo 4, SC-502</p>
        </div>
    </footer>

    <script>
        document.querySelectorAll(".org-form-entrega").forEach(function(formulario) {
            formulario.addEventListener("submit", async function(evento) {
                evento.preventDefault();

                const datos = new FormData(formulario);
                const mensaje = formulario.querySelector(".org-mensaje");
                const boton = formulario.querySelector("button[type='submit']");
                const observacion = datos.get("observacion").trim();

                if (datos.get("estado") === "RECHAZADO" && observacion === "") {
                    mensaje.textContent = "Indica el motivo del rechazo.";
                    return;
                }

                datos.set("observacion", observacion);
                boton.disabled = true;
                mensaje.textContent = "Guardando revisión...";

                try {
                    const respuesta = await fetch(formulario.action, {
                        method: "POST",
                        body: datos
                    });
                    const resultado = await respuesta.json();
                    mensaje.textContent = resultado.mensaje;

                    if (respuesta.ok && resultado.success) {
                        window.location.reload();
                        return;
                    }
                } catch (error) {
                    mensaje.textContent = "No se pudo guardar. Recarga la página y vuelve a intentarlo.";
                }

                boton.disabled = false;
            });
        });
    </script>
</body>
</html>
