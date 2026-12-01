<?php

require_once __DIR__ . "/../../config/sesion.php";

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$mensaje = $_SESSION["error_login"] ?? "";
unset($_SESSION["error_login"]);

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Inicio de sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="container barra">
            <a class="marca" href="../../index.html">Conecta <strong>TCU</strong></a>
            <nav class="menu">
                <a href="../../index.html">Inicio</a>
                <a href="../../index.html#como-funciona">Cómo funciona</a>
                <a href="../../index.html#perfiles">Perfiles</a>
            </nav>
            <div class="accesos">
                <a class="enlace-ingreso" href="login.php">Ingresar</a>
                <a class="btn btn-primary" href="registro.html">Crear cuenta</a>
            </div>
        </div>
    </header>

    <main class="pagina-formulario">
        <div class="container">
            <div class="row">
                <section class="col-sm-5 presentacion-formulario">
                    <a href="../../index.html">Volver al inicio</a>
                    <p class="etiqueta">CADA PERFIL APORTA AL PROCESO</p>
                    <h1>Sigamos conectando ideas con oportunidades.</h1>
                    <p>Selecciona el perfil con el que vas a participar en Conecta TCU.</p>
                    <ul class="resumen-perfiles">
                        <li><strong>Estudiante:</strong> consulta proyectos, postulaciones y avances.</li>
                        <li><strong>Organización:</strong> gestiona sus proyectos y las postulaciones recibidas.</li>
                        <li><strong>Universidad:</strong> revisa solicitudes y acompaña los proyectos de sus estudiantes.</li>
                    </ul>
                </section>

                <section class="col-sm-7">
                    <div class="card tarjeta-formulario">
                        <div class="card-body">
                            <p class="etiqueta">BIENVENIDO DE NUEVO</p>
                            <h2>Iniciar sesión</h2>
                            <p>Selecciona tu perfil y completa los datos de acceso.</p>
                            

                            <form action="../../controladores/AccesoControlador.php" method="post">

                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                                <div class="mb-3">
                                    <label for="perfil" class="form-label">Tipo de perfil</label>

                                    <select id="perfil" name="perfil" class="form-select" required>
                                        <option value="">Selecciona tu perfil</option>
                                        <option value="estudiante">Estudiante</option>
                                        <option value="organizacion">Organización</option>
                                        <option value="universidad">Universidad</option>
                                    </select>
                                </div>

                                <p id="aviso-perfil" class="aviso-perfil">
                                    Selecciona el perfil con el que vas a ingresar.
                                </p>

                                <div class="mb-3">
                                    <label for="usuario" class="form-label">
                                        Correo o nombre de usuario
                                    </label>

                                    <input type="text" id="usuario" name="usuario"
                                        class="form-control" maxlength="150" required>
                                </div>

                                <div class="mb-3">
                                    <label for="clave-ingreso" class="form-label">Contraseña</label>

                                    <input type="password" id="clave-ingreso" name="clave"
                                        class="form-control" required>
                                </div>

                                <p id="mensaje-ingreso" class="mensaje" role="alert">
                                    <?php echo htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8"); ?>
                                </p>

                                <button type="submit" id="boton-ingreso"
                                    class="btn btn-primary boton-formulario">
                                    Ingresar
                                </button>

                            </form>
                            <p class="cambio-formulario">¿Eres estudiante y todavía no tienes cuenta? <a href="registro.html">Regístrate</a></p>
                            <p class="ayuda">Las cuentas de organizaciones y universidades se asignan previamente a sus encargados.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="pie">
        <div class="container pie-interior">
            <p><strong>Conecta TCU</strong><br>Conocimiento con propósito.</p>
            <p>Proyecto académico · Grupo 4 · SC-502 · 2026</p>
        </div>
    </footer>

    <script src="../../js/validaciones1.js"></script>

    <script>
        document.getElementById("perfil").addEventListener("change", function() {
            actualizarPerfil();
        });
    </script>
</body>

</html>