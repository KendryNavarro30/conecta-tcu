# Conecta TCU

Proyecto del grupo 4 para el curso SC-502 Ambiente Web Cliente Servidor.

La aplicación conecta estudiantes, organizaciones y universidades para gestionar proyectos de TCU.

## Funcionalidades implementadas

- Base de datos con 13 tablas relacionadas y conexión PHP-MySQL.
- Registro de estudiantes e inicio de sesión con usuario o correo y contraseña.
- Acceso separado para estudiante, organización y universidad, con cierre de sesión.
- Actualización del perfil de cada participante.
- Publicación, edición y cierre de publicaciones de proyectos por la organización.
- Búsqueda de proyectos y filtros por área y modalidad para estudiantes.
- Envío de postulaciones, aceptación o rechazo por la organización y control de cupos.
- Solicitudes de aprobación universitaria con actividades, horas y documentos adjuntos.
- Revisión universitaria de las solicitudes y creación de la asignación al aprobar.
- Registro de avances, horas y evidencias; consulta del historial y del progreso.
- Descarga de documentos autorizada según el participante y el proyecto.
- Envío de la entrega final cuando se completan las horas aprobadas.
- Revisión de la entrega final por organización y universidad.
- Cierre de la asignación y registro de la fecha final cuando ambas partes aprueban,
  sin depender del orden de aprobación.
- Panel de organización con nombre, contadores y postulaciones reales.

Las cuentas de organizaciones y universidades se asignan previamente.
El formulario público de registro corresponde al perfil de estudiante.

## Instalación local

1. Colocar el proyecto en `C:\xampp\htdocs\conecta-tcu`.
2. Iniciar Apache y MySQL en XAMPP.
   PHP debe tener disponibles `mysqli`, `mbstring`, `fileinfo` y `mysqlnd`.
3. Abrir phpMyAdmin.
4. En una instalación nueva, ejecutar una vez estos scripts, en orden:
   - `base_datos/01_estructura.sql`
   - `base_datos/02_datos_iniciales.sql`
   - `base_datos/03_cuentas_prueba.sql`
5. Revisar los datos de conexión en `config/conexion.php`.
6. Abrir [Conecta TCU](http://localhost/conecta-tcu/).

La configuración local utiliza el servidor `127.0.0.1`, puerto `3306`, usuario `root`, contraseña vacía y base de datos `conecta_tcu`.

## Cuentas de prueba

| Perfil | Usuario |
|---|---|
| Estudiante | estudiante.demo |
| Organización | organizacion.demo |
| Universidad | universidad.demo |

La contraseña de las tres cuentas es `Conecta2026!`.

También se puede ingresar con el correo registrado de cada cuenta.

Los scripts iniciales crean los roles, las cuentas y sus perfiles de ejemplo.
Los proyectos, postulaciones, solicitudes, avances y entregas se registran desde
la aplicación. En una instalación nueva, los contadores pueden iniciar en cero.

## Prueba del recorrido principal

1. Como organización, publicar un proyecto y comprobar que aparezca en Mis proyectos
   y en el contador del panel.
2. Como estudiante, buscar el proyecto y enviar una postulación.
3. Como organización, revisar y aceptar la postulación.
4. Como estudiante, enviar la solicitud de aprobación con actividades, horas y un documento.
5. Como universidad, descargar el documento y aprobar la solicitud.
6. Como estudiante, registrar avances con horas y archivos de evidencia.
7. Como organización, consultar Seguimiento y descargar las evidencias.
8. Como estudiante, completar las horas aprobadas y enviar la entrega final.
9. Como universidad, revisar y aprobar la entrega final.
10. Como organización, entrar en Entregas finales y registrar la aprobación.
11. Comprobar que ambas revisiones indiquen APROBADO y que la asignación aparezca
    FINALIZADO en Seguimiento.

Para una prueba corta puede utilizarse una solicitud de 4 horas y completar ese
total con avances. Este valor es para probar el sistema; las horas del proyecto
se definen en la solicitud que aprueba la universidad.

## Documentos y horas

- Formatos admitidos: PDF, PNG, JPG, JPEG, DOCX y ZIP, hasta 2 MB por archivo.
- Una solicitud universitaria debe conservar entre uno y tres documentos.
- Cada avance requiere una evidencia y permite hasta 24 horas, con dos decimales.
- Los avances de una misma asignación y fecha no pueden sumar más de 24 horas.
- Las horas acumuladas de una asignación no pueden superar su total aprobado.
- Para enviar la entrega final deben haberse completado las horas aprobadas.
- Una entrega rechazada puede corregirse y volver a enviarse para revisión de ambas partes.

## Organización MVC

- `modelos`: consultas a la base de datos.
- `vistas`: pantallas organizadas por perfil.
- `vistas/organizacion/partes`: datos, cabecera y menú comunes del perfil de organización.
- `controladores`: acciones y validaciones.
- `config`: conexión y manejo de sesiones.
- `base_datos`: scripts SQL.
- `almacenamiento/documentos`: archivos adjuntos del sistema.
- `css` y `js`: estilos y comportamiento de las pantallas.

## Integración de los perfiles

Las vistas privadas y los controladores propios de cada perfil deben cargar `config/sesion.php` y comprobar el acceso con `exigirPerfil()`.

Los perfiles utilizados son `ESTUDIANTE`, `ORGANIZACION` y `UNIVERSIDAD`.

Los datos del usuario autenticado están en `$_SESSION["usuario"]`:
`id_usuario`, `id_rol`, `nombre_usuario`, `correo` y `rol`.

Cada módulo debe consultar y modificar únicamente los registros que correspondan al usuario autenticado.
