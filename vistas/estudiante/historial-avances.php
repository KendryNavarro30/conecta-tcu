<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Historial de avances</title>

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

                <h2>Historial de avances</h2>

                <p class="introduccion">
                    Consulta los avances que has registrado
                    en tus proyectos de TCU.
                </p>

                <article class="paso">

                    <p class="etiqueta">AVANCES REGISTRADOS</p>

                    <h3>Registro de actividades</h3>

                    <div class="table-responsive">

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Descripción</th>
                                    <th>Fecha</th>
                                    <th>Evidencia</th>
                                </tr>
                            </thead>

                            <tbody id="tabla-avances">
                            </tbody>
                        </table>

                    </div>

                    <p id="mensaje-historial"></p>

                </article>

                <div class="mt-4">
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
        const avances = JSON.parse(
            localStorage.getItem("avancesTCU") || "[]"
        );

        const tabla = document.getElementById("tabla-avances");
        const mensaje = document.getElementById("mensaje-historial");

        const nombresProyectos = {
            "1": "Desarrollo de sitio web",
            "2": "Alfabetización digital"
        };

        const parametros = new URLSearchParams(window.location.search);
        const idProyecto = parametros.get("id");

        const avancesFiltrados = idProyecto ?
            avances.filter(function(avance) {
                return avance.proyecto === idProyecto;
            }) :
            avances;

        if (avancesFiltrados.length === 0) {
            mensaje.textContent =
                "No hay avances registrados para mostrar.";
        } else {
            avancesFiltrados.forEach(function(avance) {

                const fila = document.createElement("tr");

                const proyecto = document.createElement("td");
                proyecto.textContent =
                    nombresProyectos[avance.proyecto] || "Proyecto desconocido";

                const descripcion = document.createElement("td");
                descripcion.textContent = avance.descripcion;

                const fecha = document.createElement("td");
                fecha.textContent = avance.fecha;

                const evidencia = document.createElement("td");
                evidencia.textContent = avance.evidencia;

                fila.appendChild(proyecto);
                fila.appendChild(descripcion);
                fila.appendChild(fecha);
                fila.appendChild(evidencia);

                tabla.appendChild(fila);
            });
        }
    </script>

</body>

</html>