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

        <div id="proyectos-asignados">
    <p>Cargando proyectos asignados...</p>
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

<script>
    const contenedor = document.getElementById("proyectos-asignados");

    function escaparTexto(texto) {
        const elemento = document.createElement("div");
        elemento.textContent = texto ?? "";
        return elemento.innerHTML;
    }

    async function cargarProyectosAsignados() {
        try {
            const respuesta = await fetch(
                "../../controladores/OrganizacionControlador.php?accion=listar_proyectos_asignados"
            );

            const datos = await respuesta.json();

            if (!datos.success) {
                contenedor.textContent = datos.mensaje;
                return;
            }

            contenedor.innerHTML = "";

            if (datos.proyectos.length === 0) {
                contenedor.textContent = "No hay proyectos asignados.";
                return;
            }

            const respuestaAvances = await fetch(
    "../../controladores/OrganizacionControlador.php?accion=listar_avances"
);

const datosAvances = await respuestaAvances.json();

if (!datosAvances.success) {
    throw new Error("No se pudieron cargar los avances.");
}

const avances = datosAvances.avances;

            datos.proyectos.forEach(function(proyecto) {
                const tarjeta = document.createElement("article");

                tarjeta.className = "org-proyecto";

                tarjeta.innerHTML = `
                    <div class="org-proyecto-superior">
                        <p class="org-codigo">
                            PROYECTO ${escaparTexto(proyecto.id_proyecto)}
                        </p>

                        <span class="org-estado">
                            ${escaparTexto(proyecto.estado.replaceAll("_", " "))}
                        </span>
                    </div>

                    <h2>${escaparTexto(proyecto.proyecto)}</h2>

                    <p class="org-descripcion">
                        ${escaparTexto(proyecto.descripcion)}
                    </p>

                    <h3>Estudiantes seleccionados</h3>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Estudiante</th>
                                    <th>Estado</th>
                                    <th>Horas registradas</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>
                                        ${escaparTexto(proyecto.nombre)}
                                        ${escaparTexto(proyecto.apellidos)}
                                    </td>

                                    <td>
                                        ${escaparTexto(proyecto.estado.replaceAll("_", " "))}
                                    </td>

                                    <td>
                                        ${escaparTexto(proyecto.horas_registradas)}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                `;
const avancesProyecto = avances.filter(function(avance) {
    return Number(avance.id_asignacion) === Number(proyecto.id_asignacion);
});

tarjeta.innerHTML += `<h3>Seguimiento de avances</h3>`;

if (avancesProyecto.length === 0) {
    tarjeta.innerHTML += `
        <p>Todavía no hay avances registrados.</p>
    `;
} else {
    avancesProyecto.forEach(function(avance) {
        tarjeta.innerHTML += `
            <div class="border rounded p-3 mb-3">
                <h4>${escaparTexto(avance.titulo)}</h4>

                <p>${escaparTexto(avance.descripcion)}</p>

                <p><strong>Horas:</strong>
                    ${escaparTexto(avance.horas)}
                </p>

                <p><strong>Fecha:</strong>
                    ${escaparTexto(avance.fecha_registro)}
                </p>

                <p><strong>Archivo adjunto:</strong>
                    ${escaparTexto(avance.nombre_archivo || "Sin archivo")}
                </p>
            </div>
        `;
    });
}

                contenedor.appendChild(tarjeta);
            });

        } catch (error) {
            contenedor.textContent = "Error al cargar los proyectos asignados.";
            console.error(error);
        }
    }

    cargarProyectosAsignados();
</script>

</body>
</html>
