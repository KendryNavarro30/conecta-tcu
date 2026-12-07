const ORG_CONTROLADOR = "../../controladores/OrganizacionControlador.php";

// Evita aceptar campos que solamente tengan espacios.
function orgEstaVacio(texto) {
    texto = String(texto ?? "");
    let cantidad = 0;
    for (let i = 0; i < texto.length; i++) {
        if (texto.charAt(i) != " " && texto.charAt(i) != "\n" && texto.charAt(i) != "\t" && texto.charAt(i) != "\r") {
            cantidad++;
        }
    }
    return cantidad == 0;
}

// Validación sencilla del formato: no comprueba que el correo exista.
function orgCorreoValido(correo) {
    correo = String(correo ?? "");
    let arrobas = 0;
    let posicionArroba = -1;
    let posicionPunto = -1;
    let espacios = 0;
    for (let i = 0; i < correo.length; i++) {
        if (correo.charAt(i) == "@") {
            arrobas++;
            posicionArroba = i;
        }
        if (correo.charAt(i) == ".") {
            posicionPunto = i;
        }
        if (correo.charAt(i) == " " || correo.charAt(i) == "\t" || correo.charAt(i) == "\n" || correo.charAt(i) == "\r") {
            espacios++;
        }
    }
    return arrobas == 1 && posicionArroba > 0 && posicionPunto > posicionArroba + 1 && posicionPunto < correo.length - 1 && espacios == 0;
}

// Recorre los caracteres y comprueba que todos sean dígitos.
function orgSoloDigitos(texto) {
    texto = String(texto ?? "");
    if (orgEstaVacio(texto)) {
        return false;
    }
    for (let i = 0; i < texto.length; i++) {
        if (texto.charAt(i) < "0" || texto.charAt(i) > "9") {
            return false;
        }
    }
    return true;
}

// Los textos escritos por el usuario deben mostrarse como texto,
// aunque contengan símbolos de HTML. Se usa el mismo for de clase.
function orgTextoSeguro(texto) {
    texto = String(texto ?? "");
    let resultado = "";
    for (let i = 0; i < texto.length; i++) {
        if (texto.charAt(i) == "&") {
            resultado += "&amp;";
        } else if (texto.charAt(i) == "<") {
            resultado += "&lt;";
        } else if (texto.charAt(i) == ">") {
            resultado += "&gt;";
        } else if (texto.charAt(i) == '"') {
            resultado += "&quot;";
        } else if (texto.charAt(i) == "'") {
            resultado += "&#39;";
        } else {
            resultado += texto.charAt(i);
        }
    }
    return resultado;
}

function orgValidarDatosProyecto(datos, mensaje) {
    const campos = ["nombre", "area", "modalidad", "ubicacion", "cupos",
        "descripcion", "actividades", "requisitos"];

    for (const campo of campos) {
        if (orgEstaVacio(datos.get(campo) ?? "")) {
            mensaje.textContent = "Completá todos los campos del proyecto.";
            return false;
        }
    }

    const cupos = datos.get("cupos") ?? "";
    if (!orgSoloDigitos(cupos) || cupos < 1 || cupos > 10) {
        mensaje.textContent = "Ingresá una cantidad entera entre 1 y 10 cupos.";
        return false;
    }
    return true;
}

// 2. GESTIÓN DEL PERFIL

function orgMostrarPerfil(organizacion) {

    const campos = {
        nombre: organizacion.nombre,
        tipo: organizacion.tipo,
        encargado: organizacion.persona_encargada,
        correo: organizacion.correo_contacto,
        telefono: organizacion.telefono,
        direccion: organizacion.ubicacion,
        descripcion: organizacion.descripcion
    };

    for (const campo in campos) {

        const valor = campos[campo] ?? "";

        document.getElementById("org-perfil-" + campo).value = valor;

        document.getElementById("org-vista-" + campo).textContent = valor;
    }

    document.getElementById("org-nombre-cuenta").textContent =
        organizacion.nombre;

    const iniciales = organizacion.nombre
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map(palabra => palabra.charAt(0))
        .join("")
        .toUpperCase();

    document.getElementById("org-avatar-cuenta").textContent =
        iniciales;
}

