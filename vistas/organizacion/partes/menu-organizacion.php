<?php
if (!isset($organizacion) || !function_exists("orgTextoCabecera")) {
    http_response_code(404);
    exit;
}

$paginaOrganizacion = basename($_SERVER["SCRIPT_NAME"]);
if ($paginaOrganizacion === "organizacion-revision.php") {
    $paginaOrganizacion = "organizacion-postulaciones.php";
}

$menuOrganizacion = [
    "organizacion-panel.php" => "Resumen",
    "organizacion-publicar.php" => "Publicar proyecto",
    "organizacion-proyectos.php" => "Mis proyectos",
    "organizacion-postulaciones.php" => "Postulaciones",
    "organizacion-seguimiento.php" => "Seguimiento",
    "organizacion-entregas.php" => "Entregas finales",
    "organizacion-perfil.php" => "Mi organización"
];
?>
<header class="encabezado">
    <div class="container barra">
        <a class="marca" href="../../index.html">Conecta <strong>TCU</strong></a>
        <p class="org-rol">ESPACIO DE ORGANIZACIÓN</p>
        <div class="org-cuenta">
            <a class="org-avatar" id="org-avatar-cuenta" href="organizacion-perfil.php"
               aria-label="Ver perfil de <?= orgTextoCabecera($organizacion["nombre"]) ?>">
                <?= orgTextoCabecera(orgInicialesCabecera($organizacion["nombre"])) ?>
            </a>
            <div>
                <a id="org-nombre-cuenta" href="organizacion-perfil.php">
                    <?= orgTextoCabecera($organizacion["nombre"]) ?>
                </a>
                <span>Organización</span>
            </div>
        </div>
    </div>
</header>
<nav class="org-navegacion" aria-label="Opciones de la organización">
    <div class="container org-enlaces">
        <?php foreach ($menuOrganizacion as $archivo => $etiqueta): ?>
            <a href="<?= orgTextoCabecera($archivo) ?>"
               <?= $paginaOrganizacion === $archivo ? 'class="org-activo" aria-current="page"' : '' ?>>
                <?= orgTextoCabecera($etiqueta) ?>
            </a>
        <?php endforeach; ?>
        <form action="../../controladores/CerrarSesionControlador.php" method="post">
            <input type="hidden" name="csrf_token"
                   value="<?= orgTextoCabecera($_SESSION["csrf_token"]) ?>">
            <button class="btn btn-primary" type="submit">Cerrar sesión</button>
        </form>
    </div>
</nav>
