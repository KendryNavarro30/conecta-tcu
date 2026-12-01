<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Seguimiento de proyectos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" href="../../css/organizacion.css">
</head>

<body class="org-pagina">

    <header class="encabezado">
        <div class="container barra">

            <a class="marca" href="../../index.html">
                Conecta <strong>TCU</strong>
            </a>

            <p class="org-rol">ESPACIO DE ORGANIZACIÓN</p>

            <div class="org-cuenta">
                <a class="org-avatar"
                   href="organizacion-perfil.php">FP</a>

                <div>
                    <a href="organizacion-perfil.php">
                        Fundación Puentes
                    </a>
                    <span>Organización de ejemplo</span>
                </div>
            </div>

        </div>
    </header>

    <nav class="org-navegacion">
        <div class="container org-enlaces">

            <a href="organizacion-panel.php">Resumen</a>
            <a href="organizacion-publicar.php">Publicar proyecto</a>
            <a href="organizacion-proyectos.php">Mis proyectos</a>
            <a href="organizacion-postulaciones.php">Postulaciones</a>
            <a href="organizacion-seguimiento.php"
               class="org-activo">Seguimiento</a>
            <a href="organizacion-perfil.php">Mi organización</a>

        </div>
    </nav>

    <main class="container org-contenido">

        <div class="org-titulo-pagina">
            <div>
                <p class="etiqueta">CONTROL DE PARTICIPACIÓN</p>

                <h1>Proyectos asignados</h1>

                <p class="org-descripcion">
                    Consulta los estudiantes seleccionados
                    y revisa el seguimiento de sus avances.
                </p>
            </div>
        </div>

        <article class="org-proyecto">

            <div class="org-proyecto-superior">
                <p class="org-codigo">PROYECTO 01</p>
                <span class="org-estado">En ejecución</span>
            </div>

            <h2>Desarrollo de sitio web</h2>

            <p class="org-descripcion">
    Desarrollo de un sitio web para mejorar
    la comunicación con la comunidad.
</p>

            <h3>Estudiantes seleccionados</h3>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Avances</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Lucía Rodríguez</td>
                            <td>En ejecución</td>
                            <td>Datos de ejemplo</td>
                        </tr>
                        <tr>
                            <td>Carlos Méndez</td>
                            <td>En ejecución</td>
                            <td>Datos de ejemplo</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>Seguimiento de avances</h3>

            <p>
    Los estudiantes se encuentran realizando
    actividades relacionadas con el diseño
    y desarrollo del sitio web.
</p>

            <div id="avances-proyecto-1"></div>

        </article>


        <article class="org-proyecto">

            <div class="org-proyecto-superior">
                <p class="org-codigo">PROYECTO 02</p>
                <span class="org-estado">En ejecución</span>
            </div>

            <h2>Alfabetización digital</h2>

            <p class="org-descripcion">
    Apoyo en capacitaciones tecnológicas
    para personas de la comunidad.
</p>

            <h3>Estudiantes seleccionados</h3>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Avances</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Andrea Vargas</td>
                            <td>En ejecución</td>
                            <td>Datos de ejemplo</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>Seguimiento de avances</h3>

            <p>
    Los estudiantes están realizando
    actividades de capacitación tecnológica
    para apoyar a personas de la comunidad.
</p>

            <div id="avances-proyecto-2"></div>

        </article>

        <p class="org-demo">
    Vista de demostración · Los avances registrados
    se muestran utilizando el almacenamiento local
    del navegador. Los estudiantes y sus estados
    son datos de ejemplo.
</p>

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
    const avances = JSON.parse(
        localStorage.getItem("avancesTCU") || "[]"
    );

    console.log("Avances registrados:", avances);
    const avancesProyecto1 = avances.filter(function(avance) {
    return avance.proyecto === "1";
});

const avancesProyecto2 = avances.filter(function(avance) {
    return avance.proyecto === "2";
});

const contenedor1 = document.getElementById("avances-proyecto-1");

if (avancesProyecto1.length > 0) {
    avancesProyecto1.forEach(function(avance) {
        const parrafo = document.createElement("p");

        parrafo.textContent = avance.fecha + " - " + avance.descripcion;

        contenedor1.appendChild(parrafo);
    });
} else {
    contenedor1.textContent =
        "Todavía no hay avances vinculados a este proyecto.";
}

const contenedor2 = document.getElementById("avances-proyecto-2");

if (avancesProyecto2.length > 0) {
    avancesProyecto2.forEach(function(avance) {
        const parrafo = document.createElement("p");

        parrafo.textContent = avance.fecha + " - " + avance.descripcion;

        contenedor2.appendChild(parrafo);
    });
} else {
    contenedor2.textContent =
        "Todavía no hay avances vinculados a este proyecto.";
}

</script>

</body>
</html>
