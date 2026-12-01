# Conecta TCU

Proyecto del grupo 4 para el curso SC-502 Ambiente Web Cliente Servidor.

La aplicación conecta estudiantes, organizaciones y universidades para gestionar proyectos de TCU.

## Avance implementado

- Base de datos con 13 tablas y sus relaciones.
- Roles y cuentas de prueba.
- Conexión PHP–MySQL.
- Inicio de sesión con usuario o correo y contraseña.
- Redirección al panel correspondiente.
- Cierre de sesión.
- Protección de páginas según el perfil del usuario.

Las funcionalidades internas de estudiante, organización y universidad están pendientes de conectar con la base de datos.

## Instalación local

1. Colocar el proyecto en `C:\xampp\htdocs\conecta-tcu`.
2. Iniciar Apache y MySQL en XAMPP.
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

## Organización MVC

- `modelos`: consultas a la base de datos.
- `vistas`: pantallas organizadas por perfil.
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
