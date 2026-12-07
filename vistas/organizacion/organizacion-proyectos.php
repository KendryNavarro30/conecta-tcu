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
        <p class="org-mensaje" id="org-mensaje-proyectos"
   role="status" aria-live="polite"></p>

<div id="org-lista-proyectos">
    <p>Cargando proyectos...</p>
</div>
<section class="card org-tarjeta mt-4 mb-4"
         id="org-seccion-editar" hidden>

    <div class="card-body">

        <h2>Editar proyecto</h2>

        <form id="org-form-editar">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

            <input type="hidden" name="accion"
                   value="actualizar_proyecto">

            <input type="hidden" name="id_proyecto">

            <div class="org-campo">
                <label class="form-label" for="org-editar-nombre">
                    Nombre del proyecto
                </label>

                <input class="form-control" id="org-editar-nombre"
                       name="nombre" type="text" maxlength="80" required>
            </div>

            <div class="row">

                <div class="col-sm-6 org-campo">
                    <label class="form-label" for="org-editar-area">
                        Área de trabajo
                    </label>

                    <select class="form-select" id="org-editar-area"
                            name="area" required>

                        <option value="">Seleccioná un área</option>
                        <option value="Desarrollo web">Desarrollo web</option>
                        <option value="Bases de datos">Bases de datos</option>
                        <option value="Soporte tecnológico">Soporte tecnológico</option>
                        <option value="Capacitación digital">Capacitación digital</option>

                    </select>
                </div>

                <div class="col-sm-6 org-campo">
                    <label class="form-label" for="org-editar-modalidad">
                        Modalidad
                    </label>

                    <select class="form-select" id="org-editar-modalidad"
                            name="modalidad" required>

                        <option value="">Seleccioná una modalidad</option>
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Mixta">Mixta</option>

                    </select>
                </div>

            </div>

            <div class="row">

                <div class="col-sm-8 org-campo">
                    <label class="form-label" for="org-editar-ubicacion">
                        Ubicación
                    </label>

                    <input class="form-control" id="org-editar-ubicacion"
                           name="ubicacion" type="text" maxlength="120" required>
                </div>

                <div class="col-sm-4 org-campo">
                    <label class="form-label" for="org-editar-cupos">
                        Cupos disponibles
                    </label>

                    <input class="form-control" id="org-editar-cupos"
                           name="cupos" type="number"
                           min="1" max="10" step="1" required>
                </div>

            </div>

            <div class="org-campo">
                <label class="form-label" for="org-editar-descripcion">
                    Necesidad que se desea resolver
                </label>

                <textarea class="form-control" id="org-editar-descripcion"
                          name="descripcion" rows="3"
                          maxlength="800" required></textarea>
            </div>

            <div class="org-campo">
                <label class="form-label" for="org-editar-actividades">
                    Actividades propuestas
                </label>

                <textarea class="form-control" id="org-editar-actividades"
                          name="actividades" rows="3"
                          maxlength="800" required></textarea>
            </div>

            <div class="org-campo">
                <label class="form-label" for="org-editar-requisitos">
                    Requisitos para participar
                </label>

                <textarea class="form-control" id="org-editar-requisitos"
                          name="requisitos" rows="3"
                          maxlength="600" required></textarea>
            </div>

            <p class="org-mensaje" id="org-mensaje-editar"
               role="status" aria-live="polite"></p>

            <div class="org-acciones">

                <button class="btn btn-primary" type="submit"
                        id="org-boton-editar">
                    Guardar cambios
                </button>

                <button class="btn btn-light" type="button"
                        id="org-cancelar-edicion">
                    Cancelar
                </button>

            </div>

        </form>

    </div>

</section>
        <p class="org-aclaracion">Estos estados corresponden a la publicación. La selección de estudiantes requiere después la aprobación de su universidad.</p>
        
    </main>
    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>
    <script src="../../js/organizacion.js?v=4"></script>
</body>
</html>