async function orgCargarPerfil() {

    const mensaje = document.getElementById("org-mensaje-perfil");
    const boton = document.getElementById("org-boton-perfil");

    boton.disabled = true;

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "GET"
            }
        );

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.success) {

            mensaje.textContent = datos.mensaje
                || "No se pudo consultar el perfil.";

            return false;
        }

        orgMostrarPerfil(datos.organizacion);

        boton.disabled = false;

        return true;

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "Ocurrió un error al cargar el perfil.";

        return false;
    }
}

async function orgGuardarPerfil(evento) {

    evento.preventDefault();

    const formulario = document.getElementById("org-form-perfil");
    const mensaje = document.getElementById("org-mensaje-perfil");
    const boton = document.getElementById("org-boton-perfil");

    if (boton.disabled) {
        return;
    }

    const datos = new FormData(formulario);

    const campos = [
        "nombre",
        "tipo",
        "encargado",
        "correo",
        "telefono",
        "direccion",
        "descripcion"
    ];

    mensaje.textContent = "";

    // Validar campos vacíos
    for (const campo of campos) {

        if (orgEstaVacio(datos.get(campo) ?? "")) {

            mensaje.textContent =
                "Completá todos los campos del perfil.";

            return;
        }
    }

    // Validar correo
    if (!orgCorreoValido(datos.get("correo"))) {

        mensaje.textContent =
            "Revisá el formato del correo electrónico.";

        return;
    }

    // Validar teléfono
    const telefono = datos.get("telefono");

    if (telefono.length !== 8 || !orgSoloDigitos(telefono)) {

        mensaje.textContent =
            "Ingresá un teléfono de 8 dígitos.";

        return;
    }

    boton.disabled = true;
    boton.textContent = "Guardando...";

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje
                || "No se pudo actualizar el perfil.";

            return;
        }

        const perfilCargado = await orgCargarPerfil();

        if (perfilCargado) {

            mensaje.textContent = resultado.mensaje;

        } else {

            mensaje.textContent =
                "Perfil guardado, pero no se pudo actualizar la vista. Recargá la página.";
        }

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo comunicar con el servidor.";

    } finally {

        boton.disabled = false;
        boton.textContent = "Guardar cambios";
    }
}

// 3. GESTIÓN DE PROYECTOS

async function orgPublicarProyecto(evento) {

    evento.preventDefault();

    const formulario = document.getElementById("org-form-publicar");
    const mensaje = document.getElementById("org-mensaje-publicar");
    const boton = document.getElementById("org-boton-publicar");
    const resultadoPublicacion = document.getElementById("org-resultado-publicacion");

    if (boton.disabled) {
        return;
    }

    const datos = new FormData(formulario);

    mensaje.textContent = "";
    resultadoPublicacion.innerHTML = "";

    if (!orgValidarDatosProyecto(datos, mensaje)) {
        return;
    }

    boton.disabled = true;
    boton.textContent = "Publicando...";

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje
                || "No se pudo publicar el proyecto.";

            return;
        }

        mensaje.textContent = resultado.mensaje;

        resultadoPublicacion.innerHTML = `
            <div class="org-mini-publicacion">

                <p class="etiqueta">PROYECTO PUBLICADO</p>

                <h3>${orgTextoSeguro(datos.get("nombre"))}</h3>

                <p><strong>Área:</strong>
                    ${orgTextoSeguro(datos.get("area"))}
                </p>

                <p><strong>Modalidad:</strong>
                    ${orgTextoSeguro(datos.get("modalidad"))}
                </p>

                <p><strong>Ubicación:</strong>
                    ${orgTextoSeguro(datos.get("ubicacion"))}
                </p>

                <p><strong>Cupos:</strong>
                    ${orgTextoSeguro(datos.get("cupos"))}
                </p>

                <p><strong>Necesidad:</strong>
                    ${orgTextoSeguro(datos.get("descripcion"))}
                </p>

                <p><strong>Actividades:</strong>
                    ${orgTextoSeguro(datos.get("actividades"))}
                </p>

                <p><strong>Requisitos:</strong>
                    ${orgTextoSeguro(datos.get("requisitos"))}
                </p>

            </div>
        `;

        formulario.reset();

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo confirmar la publicación. Verificá si el proyecto se guardó antes de volver a intentarlo.";

    } finally {

        boton.disabled = false;
        boton.textContent = "Publicar proyecto";
    }
}

