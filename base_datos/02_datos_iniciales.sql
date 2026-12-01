USE conecta_tcu;

INSERT INTO ROL (nombre_rol)
VALUES
    ('ESTUDIANTE'),
    ('ORGANIZACION'),
    ('UNIVERSIDAD');

SELECT id_rol, nombre_rol
FROM ROL
ORDER BY id_rol;