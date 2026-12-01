<?php

require_once __DIR__ . "/../../config/sesion.php";

$usuarioActual = exigirPerfil("UNIVERSIDAD");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conecta TCU | Proyectos aprobados</title>

    
<link rel="stylesheet" href="../../css/universidad.css">

</head>
<body>

    
<header class="barra-superior">
  <div class="contenedor barra-interior">
    <a class="marca" href="../../index.html" aria-label="Conecta TCU, ir al inicio">
      Conecta <span>TCU</span>
    </a>

    <nav class="navegacion" aria-label="Navegación principal">
      <a href="universidad-panel.php">Panel</a>
      <a href="universidad-solicitudes.php">Solicitudes</a>
      <a href="universidad-perfil.php">Mi perfil</a>
      <a href="../../index.html">Inicio</a>
    </nav>

    <div class="acciones-cabecera">
      <span class="sello">Universidad</span>
    </div>
  </div>
</header>


    <main>
        <section class="seccion">
            <div class="contenedor">

                <h1>Proyectos aprobados</h1>

                <p>
                    Consultá los proyectos aprobados por la universidad
                    y sus estados.
                </p>

                <a href="universidad-panel.php"
                   class="boton boton-azul">
                    Volver al panel
                </a>

                <div class="panel mt-4 p-4 bg-white border rounded">

                    <h2 class="titulo-elegante">
                        Sitio web para una fundación
                    </h2>

                    <p>
                        <strong>Estudiante:</strong> Max Zamora
                    </p>

                    <p>
                        <strong>Organización:</strong> Fundación Crecer
                    </p>

                    <p>
                        <strong>Universidad:</strong> Universidad Fidélitas
                    </p>

                    <p>
                        <strong>Estado:</strong> Aprobado
                    </p>

                    <p>
                        <strong>Horas estimadas:</strong> 150 horas
                    </p>

                    <a href="universidad-revision.php?id=2"
                       class="boton boton-contorno">
                        Consultar proyecto
                    </a>

                </div>

            </div>
        </section>
    </main>


<footer class="pie-pagina">

  <div class="contenedor pie-interior">
    <div>
      <strong>Conecta TCU</strong>
      <p>Conocimiento con propósito.</p>
    </div>

    <div>
      Proyecto académico · Grupo 4 · SC-502 · 2026
    </div>
  </div>
</footer>

</body>
</html>
