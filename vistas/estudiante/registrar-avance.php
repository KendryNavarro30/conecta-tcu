<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Registrar avance</title>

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

                <h2>Registrar avance del proyecto</h2>

                <p class="introduccion">
                    Completa el siguiente formulario para registrar
                    las actividades realizadas en tu proyecto de TCU.
                </p>

                <div class="row">
                    <div class="col-md-8">

                        <article class="paso">

                            <p class="etiqueta">REGISTRO DE AVANCE</p>

                            <h3>Información del avance</h3>

                            <form id="formulario-avance">

                                <div class="mb-3">
                                    <label for="proyecto" class="form-label">
                                        Proyecto asignado
                                    </label>

                                    <select id="proyecto"
                                        class="form-select"
                                        required>
                                        <option value="">
                                            Seleccione un proyecto
                                        </option>
                                        <option value="1">
                                            Desarrollo de sitio web
                                        </option>
                                        <option value="2">
                                            Alfabetización digital
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">
                                        Descripción del avance
                                    </label>

                                    <textarea id="descripcion"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Describe las actividades realizadas"
                                        required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="fecha" class="form-label">
                                        Fecha del avance
                                    </label>

                                    <input type="date"
                                        id="fecha"
                                        class="form-control"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="evidencia" class="form-label">
                                        Evidencia del avance
                                    </label>

                                    <input type="file"
                                        id="evidencia"
                                        class="form-control"
                                        required>

                                    <p class="mt-2">
                                        Adjunta un archivo como evidencia
                                        de las actividades realizadas.
                                    </p>
                                </div>

                                <button type="submit"
                                    class="btn btn-primary">
                                    Registrar avance
                                </button>

                                <a href="mis-proyectos.php"
                                    class="btn btn-light">
                                    Cancelar
                                </a>

                            </form>

                            <p id="mensaje" class="mt-3"></p>

                        </article>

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
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>

    <script>
        const parametros = new URLSearchParams(window.location.search);
        const idProyecto = parametros.get("id");

        if (idProyecto === "1" || idProyecto === "2") {
            document.getElementById("proyecto").value = idProyecto;
        }


        document.getElementById("formulario-avance")
            .addEventListener("submit", function(evento) {

                evento.preventDefault();

                const proyecto = document.getElementById("proyecto").value;
                const descripcion = document.getElementById("descripcion").value;
                const fecha = document.getElementById("fecha").value;
                const evidencia = document.getElementById("evidencia").files[0];

                if (!proyecto || !descripcion.trim() || !fecha || !evidencia) {
                    document.getElementById("mensaje").textContent =
                        "Debe completar todos los campos.";
                    return;
                }

                const avance = {
                    proyecto: proyecto,
                    descripcion: descripcion,
                    fecha: fecha,
                    evidencia: evidencia.name
                };

                const avances = JSON.parse(
                    localStorage.getItem("avancesTCU") || "[]"
                );

                avances.push(avance);

                localStorage.setItem(
                    "avancesTCU",
                    JSON.stringify(avances)
                );

                document.getElementById("mensaje").textContent =
                    "Avance registrado correctamente. Se guardaron los datos y el nombre de la evidencia, no el archivo.";

                document.getElementById("formulario-avance").reset();
            });
    </script>

</body>

</html>