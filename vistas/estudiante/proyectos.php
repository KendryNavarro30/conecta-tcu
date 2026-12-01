<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Proyectos disponibles</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
</head>

<body>

    <header class="encabezado">
        <div class="container barra">

            <a class="marca" href="../../index.html">
                Conecta <strong>TCU</strong>
            </a>

            <nav class="menu">
                <a href="panel-estudiante.php">Panel principal</a>
                <a href="proyectos.php">Proyectos disponibles</a>
                <a href="mis-postulaciones.php">Mis postulaciones</a>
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

                <p class="etiqueta">OPORTUNIDADES DE TCU</p>

                <h2>Proyectos disponibles</h2>

                <p class="introduccion">
                    Explora los proyectos de TCU disponibles y encuentra
                    una oportunidad que se adapte a sus intereses,
                    habilidades y disponibilidad.
                </p>

                <div class="mt-4">

                    <div class="row">

                        <div class="col-md-6">
                            <label for="buscarProyecto" class="form-label">
                                Buscar proyecto
                            </label>

                            <input type="text" id="buscarProyecto" class="form-control"
                                placeholder="Escribe el nombre del proyecto...">
                        </div>

                        <div class="col-md-3">
                            <label for="filtroCategoria" class="form-label">
                                Categoría
                            </label>

                            <select id="filtroCategoria" class="form-select">
                                <option value="">Todas</option>
                                <option value="Tecnología">Tecnología</option>
                                <option value="Educación">Educación</option>
                                <option value="Ambiente">Ambiente</option>
                                <option value="Salud">Salud</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="filtroModalidad" class="form-label">
                                Modalidad
                            </label>

                            <select id="filtroModalidad" class="form-select">
                                <option value="">Todas</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                                <option value="Mixta">Mixta</option>
                            </select>
                        </div>

                    </div>

                </div>


                <div class="mt-5">

                    <p class="etiqueta">OPORTUNIDADES DISPONIBLES</p>

                    <p>
                        Se encontraron <strong id="contadorProyectos">4 proyectos disponibles</strong>
                        para realizar tu Trabajo Comunal Universitario.
                    </p>

                    <div class="row">


                        <div class="col-md-6 mb-4">
                            <article class="paso tarjeta-proyecto" data-categoria="Tecnología"
                                data-modalidad="Presencial">

                                <p class="etiqueta">TECNOLOGÍA</p>

                                <h3>Desarrollo de sitio web comunitario</h3>

                                <p>
                                    <strong>Organización:</strong>
                                    Asociación Comunitaria Esperanza.
                                </p>

                                <p>
                                    Apoyo en la creación y organización
                                    de un sitio web para mejorar la
                                    comunicación con la comunidad.
                                </p>

                                <p>
                                    <strong>Modalidad:</strong> Presencial
                                </p>

                                <a href="detalle-proyecto.php" class="btn btn-primary">
                                    Ver detalles
                                </a>

                            </article>
                        </div>


                        <div class="col-md-6 mb-4">
                            <article class="paso tarjeta-proyecto" data-categoria="Educación" data-modalidad="Mixta">

                                <p class="etiqueta">EDUCACIÓN</p>

                                <h3>Alfabetización digital</h3>

                                <p>
                                    <strong>Organización:</strong>
                                    Fundación Nuevas Oportunidades.
                                </p>

                                <p>
                                    Colaboración en actividades de
                                    capacitación tecnológica dirigidas
                                    a personas de la comunidad.
                                </p>

                                <p>
                                    <strong>Modalidad:</strong> Mixta
                                </p>

                                <a href="detalle-proyecto.php" class="btn btn-primary">
                                    Ver detalles
                                </a>

                            </article>
                        </div>


                        <div class="col-md-6 mb-4">
                            <article class="paso tarjeta-proyecto" data-categoria="Ambiente"
                                data-modalidad="Presencial">

                                <p class="etiqueta">AMBIENTE</p>

                                <h3>Educación ambiental comunitaria</h3>

                                <p>
                                    <strong>Organización:</strong>
                                    Asociación Verde Futuro.
                                </p>

                                <p>
                                    Participación en actividades educativas
                                    relacionadas con el cuidado del ambiente
                                    y la gestión de residuos.
                                </p>

                                <p>
                                    <strong>Modalidad:</strong> Presencial
                                </p>

                                <a href="detalle-proyecto.php" class="btn btn-primary">
                                    Ver detalles
                                </a>

                            </article>
                        </div>


                        <div class="col-md-6 mb-4">
                            <article class="paso tarjeta-proyecto" data-categoria="Salud" data-modalidad="Virtual">

                                <p class="etiqueta">SALUD</p>

                                <h3>Promoción de hábitos saludables</h3>

                                <p>
                                    <strong>Organización:</strong>
                                    Centro Comunitario Bienestar.
                                </p>

                                <p>
                                    Apoyo en actividades informativas
                                    orientadas a promover hábitos saludables
                                    dentro de la comunidad.
                                </p>

                                <p>
                                    <strong>Modalidad:</strong> Virtual
                                </p>

                                <a href="detalle-proyecto.php" class="btn btn-primary">
                                    Ver detalles
                                </a>

                            </article>
                        </div>

                    </div>

                </div>


            </div>
        </section>

    </main>

    <footer class="pie">
        <div class="container pie-interior">

            <p>
                <strong>Conecta TCU</strong><br>
                Conocimiento con propósito.
            </p>

            <p>
                Proyecto académico · Grupo 4 · SC-502 · 2026
            </p>

        </div>
    </footer>

    <script src="../../js/proyectos.js"></script>

</body>

</html>