function orgMostrarProyectos(proyectos) {

    const contenedor = document.getElementById("org-lista-proyectos");

    contenedor.innerHTML = "";

    if (proyectos.length === 0) {

        contenedor.innerHTML = "<p>Todavía no tenés proyectos publicados.</p>";

        return;
    }

    const tarjetas = proyectos.map(function(proyecto) {

        const seguro = valor => orgTextoSeguro(String(valor ?? ""));

        const id = Number(proyecto.id_proyecto);

        const cuposTotales = Number(proyecto.cupos);

        const cuposOcupados = Number(proyecto.cupos_ocupados);

        const cuposDisponibles = Math.max(0, cuposTotales - cuposOcupados);

        const publicado = proyecto.estado === "PUBLICADO";

        return `

            <article class="org-proyecto" id="proyecto-${id}">

                <div class="org-proyecto-superior">

                    <p class="org-codigo">PROYECTO ${id}</p>

                    <span class="org-estado">
                        ${seguro(proyecto.estado)}
                    </span>

                </div>

                <h2>${seguro(proyecto.titulo)}</h2>

                <p class="org-descripcion">
                    ${seguro(proyecto.descripcion_necesidad)}
                </p>

                <div class="org-datos-proyecto">

                    <span>${seguro(proyecto.area)}</span>

                    <span>${seguro(proyecto.modalidad)}</span>

                    <span>${seguro(proyecto.ubicacion)}</span>

                </div>

                <div class="row">

                    <div class="col-sm-7">

                        <h3>Actividades propuestas</h3>

                        <p>${seguro(proyecto.actividades_propuestas)}</p>

                    </div>

                    <div class="col-sm-5">

                        <h3>Requisitos</h3>

                        <p>${seguro(proyecto.requisitos)}</p>

                    </div>

                </div>

                <div class="org-datos-proyecto">

                    <span>Cupos totales: ${cuposTotales}</span>

                    <span>Ocupados: ${cuposOcupados}</span>

                    <span>Disponibles: ${cuposDisponibles}</span>

                    <span>Postulaciones: ${seguro(proyecto.total_postulaciones)}</span>

                </div>

                <div class="org-proyecto-pie">

                    <div class="org-acciones">

                        ${publicado ? `

                            <button class="btn btn-primary"
                                    type="button"
                                    onclick="orgAbrirEdicion(${id})">
                                Editar proyecto
                            </button>

                            <button class="btn btn-outline-danger"
                                    type="button"
                                    onclick="orgCerrarProyecto(${id}, this)">
                                Cerrar proyecto
                            </button>

                        ` : ""}

                        <a class="btn btn-light"
   href="organizacion-postulaciones.php?id_proyecto=${id}">
    Consultar postulaciones
</a>

                    </div>

                </div>

            </article>
        `;
    });

    contenedor.innerHTML = tarjetas.join("");
}

async function orgCargarProyectos() {

    const contenedor = document.getElementById("org-lista-proyectos");

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR + "?accion=listar_proyectos"
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            contenedor.textContent =
                resultado.mensaje || "No se pudieron consultar los proyectos.";

            return false;
        }

        orgMostrarProyectos(resultado.proyectos);

        return true;

    } catch (error) {

        console.error(error);

        contenedor.textContent =
            "No se pudo comunicar con el servidor.";

        return false;
    }
}

