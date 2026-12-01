<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Detalle del proyecto</title>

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

                <p class="etiqueta">SEGUIMIENTO DEL ESTUDIANTE</p>

                <h2>Detalle del proyecto asignado</h2>

                <p class="introduccion">
                    Consulta la información, las actividades
                    y el estado actual de tu proyecto de TCU.
                </p>

                <div class="row">

                    <div class="col-md-8 mb-4">
                        <article class="paso">

                            <p class="etiqueta">INFORMACIÓN GENERAL</p>

                            <h3 id="nombre-proyecto">Desarrollo de sitio web</h3>

                            <p>
                                <strong>Organización:</strong>
                                <span id="organizacion">
                                    Asociación Comunitaria Esperanza.
                                </span>
                            </p>

                            <p>
                                <strong>Área:</strong>
                                <span id="area">Tecnología</span>
                            </p>

                            <p>
                                <strong>Descripción:</strong>
                                <span id="descripcion">
                                    Desarrollo de un sitio web para mejorar
                                    la comunicación con la comunidad.
                                </span>
                            </p>

                            <p>
                                <strong>Estado:</strong>
                                <span id="estado">En ejecución</span>
                            </p>



                        </article>
                    </div>

                    <div class="col-md-4 mb-4">
                        <article class="paso">

                            <p class="etiqueta">ACTIVIDADES</p>

                            <h3>Actividades asignadas</h3>

                            <ul id="actividades">
                                <li>Revisar las necesidades de la organización.</li>
                                <li>Diseñar la estructura del sitio web.</li>
                                <li>Desarrollar las páginas principales.</li>
                                <li>Realizar pruebas de funcionamiento.</li>
                            </ul>

                        </article>
                    </div>

                </div>


                <div class="mt-4">

                    <a id="enlace-registrar"
                        href="registrar-avance.php"
                        class="btn btn-primary">
                        Registrar avance
                    </a>


                    <a id="enlace-historial"
                        href="historial-avances.php"
                        class="btn btn-light">
                        Ver historial
                    </a>


                    <a href="mis-proyectos.php"
                        class="btn btn-light">
                        Volver a mis proyectos
                    </a>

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

    <script>
        const proyectos = {
            1: {
                nombre: "Desarrollo de sitio web",
                organizacion: "Asociación Comunitaria Esperanza",
                area: "Tecnología",
                descripcion: "Desarrollo de un sitio web para mejorar la comunicación con la comunidad.",
                estado: "En ejecución",
                actividades: [
                    "Revisar las necesidades de la organización.",
                    "Diseñar la estructura del sitio web.",
                    "Desarrollar las páginas principales.",
                    "Realizar pruebas de funcionamiento."
                ]
            },

            2: {
                nombre: "Alfabetización digital",
                organizacion: "Fundación Nuevas Oportunidades",
                area: "Educación",
                descripcion: "Apoyo en capacitaciones tecnológicas para personas de la comunidad.",
                estado: "En ejecución",
                actividades: [
                    "Preparar materiales de capacitación.",
                    "Organizar las sesiones de aprendizaje.",
                    "Brindar apoyo a los participantes.",
                    "Registrar las actividades realizadas."
                ]
            }
        };

        const parametros = new URLSearchParams(window.location.search);
        const id = parametros.get("id") || "1";
        const proyecto = proyectos[id];
        document.getElementById("enlace-registrar").href =
            "registrar-avance.php?id=" + id;
        document.getElementById("enlace-historial").href =
            "historial-avances.php?id=" + id;


        if (proyecto) {
            document.getElementById("nombre-proyecto").textContent = proyecto.nombre;
            document.getElementById("organizacion").textContent = proyecto.organizacion;
            document.getElementById("area").textContent = proyecto.area;
            document.getElementById("descripcion").textContent = proyecto.descripcion;
            document.getElementById("estado").textContent = proyecto.estado;

            const lista = document.getElementById("actividades");
            lista.innerHTML = "";

            proyecto.actividades.forEach(function(actividad) {
                const elemento = document.createElement("li");
                elemento.textContent = actividad;
                lista.appendChild(elemento);
            });
        } else {
            document.getElementById("nombre-proyecto").textContent =
                "Proyecto no encontrado";

            document.getElementById("organizacion").textContent = "";
            document.getElementById("area").textContent = "";
            document.getElementById("descripcion").textContent = "";
            document.getElementById("estado").textContent = "";
            document.getElementById("actividades").innerHTML = "";
        }
    </script>

</body>

</html>