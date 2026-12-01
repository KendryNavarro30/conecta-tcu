<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Mis proyectos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
</head>

<body>

    <header class="encabezado">
        <div class="container barra">
            <a class="marca" href="../../index.html">Conecta <strong>TCU</strong></a>

            <nav class="menu">
                <a href="panel-estudiante.php">Panel principal</a>
                <a href="proyectos.php">Proyectos disponibles</a>
                <a href="mis-postulaciones.php">Mis postulaciones</a>
                <a href="mis-proyectos.php">Mis proyectos</a>
                <a href="perfil-estudiante.php">Mi perfil</a>
            </nav>

            <div class="accesos">
                <form action="../../controladores/CerrarSesionControlador.php"
                    method="post">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                    <button type="submit" class="btn btn-primary">
                        Cerrar sesión
                    </button>

                </form>
            </div>
        </div>
    </header>

    <main>
        <section class="seccion">
            <div class="container">

                <p class="etiqueta">ESPACIO DEL ESTUDIANTE</p>

                <h2>Mis proyectos asignados</h2>

                <p class="introduccion">
                    Consulta los proyectos de TCU que tienes asignados
                    y revisa el estado de cada uno.
                </p>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <article class="paso">

                            <p class="etiqueta">TECNOLOGÍA</p>

                            <h3>Desarrollo de sitio web</h3>

                            <p>
                                <strong>Organización:</strong>
                                Asociación Comunitaria Esperanza.
                            </p>

                            <p>
                                <strong>Estado:</strong>
                                En ejecución
                            </p>

                            <p>
                                Desarrollo de un sitio web para mejorar
                                la comunicación con la comunidad.
                            </p>

                            <a href="detalle-proyecto.php?id=1"
                                class="btn btn-primary">
                                Ver detalle
                            </a>

                        </article>
                    </div>

                    <div class="col-md-6 mb-4">
                        <article class="paso">

                            <p class="etiqueta">EDUCACIÓN</p>

                            <h3>Alfabetización digital</h3>

                            <p>
                                <strong>Organización:</strong>
                                Fundación Nuevas Oportunidades.
                            </p>

                            <p>
                                <strong>Estado:</strong>
                                En ejecución
                            </p>

                            <p>
                                Apoyo en capacitaciones tecnológicas
                                para personas de la comunidad.
                            </p>

                            <a href="detalle-proyecto.php?id=2"
                                class="btn btn-primary">
                                Ver detalle
                            </a>

                        </article>
                    </div>

                </div>

            </div>
        </section>
    </main>

    <footer class="pie">
        <div class="container pie-interior">
            <p>
                <strong>Conecta TCU</strong>
                <br>Conocimiento con propósito.
            </p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>

</body>

</html>