async function orgAbrirEdicion(idProyecto) {

    const formulario = document.getElementById("org-form-editar");

    const seccion = document.getElementById("org-seccion-editar");

    const mensaje = document.getElementById("org-mensaje-proyectos");

    const boton = document.getElementById("org-boton-editar");

    if (boton.disabled) {

        return;
    }

    mensaje.textContent = "";

    seccion.hidden = true;

    boton.disabled = true;

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR + "?accion=obtener_proyecto&id_proyecto="
            + encodeURIComponent(idProyecto)
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje ||
                "No se pudo consultar el proyecto.";

            return;
        }

        const proyecto = resultado.proyecto;

        if (proyecto.estado !== "PUBLICADO") {

            mensaje.textContent = "Este proyecto no se puede editar.";

            return;
        }

        const campos = {

            id_proyecto: proyecto.id_proyecto,

            nombre: proyecto.titulo,

            area: proyecto.area,

            modalidad: proyecto.modalidad,

            ubicacion: proyecto.ubicacion,

            cupos: proyecto.cupos,

            descripcion: proyecto.descripcion_necesidad,

            actividades: proyecto.actividades_propuestas,

            requisitos: proyecto.requisitos
        };

        for (const campo in campos) {

            formulario.elements[campo].value = campos[campo] ?? "";
        }

        document.getElementById("org-mensaje-editar").textContent = "";

        seccion.hidden = false;

        seccion.scrollIntoView({
            behavior: "smooth"
        });

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo comunicar con el servidor.";

    } finally {

        boton.disabled = false;
    }
}

async function orgGuardarProyecto(evento) {

    evento.preventDefault();

    const formulario = document.getElementById("org-form-editar");

    const mensaje = document.getElementById("org-mensaje-editar");

    const mensajeGeneral = document.getElementById("org-mensaje-proyectos");

    const boton = document.getElementById("org-boton-editar");

    if (boton.disabled) {

        return;
    }

    const datos = new FormData(formulario);

    mensaje.textContent = "";

    if (!orgValidarDatosProyecto(datos, mensaje)) {
        return;
    }

    boton.disabled = true;

    boton.textContent = "Guardando...";

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje ||
                "No se pudo actualizar el proyecto.";

            return;
        }

        orgCancelarEdicion();

        const actualizado = await orgCargarProyectos();

        mensajeGeneral.textContent = actualizado
            ? resultado.mensaje
            : "Proyecto guardado, pero no se pudo actualizar el listado.";

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo confirmar la actualización del proyecto.";

    } finally {

        boton.disabled = false;

        boton.textContent = "Guardar cambios";
    }
}

function orgCancelarEdicion() {

    const formulario = document.getElementById("org-form-editar");

    const seccion = document.getElementById("org-seccion-editar");

    formulario.reset();

    formulario.elements["id_proyecto"].value = "";

    document.getElementById("org-mensaje-editar").textContent = "";

    seccion.hidden = true;
}

async function orgCerrarProyecto(idProyecto, boton) {

    const mensaje = document.getElementById("org-mensaje-proyectos");

    const formulario = document.getElementById("org-form-editar");

    if (boton.disabled) {

        return;
    }

    const confirmado = confirm(
        "¿Estás seguro de que deseás cerrar este proyecto? " +
        "Dejará de recibir nuevas postulaciones."
    );

    if (!confirmado) {

        return;
    }

    const datos = new FormData();

    datos.append("accion", "cerrar_proyecto");

    datos.append("id_proyecto", idProyecto);

    datos.append(
        "csrf_token",
        formulario.elements["csrf_token"].value
    );

    boton.disabled = true;

    boton.textContent = "Cerrando...";

    mensaje.textContent = "";

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje ||
                "No se pudo cerrar el proyecto.";

            return;
        }

        if (
            Number(formulario.elements["id_proyecto"].value)
            === idProyecto
        ) {

            orgCancelarEdicion();
        }

        const actualizado = await orgCargarProyectos();

        mensaje.textContent = actualizado
            ? resultado.mensaje
            : "Proyecto cerrado, pero no se pudo actualizar el listado.";

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo confirmar el cierre del proyecto.";

    } finally {

        boton.disabled = false;

        boton.textContent = "Cerrar proyecto";
    }
}

// 4. GESTIÓN DE POSTULACIONES

function orgEstadoPostulacion(estado) {

    const estados = {

        PENDIENTE: "Pendiente de revisión",
        ACEPTADA: "Aceptada",
        RECHAZADA: "Rechazada",
        RETIRADA: "Retirada"
    };

    return estados[estado] ?? "Estado desconocido";
}

function orgClaseEstadoPostulacion(estado) {

    const clases = {

        PENDIENTE: "org-estado",
        ACEPTADA: "org-estado org-estado-aprobado",
        RECHAZADA: "org-estado org-estado-cerrado",
        RETIRADA: "org-estado org-estado-cerrado"
    };

    return clases[estado] ?? "org-estado";
}

