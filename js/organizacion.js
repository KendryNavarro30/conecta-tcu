
// Evita aceptar campos que solamente tengan espacios.
function orgEstaVacio(texto) {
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

    const campos = [
        "nombre",
        "area",
        "modalidad",
        "ubicacion",
        "cupos",
        "descripcion",
        "actividades",
        "requisitos"
    ];

    mensaje.textContent = "";
    resultadoPublicacion.innerHTML = "";

    // Validar campos obligatorios
    for (const campo of campos) {

        if (orgEstaVacio(datos.get(campo) ?? "")) {

            mensaje.textContent =
                "Completá todos los campos del proyecto.";

            return;
        }
    }

    // Validar cantidad de cupos
    const cupos = datos.get("cupos");

    if (!orgSoloDigitos(cupos) || cupos < 1 || cupos > 10) {

        mensaje.textContent =
            "Ingresá una cantidad entera entre 1 y 10 cupos.";

        return;
    }

    boton.disabled = true;
    boton.textContent = "Publicando...";

    try {

        const respuesta = await fetch(
            "../../controladores/OrganizacionControlador.php",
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

// Todos los datos que se usan en esta tabla son ejemplos fijos.
function orgFilaPostulacion(nombre, carrera, proyecto, codigo) {
    return '<tr><th scope="row"><strong>' + nombre + '</strong><span class="org-secundario">' + carrera + '</span></th><td>' + proyecto + '</td><td><span class="org-estado">Pendiente</span></td><td><a class="org-enlace-tabla" href="organizacion-revision.php#postulante-' + codigo + '">Revisar postulación →</a></td></tr>';
}

function orgFiltrarPostulaciones() {
    let filtro = document.getElementById("org-filtro-proyecto").value;
    let filas = "";
    let cantidad = 0;
    if (filtro == "todos" || filtro == "inventario") {
        filas += orgFilaPostulacion("Lucía Mora", "Ingeniería en Sistemas", "Sistema de inventario solidario", "lucia");
        filas += orgFilaPostulacion("Daniel Solís", "Ingeniería Informática", "Sistema de inventario solidario", "daniel");
        cantidad += 2;
    }
    if (filtro == "todos" || filtro == "web") {
        filas += orgFilaPostulacion("Andrea Rojas", "Ingeniería en Sistemas", "Sitio web para nuestra comunidad", "andrea");
        cantidad++;
    }
    if (cantidad == 0) {
        filas = '<tr><td colspan="4"><div class="org-vacio">Este proyecto todavía no tiene postulaciones.</div></td></tr>';
    }
    document.getElementById("org-lista-postulaciones").innerHTML = filas;
    if (cantidad == 1) {
        document.getElementById("org-cantidad-postulaciones").innerHTML = "1 postulación para revisar.";
    } else {
        document.getElementById("org-cantidad-postulaciones").innerHTML = cantidad + " postulaciones para revisar.";
    }
}

function orgRegistrarDecision(codigo) {
    let decision = document.getElementById("org-decision-" + codigo).value;
    if (decision == "seleccionar") {
        document.getElementById("org-estado-" + codigo).innerHTML = '<span class="org-estado-aprobado">Seleccionado · falta aprobación universitaria</span>';
        document.getElementById("org-mensaje-" + codigo).innerHTML = "Selección simulada registrada en esta pantalla. El estudiante debe solicitar la aprobación a su universidad; el proyecto aún no está asignado.";
    } else if (decision == "no-seleccionar") {
        document.getElementById("org-estado-" + codigo).innerHTML = '<span class="org-estado-cerrado">No seleccionado</span>';
        document.getElementById("org-mensaje-" + codigo).innerHTML = "Decisión simulada registrada en esta pantalla. No se ha enviado ninguna notificación.";
    } else if (decision == "pendiente") {
        document.getElementById("org-estado-" + codigo).innerHTML = "Pendiente de revisión";
        document.getElementById("org-mensaje-" + codigo).innerHTML = "La postulación se mantiene pendiente de revisión en esta pantalla.";
    } else {
        document.getElementById("org-mensaje-" + codigo).innerHTML = "Seleccioná una decisión antes de registrarla.";
    }
}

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
            "../../controladores/OrganizacionControlador.php",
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

        if (orgEstaVacio(datos.get(campo))) {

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
            "../../controladores/OrganizacionControlador.php",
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

if (document.getElementById("org-boton-publicar") != null) {
    document.getElementById("org-boton-publicar").addEventListener("click", function() {
        orgPublicarProyecto();
    });
}
if (document.getElementById("org-filtro-proyecto") != null) {
    document.getElementById("org-filtro-proyecto").addEventListener("change", function() {
        orgFiltrarPostulaciones();
    });
}
if (document.getElementById("org-guardar-lucia") != null) {
    document.getElementById("org-guardar-lucia").addEventListener("click", function() {
        orgRegistrarDecision("lucia");
    });
    document.getElementById("org-guardar-daniel").addEventListener("click", function() {
        orgRegistrarDecision("daniel");
    });
    document.getElementById("org-guardar-andrea").addEventListener("click", function() {
        orgRegistrarDecision("andrea");
    });
}
if (document.getElementById("org-form-perfil") != null) {

    document.getElementById("org-form-perfil")
        .addEventListener("submit", orgGuardarPerfil);

    orgCargarPerfil();
}
