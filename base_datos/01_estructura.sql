-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS conecta_tcu
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos
USE conecta_tcu;

CREATE TABLE IF NOT EXISTS ROL (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS USUARIO (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(150) NOT NULL UNIQUE,
    clave_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_rol
        FOREIGN KEY (id_rol)
        REFERENCES ROL(id_rol)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS UNIVERSIDAD (
    id_universidad INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    persona_encargada VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255),

    CONSTRAINT fk_universidad_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES USUARIO(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ORGANIZACION (
    id_organizacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    tipo VARCHAR(80),
    persona_encargada VARCHAR(150) NOT NULL,
    correo_contacto VARCHAR(150),
    telefono VARCHAR(20),
    ubicacion VARCHAR(255),
    descripcion TEXT,

    CONSTRAINT fk_organizacion_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES USUARIO(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ESTUDIANTE (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    id_universidad INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    carrera VARCHAR(150),
    telefono VARCHAR(20),
    habilidades VARCHAR(500),

    CONSTRAINT fk_estudiante_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES USUARIO(id_usuario),

    CONSTRAINT fk_estudiante_universidad
        FOREIGN KEY (id_universidad)
        REFERENCES UNIVERSIDAD(id_universidad)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS PROYECTO (
    id_proyecto INT AUTO_INCREMENT PRIMARY KEY,
    id_organizacion INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion_necesidad TEXT NOT NULL,
    area VARCHAR(100) NOT NULL,
    modalidad VARCHAR(30) NOT NULL,
    ubicacion VARCHAR(255),
    cupos INT NOT NULL,
    requisitos TEXT,
    actividades_propuestas TEXT,
    estado ENUM(
        'PUBLICADO',
        'CERRADO',
        'FINALIZADO'
    ) NOT NULL DEFAULT 'PUBLICADO',
    fecha_publicacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_proyecto_organizacion
        FOREIGN KEY (id_organizacion)
        REFERENCES ORGANIZACION(id_organizacion),

    CONSTRAINT chk_proyecto_cupos
        CHECK (cupos > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS POSTULACION (
    id_postulacion INT AUTO_INCREMENT PRIMARY KEY,
    id_proyecto INT NOT NULL,
    id_estudiante INT NOT NULL,
    motivacion TEXT NOT NULL,
    disponibilidad VARCHAR(255) NOT NULL,
    estado ENUM(
        'PENDIENTE',
        'ACEPTADA',
        'RECHAZADA',
        'RETIRADA'
    ) NOT NULL DEFAULT 'PENDIENTE',
    fecha_postulacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_decision DATETIME,
    observacion_org TEXT,

    CONSTRAINT fk_postulacion_proyecto
        FOREIGN KEY (id_proyecto)
        REFERENCES PROYECTO(id_proyecto),

    CONSTRAINT fk_postulacion_estudiante
        FOREIGN KEY (id_estudiante)
        REFERENCES ESTUDIANTE(id_estudiante),

    CONSTRAINT uq_postulacion_estudiante_proyecto
        UNIQUE (id_estudiante, id_proyecto)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS SOLICITUD_APROBACION (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    id_postulacion INT NOT NULL UNIQUE,
    id_universidad INT NOT NULL,
    actividades_propuestas TEXT NOT NULL,
    horas_estimadas INT NOT NULL,
    estado ENUM(
        'PENDIENTE',
        'APROBADA',
        'RECHAZADA'
    ) NOT NULL DEFAULT 'PENDIENTE',
    fecha_envio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_respuesta DATETIME,
    motivo_respuesta TEXT,

    CONSTRAINT fk_solicitud_postulacion
        FOREIGN KEY (id_postulacion)
        REFERENCES POSTULACION(id_postulacion),

    CONSTRAINT fk_solicitud_universidad
        FOREIGN KEY (id_universidad)
        REFERENCES UNIVERSIDAD(id_universidad),

    CONSTRAINT chk_solicitud_horas
        CHECK (horas_estimadas > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS DOCUMENTO_SOLICITUD (
    id_documento INT AUTO_INCREMENT PRIMARY KEY,
    id_solicitud INT NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    tipo_archivo VARCHAR(100) NOT NULL,
    fecha_subida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_documento_solicitud
        FOREIGN KEY (id_solicitud)
        REFERENCES SOLICITUD_APROBACION(id_solicitud)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ASIGNACION (
    id_asignacion INT AUTO_INCREMENT PRIMARY KEY,
    id_solicitud INT NOT NULL UNIQUE,
    fecha_asignacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_inicio DATE,
    fecha_fin_prevista DATE,
    fecha_fin_real DATE,
    estado ENUM(
        'EN_CURSO',
        'EN_REVISION',
        'FINALIZADO'
    ) NOT NULL DEFAULT 'EN_CURSO',

    CONSTRAINT fk_asignacion_solicitud
        FOREIGN KEY (id_solicitud)
        REFERENCES SOLICITUD_APROBACION(id_solicitud)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS AVANCE (
    id_avance INT AUTO_INCREMENT PRIMARY KEY,
    id_asignacion INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    horas DECIMAL(6,2) NOT NULL,
    ruta_evidencia VARCHAR(500),
    nombre_archivo VARCHAR(255),
    tipo_archivo VARCHAR(100),
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_avance_asignacion
        FOREIGN KEY (id_asignacion)
        REFERENCES ASIGNACION(id_asignacion),

    CONSTRAINT chk_avance_horas
        CHECK (horas > 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ENTREGA_FINAL (
    id_entrega INT AUTO_INCREMENT PRIMARY KEY,
    id_asignacion INT NOT NULL UNIQUE,
    descripcion_resultados TEXT NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    tipo_archivo VARCHAR(100) NOT NULL,
    fecha_entrega DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado_revision_org ENUM(
        'PENDIENTE',
        'APROBADO',
        'RECHAZADO'
    ) NOT NULL DEFAULT 'PENDIENTE',
    estado_revision_uni ENUM(
        'PENDIENTE',
        'APROBADO',
        'RECHAZADO'
    ) NOT NULL DEFAULT 'PENDIENTE',
    observacion_org TEXT,
    observacion_uni TEXT,
    fecha_revision_org DATETIME,
    fecha_revision_uni DATETIME,

    CONSTRAINT fk_entrega_asignacion
        FOREIGN KEY (id_asignacion)
        REFERENCES ASIGNACION(id_asignacion)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS NOTIFICACION (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    ruta VARCHAR(500),
    leida TINYINT(1) NOT NULL DEFAULT 0,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notificacion_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES USUARIO(id_usuario)
) ENGINE=InnoDB;