async function orgCargarFiltroProyectos() {

    const filtro = document.getElementById("org-filtro-proyecto");

    const mensaje = document.getElementById("org-mensaje-postulaciones");

    filtro.disabled = true;

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR + "?accion=listar_proyectos"
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje
                || "No se pudieron cargar los proyectos.";

            return false;
        }

        filtro.innerHTML =
            '<option value="0">Todos los proyectos</option>';

        for (const proyecto of resultado.proyectos) {

            const opcion = document.createElement("option");

            opcion.value = proyecto.id_proyecto;

            opcion.textContent = proyecto.titulo;

            filtro.appendChild(opcion);
        }

        // Obtener el proyecto seleccionado desde la URL
        const parametros = new URLSearchParams(
            window.location.search
        );

        const idProyecto = parametros.get("id_proyecto");

        if (idProyecto !== null) {

            const existe = Array.from(filtro.options).some(
                opcion => opcion.value === idProyecto
            );

            if (existe) {

                filtro.value = idProyecto;
            }
        }

        filtro.disabled = false;

        return true;

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudieron cargar los proyectos.";

        return false;
    }
}

function orgMostrarPostulaciones(postulaciones) {

    const contenedor = document.getElementById(
        "org-lista-postulaciones"
    );

    const cantidad = document.getElementById(
        "org-cantidad-postulaciones"
    );

    contenedor.innerHTML = "";

    cantidad.textContent = postulaciones.length === 1
        ? "1 postulación encontrada."
        : postulaciones.length + " postulaciones encontradas.";

    if (postulaciones.length === 0) {

        contenedor.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="org-vacio">
                        No se encontraron postulaciones.
                    </div>
                </td>
            </tr>
        `;

        return;
    }

    const filas = postulaciones.map(function(postulacion) {

        const id = Number(postulacion.id_postulacion);

        const nombre = orgTextoSeguro(
            postulacion.nombre + " " + postulacion.apellidos
        );

        const carrera = orgTextoSeguro(postulacion.carrera);

        const proyecto = orgTextoSeguro(postulacion.proyecto);

        const estado = orgEstadoPostulacion(postulacion.estado);

        const clase = orgClaseEstadoPostulacion(postulacion.estado);

        return `
            <tr>

                <th scope="row">

                    <strong>${nombre}</strong>

                    <span class="org-secundario">
                        ${carrera}
                    </span>

                </th>

                <td>${proyecto}</td>

                <td>

                    <span class="${clase}">
                        ${estado}
                    </span>

                </td>

                <td>

                    <a class="org-enlace-tabla"
                       href="organizacion-revision.php?id_postulacion=${id}">

                        ${postulacion.estado === "PENDIENTE"
                            ? "Revisar postulación"
                            : "Ver detalle"} →

                    </a>

                </td>

            </tr>
        `;
    });

    contenedor.innerHTML = filas.join("");
}

async function orgCargarPostulaciones() {

    const filtro = document.getElementById("org-filtro-proyecto");

    const mensaje = document.getElementById("org-mensaje-postulaciones");

    const contenedor = document.getElementById("org-lista-postulaciones");

    const cantidad = document.getElementById("org-cantidad-postulaciones");

    filtro.disabled = true;

    mensaje.textContent = "";

    cantidad.textContent = "Cargando postulaciones...";

    contenedor.innerHTML = `
        <tr>
            <td colspan="4">
                Cargando postulaciones...
            </td>
        </tr>
    `;

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR
            + "?accion=listar_postulaciones&id_proyecto="
            + encodeURIComponent(filtro.value)
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje
                || "No se pudieron consultar las postulaciones.";

            contenedor.innerHTML = "";

            cantidad.textContent = "Consulta no disponible.";

            return false;
        }

        orgMostrarPostulaciones(resultado.postulaciones);

        return true;

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo comunicar con el servidor.";

        contenedor.innerHTML = "";

        cantidad.textContent = "Consulta no disponible.";

        return false;

    } finally {

        filtro.disabled = false;
    }
}

function orgMostrarPostulacion(postulacion) {

    const nombreCompleto =
        postulacion.nombre + " " + postulacion.apellidos;

    const iniciales = nombreCompleto
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map(palabra => palabra.charAt(0))
        .join("")
        .toUpperCase();

    const campos = {

        "org-postulante-iniciales": iniciales,

        "org-postulante-nombre": nombreCompleto,

        "org-postulante-formacion":
            postulacion.carrera + " · " + postulacion.universidad,

        "org-postulante-proyecto": postulacion.proyecto,

        "org-postulante-motivacion": postulacion.motivacion,

        "org-postulante-habilidades": postulacion.habilidades,

        "org-postulante-correo": postulacion.correo,

        "org-postulante-telefono": postulacion.telefono,

        "org-postulante-disponibilidad": postulacion.disponibilidad,

        "org-postulante-fecha": postulacion.fecha_postulacion,

        "org-cupos-totales": postulacion.cupos,

        "org-cupos-ocupados": postulacion.cupos_ocupados,

        "org-cupos-disponibles": postulacion.cupos_disponibles
    };

    for (const campo in campos) {

        document.getElementById(campo).textContent =
            campos[campo] ?? "No registrado";
    }

    const estado = document.getElementById("org-postulante-estado");

    estado.textContent = orgEstadoPostulacion(postulacion.estado);

    estado.className = orgClaseEstadoPostulacion(postulacion.estado);

    const formulario = document.getElementById("org-form-decision");

    const decisionRegistrada = document.getElementById(
        "org-decision-registrada"
    );

    const boton = document.getElementById("org-boton-decision");

    const selector = document.getElementById("org-decision-estado");

    const pendiente = postulacion.estado === "PENDIENTE";

    const finalizado = postulacion.estado_proyecto === "FINALIZADO";

    const puedeDecidir = pendiente && !finalizado;

    formulario.reset();

    document.getElementById("org-id-postulacion").value =
        postulacion.id_postulacion;

    formulario.hidden = !puedeDecidir;

    decisionRegistrada.hidden = pendiente;

    boton.disabled = !puedeDecidir;

    // Impedir seleccionar aceptación cuando no hay cupos
    selector.querySelector('option[value="ACEPTADA"]').disabled =
        Number(postulacion.cupos_disponibles) <= 0;

    document.getElementById("org-fecha-decision").textContent =
        postulacion.fecha_decision || "No registrada";

    document.getElementById("org-observacion-registrada").textContent =
        postulacion.observacion_org || "Sin observaciones.";

    const mensaje = document.getElementById("org-mensaje-decision");

    mensaje.textContent = "";

    if (pendiente && finalizado) {

        mensaje.textContent =
            "El proyecto está finalizado y no permite nuevas decisiones.";

    } else if (
        puedeDecidir
        && Number(postulacion.cupos_disponibles) <= 0
    ) {

        mensaje.textContent =
            "El proyecto no tiene cupos disponibles. Solo podés rechazar la postulación.";
    }

    document.getElementById("org-detalle-postulacion").hidden = false;
}

async function orgCargarPostulacion() {

    const mensaje = document.getElementById("org-mensaje-revision");

    const detalle = document.getElementById("org-detalle-postulacion");

    const boton = document.getElementById("org-boton-decision");

    const parametros = new URLSearchParams(
        window.location.search
    );

    const idPostulacion = parametros.get("id_postulacion");

    boton.disabled = true;

    detalle.hidden = true;

    mensaje.textContent = "Cargando información de la postulación...";

    if (
        !orgSoloDigitos(idPostulacion)
        || Number(idPostulacion) < 1
    ) {

        mensaje.textContent =
            "No se seleccionó una postulación válida.";

        return false;
    }

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR
            + "?accion=obtener_postulacion&id_postulacion="
            + encodeURIComponent(idPostulacion)
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            mensaje.textContent = resultado.mensaje
                || "No se pudo consultar la postulación.";

            return false;
        }

        orgMostrarPostulacion(resultado.postulacion);

        mensaje.textContent = "";

        return true;

    } catch (error) {

        console.error(error);

        mensaje.textContent =
            "No se pudo comunicar con el servidor.";

        return false;
    }
}

async function orgRegistrarDecision(evento) {

    evento.preventDefault();

    const formulario = document.getElementById("org-form-decision");

    const mensaje = document.getElementById("org-mensaje-decision");

    const mensajeGeneral = document.getElementById("org-mensaje-revision");

    const boton = document.getElementById("org-boton-decision");

    if (boton.disabled) {

        return;
    }

    const datos = new FormData(formulario);

    const estado = datos.get("estado");

    const observacion = String(
        datos.get("observacion") ?? ""
    ).trim();

    mensaje.textContent = "";

    if (!["ACEPTADA", "RECHAZADA"].includes(estado)) {

        mensaje.textContent =
            "Seleccioná una decisión válida.";

        return;
    }

    if (observacion.length > 500) {

        mensaje.textContent =
            "La observación no puede superar los 500 caracteres.";

        return;
    }

    if (
        estado === "ACEPTADA"
        && Number(
            document.getElementById("org-cupos-disponibles").textContent
        ) <= 0
    ) {

        mensaje.textContent =
            "El proyecto no tiene cupos disponibles.";

        return;
    }

    const confirmado = confirm(
        estado === "ACEPTADA"
            ? "¿Deseás aceptar esta postulación? La decisión no se podrá modificar."
            : "¿Deseás rechazar esta postulación? La decisión no se podrá modificar."
    );

    if (!confirmado) {

        return;
    }

    datos.set("observacion", observacion);

    boton.disabled = true;

    boton.textContent = "Registrando...";

    let permitirReintento = false;

    try {

        const respuesta = await fetch(
            ORG_CONTROLADOR,
            {
                method: "POST",
                body: datos
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {

            if (respuesta.status === 409) {

                await orgCargarPostulacion();

                mensajeGeneral.textContent = resultado.mensaje
                    || "La postulación cambió de estado o capacidad.";

            } else {

                mensaje.textContent = resultado.mensaje
                    || "No se pudo registrar la decisión.";

                permitirReintento = respuesta.status === 400;
            }

            return;
        }

        const actualizado = await orgCargarPostulacion();

        mensajeGeneral.textContent = actualizado
            ? resultado.mensaje
            : "Decisión registrada, pero no se pudo actualizar la vista. Recargá la página.";

    } catch (error) {

        console.error(error);

        mensajeGeneral.textContent =
            "No se pudo confirmar la decisión. Recargá la página para verificar el estado.";

    } finally {

        boton.textContent = "Registrar decisión";

        if (permitirReintento && !formulario.hidden) {

            boton.disabled = false;
        }
    }
}

// 5. INICIALIZACIÓN Y EVENTOS

if (document.getElementById("org-form-publicar") != null) {

    document.getElementById("org-form-publicar")
        .addEventListener("submit", orgPublicarProyecto);
}

// Inicializar la vista de postulaciones
if (document.getElementById("org-lista-postulaciones") != null) {

    document.getElementById("org-filtro-proyecto")
        .addEventListener("change", orgCargarPostulaciones);

    orgCargarFiltroProyectos().then(function(cargado) {

        if (cargado) {

            orgCargarPostulaciones();

        } else {

            document.getElementById("org-lista-postulaciones")
                .innerHTML = "";

            document.getElementById("org-cantidad-postulaciones")
                .textContent = "No se pudieron cargar las postulaciones.";
        }
    });
}

// Inicializar la vista de revisión
if (document.getElementById("org-form-decision") != null) {

    document.getElementById("org-form-decision")
        .addEventListener("submit", orgRegistrarDecision);

    orgCargarPostulacion();
}

if (document.getElementById("org-form-perfil") != null) {

    document.getElementById("org-form-perfil")
        .addEventListener("submit", orgGuardarPerfil);

    orgCargarPerfil();
}

if (document.getElementById("org-lista-proyectos") != null) {
    document.getElementById("org-form-editar")
        .addEventListener("submit", orgGuardarProyecto);

    document.getElementById("org-cancelar-edicion")
        .addEventListener("click", function() {
            if (!document.getElementById("org-boton-editar").disabled) {
                orgCancelarEdicion();
            }
        });

    orgCargarProyectos();
}
