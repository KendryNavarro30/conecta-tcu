<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ORGANIZACION");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Panel de la organización</title>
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
            <a href="organizacion-panel.php" class="org-activo" aria-current="page">Resumen</a>
            <a href="organizacion-publicar.php">Publicar proyecto</a>
            <a href="organizacion-proyectos.php">Mis proyectos</a>
            <a href="organizacion-postulaciones.php">Postulaciones</a>
            <a href="organizacion-seguimiento.php">Seguimiento</a>
            <a href="organizacion-perfil.php">Mi organización</a>
            <form action="../../controladores/CerrarSesionControlador.php"
                method="post">

                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                <button type="submit" class="btn btn-primary">
                    Cerrar sesión
                </button>

            </form>
        </div>
    </nav>
    <main class="container org-contenido" id="contenido">
        <section class="org-bienvenida" aria-labelledby="org-bienvenida-titulo">
            <div>
                <p class="etiqueta">CONECTAMOS CONOCIMIENTO CON PROPÓSITO</p>
                <h1 id="org-bienvenida-titulo">Una idea puede abrir<br>nuevas oportunidades.</h1>
                <p>Bienvenida, Fundación Puentes. Publicá una necesidad y encontrá estudiantes que quieran aportar a tu comunidad.</p>
                <a class="btn btn-primary org-boton-dorado" href="organizacion-publicar.php">Publicar un proyecto <span aria-hidden="true">→</span></a>
            </div>
            <div class="org-sello" aria-hidden="true"><span>CONOCIMIENTO</span><strong>+</strong><span>COMUNIDAD</span></div>
        </section>
        <section class="row org-estadisticas" aria-label="Resumen de la organización">
            <div class="col-sm-4">
                <article class="org-metrica"><span>PROYECTOS PUBLICADOS</span><strong>03</strong>
                    <p>Necesidades que buscan apoyo.</p>
                </article>
            </div>
            <div class="col-sm-4">
                <article class="org-metrica"><span>POSTULACIONES POR REVISAR</span><strong>03</strong>
                    <p>Estudiantes que quieren participar.</p>
                </article>
            </div>
            <div class="col-sm-4">
                <article class="org-metrica"><span>ESTUDIANTES SELECCIONADOS</span><strong>00</strong>
                    <p>El siguiente paso comienza con una revisión.</p>
                </article>
            </div>
        </section>
        <div class="row">
            <section class="col-sm-8" aria-labelledby="org-recientes">
                <div class="org-encabezado-seccion">
                    <div>
                        <p class="etiqueta">TU ACTIVIDAD</p>
                        <h2 id="org-recientes">Postulaciones recientes</h2>
                    </div><a href="organizacion-postulaciones.php">Ver todas →</a>
                </div>
                <article class="org-lista-persona"><span class="org-iniciales" aria-hidden="true">LM</span>
                    <div>
                        <h3>Lucía Mora</h3>
                        <p>Ingeniería en Sistemas · Sistema de inventario</p><span class="org-estado">Pendiente de revisión</span>
                    </div><a class="btn btn-light" href="organizacion-revision.php#postulante-lucia">Revisar</a>
                </article>
                <article class="org-lista-persona"><span class="org-iniciales" aria-hidden="true">DS</span>
                    <div>
                        <h3>Daniel Solís</h3>
                        <p>Ingeniería Informática · Sistema de inventario</p><span class="org-estado">Pendiente de revisión</span>
                    </div><a class="btn btn-light" href="organizacion-revision.php#postulante-daniel">Revisar</a>
                </article>
                <article class="org-lista-persona"><span class="org-iniciales" aria-hidden="true">AR</span>
                    <div>
                        <h3>Andrea Rojas</h3>
                        <p>Ingeniería en Sistemas · Sitio web informativo</p><span class="org-estado">Pendiente de revisión</span>
                    </div><a class="btn btn-light" href="organizacion-revision.php#postulante-andrea">Revisar</a>
                </article>
            </section>
            <aside class="col-sm-4">
                <div class="org-guia">
                    <p class="etiqueta">CADA PASO CUENTA</p>
                    <h2>De la necesidad<br>a la colaboración.</h2>
                    <ol>
                        <li><strong>Publicá</strong> una necesidad clara.</li>
                        <li><strong>Revisá</strong> las postulaciones.</li>
                        <li><strong>Seleccioná</strong> a los estudiantes.</li>
                        <li><strong>Esperá</strong> la aprobación universitaria antes de la asignación.</li>
                    </ol><a href="organizacion-proyectos.php">Consultar mis proyectos →</a>
                </div>
            </aside>
        </div>
        <p class="org-demo">Vista de demostración · Datos ficticios. Los cambios se reinician al recargar o cambiar de página.</p>
    </main>
    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>
    <script src="../../js/organizacion.js"></script>
</body>

</html>