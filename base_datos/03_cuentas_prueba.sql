USE conecta_tcu;

SET @hash_prueba = '$2y$10$qAoeAg86Ib5eZC4rzfBi3.GvqlEAZbOdkaYSU8jbXMcg.YIRW0EUq';

START TRANSACTION;

INSERT INTO USUARIO (
    id_rol, nombre_usuario, correo, clave_hash
)
VALUES
    (1, 'estudiante.demo', 'estudiante@conectatcu.test', @hash_prueba),
    (2, 'organizacion.demo', 'organizacion@conectatcu.test', @hash_prueba),
    (3, 'universidad.demo', 'universidad@conectatcu.test', @hash_prueba);

INSERT INTO UNIVERSIDAD (
    id_usuario, nombre, persona_encargada
)
VALUES (
    (SELECT id_usuario FROM USUARIO
     WHERE nombre_usuario = 'universidad.demo'),
    'Universidad de Prueba',
    'Encargado Universitario'
);

SET @id_universidad_prueba = LAST_INSERT_ID();

INSERT INTO ORGANIZACION (
    id_usuario, nombre, tipo, persona_encargada, correo_contacto
)
VALUES (
    (SELECT id_usuario FROM USUARIO
     WHERE nombre_usuario = 'organizacion.demo'),
    'Organización de Prueba',
    'Asociación',
    'Encargado de Organización',
    'organizacion@conectatcu.test'
);

INSERT INTO ESTUDIANTE (
    id_usuario, id_universidad, nombre, apellidos, carrera
)
VALUES (
    (SELECT id_usuario FROM USUARIO
     WHERE nombre_usuario = 'estudiante.demo'),
    @id_universidad_prueba,
    'Estudiante',
    'De Prueba',
    'Ingeniería en Sistemas'
);

COMMIT;

SELECT U.nombre_usuario, R.nombre_rol
FROM USUARIO U
INNER JOIN ROL R ON U.id_rol = R.id_rol
ORDER BY R.id_rol;