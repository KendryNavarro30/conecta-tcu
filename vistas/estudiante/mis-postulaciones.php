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

    <main class="container seccion">

        <div class="introduccion">
            <h1>Mis postulaciones</h1>
            <p>
                Consulta los proyectos a los que se ha postulado
                y revisa el estado de cada solicitud.
            </p>
        </div>

        <div class="row mt-4">

            <div class="col-md-6 mb-4">
                <article class="paso">
                    <h3>Alfabetización digital</h3>
                    <p><strong>Organización:</strong> Fundación Nuevas Oportunidades</p>
                    <p><strong>Fecha de postulación:</strong> 15/10/2026</p>
                    <p>
                        <strong>Estado:</strong>
                        <span class="estado estado-revision">En revisión</span>
                    </p>
                </article>
            </div>

            <div class="col-md-6 mb-4">
                <article class="paso">
                    <h3>Educación ambiental comunitaria</h3>
                    <p><strong>Organización:</strong> Asociación Verde Futuro</p>
                    <p><strong>Fecha de postulación:</strong> 20/10/2026</p>
                    <p>
                        <strong>Estado:</strong>
                        <span class="estado estado-aprobada">Aprobada</span>
                    </p>
                </article>
            </div>

            <div class="col-md-6 mb-4">
                <article class="paso">
                    <h3>Promoción de hábitos saludables</h3>
                    <p><strong>Organización:</strong> Centro Comunitario Bienestar</p>
                    <p><strong>Fecha de postulación:</strong> 25/10/2026</p>
                    <p>
                        <strong>Estado:</strong>
                        <span class="estado estado-pendiente">Pendiente</span>
                    </p>
                </article>
            </div>

        </div>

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

</body>

</html>