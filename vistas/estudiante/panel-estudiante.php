<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Panel del estudiante</title>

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
                <a href="solicitar-aprobacion.php">Solicitar aprobación</a>
                <a href="estado-solicitud.php">Mi solicitud</a>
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

                <h2>Bienvenido!</h2>

                <p class="introduccion">
                    Aquí puede consultar proyectos disponibles,
                    administrar postulaciones y mantener actualizado
                    su perfil estudiantil.
                </p>

                <div class="row">



                    <div class="col-sm-4">
                        <article class="paso">
                            <p class="numero">12</p>
                            <h3>Proyectos disponibles</h3>
                            <p>
                                Consulta las oportunidades de TCU
                                publicadas por las organizaciones.
                            </p>
                        </article>
                    </div>

                    <div class="col-sm-4">
                        <article class="paso">
                            <p class="numero">3</p>
                            <h3>Mis postulaciones</h3>
                            <p>
                                Cantidad de proyectos a los que
                                ha enviado una postulación.
                            </p>
                        </article>
                    </div>

                    <div class="col-sm-4">
                        <article class="paso">
                            <p class="numero">2</p>
                            <h3>En revisión</h3>
                            <p>
                                Postulaciones que todavía
                                esperan una respuesta.
                            </p>
                        </article>
                    </div>
                    <div class="mt-5">

                        <p class="etiqueta">OPORTUNIDADES PARA PARTICIPAR</p>

                        <h2>Proyectos disponibles</h2>

                        <p class="introduccion">
                            Explora algunas oportunidades de TCU que le puedan interesar.
                        </p>

                        <div class="row">

                            <div class="col-sm-6">
                                <article class="paso">
                                    <p class="etiqueta">TECNOLOGÍA</p>

                                    <h3>Desarrollo de sitio web</h3>

                                    <p>
                                        <strong>Organización:</strong>
                                        Asociación Comunitaria Esperanza.
                                    </p>

                                    <p>
                                        Apoyo en la creación de un sitio web
                                        para mejorar la comunicación de la
                                        organización con la comunidad.
                                    </p>

                                    <a href="proyectos.php" class="btn btn-primary">
                                        Ver proyecto
                                    </a>
                                </article>
                            </div>

                            <div class="col-sm-6">
                                <article class="paso">
                                    <p class="etiqueta">SOPORTE TÉCNICO</p>

                                    <h3>Alfabetización digital</h3>

                                    <p>
                                        <strong>Organización:</strong>
                                        Fundación Nuevas Oportunidades.
                                    </p>

                                    <p>
                                        Colaboración en actividades de
                                        capacitación tecnológica para
                                        personas de la comunidad.
                                    </p>

                                    <a href="proyectos.php" class="btn btn-primary">
                                        Ver proyecto
                                    </a>
                                </article>
                            </div>

                        </div>

                        <div class="text-center mt-4">
                            <a href="proyectos.php" class="btn btn-light">
                                Consultar todos los proyectos
                            </a>
                        </div>

                    </div>

                    <div class="mt-5">

                        <p class="etiqueta">ACCESOS DIRECTOS</p>

                        <h2>¿Qué deseas hacer?</h2>

                        <div class="row">

                            <div class="col-sm-4">
                                <article class="tarjeta-perfil">
                                    <div class="card-body">
                                        <h3>Buscar proyectos</h3>
                                        <p>
                                            Encuentra nuevas oportunidades
                                            para realizar tu TCU.
                                        </p>
                                        <a href="proyectos.php" class="btn btn-primary">
                                            Explorar proyectos
                                        </a>
                                    </div>
                                </article>
                            </div>

                            <div class="col-sm-4">
                                <article class="tarjeta-perfil">
                                    <div class="card-body">
                                        <h3>Mis postulaciones</h3>
                                        <p>
                                            Consulta tus solicitudes y
                                            revisa su estado actual.
                                        </p>
                                        <a href="mis-postulaciones.php" class="btn btn-primary">
                                            Consultar postulaciones
                                        </a>
                                    </div>
                                </article>
                            </div>

                            <div class="col-sm-4">
                                <article class="tarjeta-perfil">
                                    <div class="card-body">
                                        <h3>Mi perfil</h3>
                                        <p>
                                            Consulta y actualiza tu
                                            información estudiantil.
                                        </p>
                                        <a href="perfil-estudiante.php" class="btn btn-primary">
                                            Ver mi perfil
                                        </a>
                                    </div>
                                </article>
                            </div>

                        </div>
                    </div>


                </div>

            </div>
        </section>

    </main>


    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>

</body>

</html>