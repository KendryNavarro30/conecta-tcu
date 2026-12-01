<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("ESTUDIANTE");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conecta TCU | Mi perfil</title>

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


    <main class="container seccion pb-5">

        <div class="introduccion">
            <h1>Mi perfil</h1>
            <p>
                Consulta y actualiza tu información personal
                y académica.
            </p>
        </div>

        <div class="row mt-4">
            <div class="col-lg-8 mx-auto">

                <article class="paso">

                    <h3>Información personal</h3>

                    <p><strong>Nombre:</strong> <span id="mostrarNombre"></span></p>
                    <p><strong>Apellidos:</strong> <span id="mostrarApellidos"></span></p>
                    <p><strong>Correo electrónico:</strong> <span id="mostrarCorreo"></span></p>
                    <p><strong>Universidad:</strong> <span id="mostrarUniversidad"></span></p>

                </article>


            </div>
        </div>

        <div class="row mt-4" id="formularioEdicion" style="display: none;">
            <div class="col-lg-8 mx-auto">

                <div class="card tarjeta-formulario">

                    <div class="card-body">

                        <p class="etiqueta">ACTUALIZAR INFORMACIÓN</p>
                        <h2>Editar perfil</h2>
                        <p>Modifica los datos que deseas actualizar.</p>

                        <form>

                            <div class="row">

                                <div class="col-sm-6 mb-3">
                                    <label for="nombre-perfil" class="form-label">
                                        Nombre
                                    </label>
                                    <input type="text" class="form-control" id="nombre-perfil" name="nombre">
                                </div>

                                <div class="col-sm-6 mb-3">
                                    <label for="apellidos-perfil" class="form-label">
                                        Apellidos
                                    </label>
                                    <input type="text" class="form-control" id="apellidos-perfil" name="apellidos">
                                </div>

                            </div>

                            <div class="mb-3">
                                <label for="correo-perfil" class="form-label">
                                    Correo electrónico
                                </label>
                                <input type="email" class="form-control" id="correo-perfil" name="correo">
                            </div>

                            <div class="mb-3">
                                <label for="universidad-perfil" class="form-label">
                                    Universidad
                                </label>
                                <input type="text" class="form-control" id="universidad-perfil" name="universidad">
                            </div>

                            <button type="button" class="btn btn-primary" id="botonGuardarPerfil">
                                Guardar cambios
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <div class="text-end mt-3">
            <button type="button" class="btn btn-primary" id="botonEditarPerfil">
                Editar perfil
            </button>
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

    <script src="../../js/perfil-estudiante.js"></script>

</body>

</html>