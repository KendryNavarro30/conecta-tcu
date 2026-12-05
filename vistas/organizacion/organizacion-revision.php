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
            <div><p class="etiqueta">UNA DECISIÓN QUE ABRE EL SIGUIENTE PASO</p><h1>Revisar postulación</h1><p class="org-descripcion">Consultá la información del estudiante y registrá una decisión.</p>
</div>
            <a class="btn btn-light" href="organizacion-postulaciones.php">← Volver al listado</a>
        </div>
       <div class="org-aviso">

    La aceptación del estudiante permite continuar
    con la solicitud de aprobación universitaria.
    Esta decisión no equivale a una asignación definitiva.

</div>
<p class="org-mensaje"
   id="org-mensaje-revision"
   role="status"
   aria-live="polite">

    Cargando información de la postulación...

</p>

<article class="card org-tarjeta org-postulante"
         id="org-detalle-postulacion"
         hidden>

    <div class="card-body">

        <div class="org-encabezado-postulante">

            <div class="org-identidad">

                <span class="org-iniciales"
                      id="org-postulante-iniciales"
                      aria-hidden="true">
                </span>

                <div>

                    <p class="etiqueta">
                        POSTULACIÓN RECIBIDA
                    </p>

                    <h2 id="org-postulante-nombre"></h2>

                    <p class="org-descripcion"
                       id="org-postulante-formacion">
                    </p>

                </div>

            </div>

            <p class="org-estado"
               id="org-postulante-estado"
               role="status">
            </p>

        </div>

        <p class="org-proyecto-elegido">

            <strong>Proyecto:</strong>

            <span id="org-postulante-proyecto"></span>

        </p>

        <div class="row">

            <div class="col-sm-7">

                <h3>Motivo para participar</h3>

                <p id="org-postulante-motivacion"></p>

                <h3>Conocimientos</h3>

                <p id="org-postulante-habilidades"></p>

                <h3>Correo electrónico</h3>

                <p id="org-postulante-correo"></p>

            </div>

            <div class="col-sm-5">

                <h3>Disponibilidad</h3>

                <p id="org-postulante-disponibilidad"></p>

                <h3>Teléfono</h3>

                <p id="org-postulante-telefono"></p>

                <h3>Fecha de postulación</h3>

                <p id="org-postulante-fecha"></p>

            </div>

        </div>

        <hr>

        <h3>Capacidad del proyecto</h3>

        <div class="row text-center mb-4">

            <div class="col-4">

                <p class="org-descripcion">
                    Cupos totales
                </p>

                <h2 id="org-cupos-totales">0</h2>

            </div>

            <div class="col-4">

                <p class="org-descripcion">
                    Cupos ocupados
                </p>

                <h2 id="org-cupos-ocupados">0</h2>

            </div>

            <div class="col-4">

                <p class="org-descripcion">
                    Cupos disponibles
                </p>

                <h2 id="org-cupos-disponibles">0</h2>

            </div>

        </div>

        <hr>

        <form id="org-form-decision" hidden>

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <input type="hidden"
                   name="accion"
                   value="decidir_postulacion">

            <input type="hidden"
                   name="id_postulacion"
                   id="org-id-postulacion">

            <div class="mb-3">

                <label class="form-label"
                       for="org-decision-estado">

                    Decisión de la organización

                </label>

                <select class="form-select"
                        id="org-decision-estado"
                        name="estado"
                        required>

                    <option value="">
                        Seleccioná una opción
                    </option>

                    <option value="ACEPTADA">
                        Aceptar estudiante
                    </option>

                    <option value="RECHAZADA">
                        Rechazar postulación
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label"
                       for="org-decision-observacion">

                    Observaciones

                </label>

                <textarea class="form-control"
                          id="org-decision-observacion"
                          name="observacion"
                          rows="4"
                          maxlength="500"
                          placeholder="Escribí una observación sobre la decisión..."></textarea>

                <small class="org-descripcion">
                    Campo opcional. Máximo 500 caracteres.
                </small>

            </div>

            <button class="btn btn-primary"
                    id="org-boton-decision"
                    type="submit"
                    disabled>

                Registrar decisión

            </button>

        </form>

        <section id="org-decision-registrada" hidden>

            <h3>Decisión registrada</h3>

            <p>

                <strong>Fecha de decisión:</strong>

                <span id="org-fecha-decision"></span>

            </p>

            <h3>Observaciones</h3>

            <p id="org-observacion-registrada"></p>

        </section>

        <p class="org-mensaje"
           id="org-mensaje-decision"
           role="status"
           aria-live="polite">
        </p>

    </div>

</article>

    </main>
    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>
    <script src="../../js/organizacion.js?v=5"></script>
</body>
</html>
