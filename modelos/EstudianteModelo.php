<?php
// Consultas y reglas del perfil de estudiante.
class EstudianteModelo {
    public $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function ejecutar($sql, $tipos = '', $parametros = []) {
        $sentencia = $this->db->prepare($sql);
        if ($tipos !== '') {
            $sentencia->bind_param($tipos, ...$parametros);
        }
        $sentencia->execute();
        return $sentencia;
    }

    public function filas($sql, $tipos = '', $parametros = []) {
        $sentencia = $this->ejecutar($sql, $tipos, $parametros);
        return $sentencia->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function una($sql, $tipos = '', $parametros = []) {
        return $this->filas($sql, $tipos, $parametros)[0] ?? null;
    }

    public function universidades() {
        return $this->filas('SELECT V.id_universidad, V.nombre FROM UNIVERSIDAD V
            JOIN USUARIO U ON U.id_usuario=V.id_usuario WHERE U.activo=1 ORDER BY V.nombre');
    }

    public function perfil($idUsuario) {
        return $this->una('SELECT E.*, U.nombre_usuario, U.correo, U.clave_hash,
            V.nombre AS universidad FROM ESTUDIANTE E JOIN USUARIO U ON U.id_usuario=E.id_usuario
            JOIN ROL R ON R.id_rol=U.id_rol JOIN UNIVERSIDAD V ON V.id_universidad=E.id_universidad
            WHERE E.id_usuario=? AND U.activo=1 AND R.nombre_rol=\'ESTUDIANTE\'', 'i', [$idUsuario]);
    }

    public function registrar($datos) {
        $nombre = e_texto($datos, 'nombre', 'Nombre', 1, 100);
        $apellidos = e_texto($datos, 'apellidos', 'Apellidos', 1, 150);
        $usuario = strtolower(e_texto($datos, 'nombre_usuario', 'Usuario', 4, 50));
        if (!preg_match('/^[a-z0-9_.-]+$/D', $usuario)) {
            throw new DomainException('El usuario solo puede tener letras sin tildes, números, puntos, guiones y guion bajo.');
        }
        $correo = e_correo($datos);
        $clave = e_clave($datos);
        if (($datos['confirmar_clave'] ?? null) !== $clave) {
            throw new DomainException('Las contraseñas no coinciden.');
        }
        $universidad = e_entero($datos, 'id_universidad');
        $carrera = e_texto($datos, 'carrera', 'Carrera', 2, 150);
        $telefono = e_texto($datos, 'telefono', 'Teléfono', 0, 20);
        $habilidades = e_texto($datos, 'habilidades', 'Habilidades', 0, 500);
        if (!$this->una('SELECT V.id_universidad FROM UNIVERSIDAD V JOIN USUARIO U ON U.id_usuario=V.id_usuario
            WHERE V.id_universidad=? AND U.activo=1', 'i', [$universidad])) {
            throw new DomainException('Selecciona una universidad registrada.');
        }
        $rol = $this->una('SELECT id_rol FROM ROL WHERE nombre_rol=\'ESTUDIANTE\'');
        if (!$rol) {
            throw new DomainException('Falta instalar el rol de estudiante. Ejecuta el script de instalación.');
        }
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $this->ejecutar('INSERT INTO USUARIO (id_rol,nombre_usuario,correo,clave_hash) VALUES (?,?,?,?)',
            'isss', [$rol['id_rol'], $usuario, $correo, $hash]);
        $id = $this->db->insert_id;
        $this->ejecutar('INSERT INTO ESTUDIANTE (id_usuario,id_universidad,nombre,apellidos,carrera,telefono,habilidades)
            VALUES (?,?,?,?,?,?,?)', 'iisssss', [$id,$universidad,$nombre,$apellidos,$carrera,$telefono,$habilidades]);
    }

    public function actualizarPerfil($perfil, $datos) {
        $nombre = e_texto($datos, 'nombre', 'Nombre', 1, 100);
        $apellidos = e_texto($datos, 'apellidos', 'Apellidos', 1, 150);
        $correo = e_correo($datos);
        $carrera = e_texto($datos, 'carrera', 'Carrera', 2, 150);
        $telefono = e_texto($datos, 'telefono', 'Teléfono', 0, 20);
        $habilidades = e_texto($datos, 'habilidades', 'Habilidades', 0, 500);
        $universidad = e_entero($datos, 'id_universidad');
        $actual = $this->una('SELECT id_universidad FROM ESTUDIANTE WHERE id_estudiante=? FOR UPDATE', 'i', [$perfil['id_estudiante']]);
        if ($universidad !== (int) $actual['id_universidad'] && $this->una(
            'SELECT id_postulacion FROM POSTULACION WHERE id_estudiante=? LIMIT 1', 'i', [$perfil['id_estudiante']])) {
            throw new DomainException('La universidad solo se puede cambiar antes de realizar la primera postulación.');
        }
        if (!$this->una('SELECT V.id_universidad FROM UNIVERSIDAD V JOIN USUARIO U ON U.id_usuario=V.id_usuario
            WHERE V.id_universidad=? AND U.activo=1', 'i', [$universidad])) {
            throw new DomainException('Selecciona una universidad registrada y activa.');
        }
        $this->ejecutar('UPDATE USUARIO SET correo=? WHERE id_usuario=?', 'si', [$correo,$perfil['id_usuario']]);
        $this->ejecutar('UPDATE ESTUDIANTE SET nombre=?,apellidos=?,id_universidad=?,carrera=?,telefono=?,habilidades=?
            WHERE id_estudiante=?', 'ssisssi', [$nombre,$apellidos,$universidad,$carrera,$telefono,$habilidades,$perfil['id_estudiante']]);
        $nueva = $datos['nueva_clave'] ?? '';
        if (!is_string($nueva)) {
            throw new DomainException('Revisa la contraseña nueva.');
        }
        if ($nueva !== '') {
            $actual = $datos['clave_actual'] ?? '';
            if (!is_string($actual) || !password_verify($actual, $perfil['clave_hash'])) {
                throw new DomainException('La contraseña actual no es correcta.');
            }
            $nueva = e_clave($datos, 'nueva_clave');
            if (($datos['confirmar_clave'] ?? null) !== $nueva) {
                throw new DomainException('Las contraseñas nuevas no coinciden.');
            }
            $this->ejecutar('UPDATE USUARIO SET clave_hash=? WHERE id_usuario=?', 'si',
                [password_hash($nueva, PASSWORD_DEFAULT),$perfil['id_usuario']]);
        }
    }

    public function proyectos($idEstudiante, $busqueda = '', $area = '', $modalidad = '') {
        return $this->filas('SELECT P.*, O.nombre AS organizacion, T.estado AS mi_estado,
            (SELECT COUNT(*) FROM POSTULACION X WHERE X.id_proyecto=P.id_proyecto AND X.estado=\'ACEPTADA\') AS ocupados
            FROM PROYECTO P JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion
            LEFT JOIN POSTULACION T ON T.id_proyecto=P.id_proyecto AND T.id_estudiante=?
            WHERE P.estado=\'PUBLICADO\' AND (?=\'\' OR P.titulo LIKE ? OR P.descripcion_necesidad LIKE ? OR O.nombre LIKE ?)
            AND (?=\'\' OR P.area=?) AND (?=\'\' OR P.modalidad=?) ORDER BY P.fecha_publicacion DESC, P.id_proyecto DESC',
            'issssssss', [$idEstudiante,$busqueda,'%'.$busqueda.'%','%'.$busqueda.'%','%'.$busqueda.'%',$area,$area,$modalidad,$modalidad]);
    }

    public function filtros($campo) {
        if (!in_array($campo, ['area','modalidad'], true)) {
            return [];
        }
        return $this->filas('SELECT DISTINCT ' . $campo . ' AS valor FROM PROYECTO WHERE estado=\'PUBLICADO\' ORDER BY ' . $campo);
    }

    public function proyecto($id, $idEstudiante) {
        return $this->una('SELECT P.*, O.nombre AS organizacion, O.descripcion AS descripcion_org,
            T.estado AS mi_estado, T.id_postulacion,
            (SELECT COUNT(*) FROM POSTULACION X WHERE X.id_proyecto=P.id_proyecto AND X.estado=\'ACEPTADA\') AS ocupados
            FROM PROYECTO P JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion
            LEFT JOIN POSTULACION T ON T.id_proyecto=P.id_proyecto AND T.id_estudiante=? WHERE P.id_proyecto=?',
            'ii', [$idEstudiante,$id]);
    }

    public function notificar($usuario, $titulo, $mensaje, $ruta) {
        $this->ejecutar('INSERT INTO NOTIFICACION (id_usuario,titulo,mensaje,ruta) VALUES (?,?,?,?)',
            'isss', [$usuario,$titulo,$mensaje,$ruta]);
    }

    public function postular($perfil, $datos) {
        $id = e_entero($datos, 'id_proyecto');
        $motivacion = e_texto($datos, 'motivacion', 'Motivación', 10, 3000);
        $disponibilidad = e_texto($datos, 'disponibilidad', 'Disponibilidad', 3, 255);
        $this->una('SELECT id_estudiante FROM ESTUDIANTE WHERE id_estudiante=? FOR UPDATE', 'i', [$perfil['id_estudiante']]);
        $proyecto = $this->una('SELECT P.*, O.id_usuario AS encargado FROM PROYECTO P
            JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion WHERE P.id_proyecto=? FOR UPDATE', 'i', [$id]);
        if (!$proyecto || $proyecto['estado'] !== 'PUBLICADO') {
            throw new DomainException('Este proyecto ya no está disponible para postulaciones.');
        }
        $ocupados = $this->una('SELECT COUNT(*) AS total FROM POSTULACION WHERE id_proyecto=? AND estado=\'ACEPTADA\'', 'i', [$id]);
        if ($ocupados['total'] >= $proyecto['cupos']) {
            throw new DomainException('Este proyecto ya no tiene cupos disponibles.');
        }
        if ($this->una('SELECT id_postulacion FROM POSTULACION WHERE id_proyecto=? AND id_estudiante=?', 'ii', [$id,$perfil['id_estudiante']])) {
            throw new DomainException('Ya tienes una postulación para este proyecto. Consulta su estado en Mis postulaciones.');
        }
        $this->ejecutar('INSERT INTO POSTULACION (id_proyecto,id_estudiante,motivacion,disponibilidad) VALUES (?,?,?,?)',
            'iiss', [$id,$perfil['id_estudiante'],$motivacion,$disponibilidad]);
        $this->notificar($proyecto['encargado'], 'Nueva postulación', $perfil['nombre'].' se postuló a '.$proyecto['titulo'],
            'vistas/organizacion/organizacion-postulaciones.php');
    }

    public function postulaciones($idEstudiante) {
        return $this->filas('SELECT T.*, P.titulo, P.estado AS estado_proyecto, O.nombre AS organizacion,
            S.id_solicitud, S.estado AS estado_solicitud, A.id_asignacion FROM POSTULACION T
            JOIN PROYECTO P ON P.id_proyecto=T.id_proyecto JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion
            LEFT JOIN SOLICITUD_APROBACION S ON S.id_postulacion=T.id_postulacion
            LEFT JOIN ASIGNACION A ON A.id_solicitud=S.id_solicitud
            WHERE T.id_estudiante=? ORDER BY T.fecha_postulacion DESC, T.id_postulacion DESC', 'i', [$idEstudiante]);
    }

    public function solicitudes($idEstudiante) {
        return $this->filas('SELECT S.*, T.id_estudiante, P.titulo, O.nombre AS organizacion,
            V.nombre AS universidad, A.id_asignacion FROM SOLICITUD_APROBACION S
            JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion JOIN PROYECTO P ON P.id_proyecto=T.id_proyecto
            JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion JOIN UNIVERSIDAD V ON V.id_universidad=S.id_universidad
            LEFT JOIN ASIGNACION A ON A.id_solicitud=S.id_solicitud
            WHERE T.id_estudiante=? ORDER BY S.fecha_envio DESC, S.id_solicitud DESC', 'i', [$idEstudiante]);
    }

    public function solicitud($id, $idEstudiante) {
        return $this->una('SELECT S.*, P.titulo, T.estado AS estado_postulacion FROM SOLICITUD_APROBACION S
            JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion JOIN PROYECTO P ON P.id_proyecto=T.id_proyecto
            WHERE S.id_solicitud=? AND T.id_estudiante=?', 'ii', [$id,$idEstudiante]);
    }

    public function documentos($id, $idEstudiante) {
        return $this->filas('SELECT D.* FROM DOCUMENTO_SOLICITUD D JOIN SOLICITUD_APROBACION S ON S.id_solicitud=D.id_solicitud
            JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion WHERE D.id_solicitud=? AND T.id_estudiante=?
            ORDER BY D.id_documento', 'ii', [$id,$idEstudiante]);
    }

    public function guardarSolicitud($perfil, $datos, &$creados, &$borrar) {
        $idPostulacion = e_entero($datos, 'id_postulacion');
        $actividades = e_texto($datos, 'actividades_propuestas', 'Actividades propuestas', 10, 6000);
        $horas = e_entero($datos, 'horas_estimadas', 1, 1000);
        $actual = $this->una('SELECT id_universidad FROM ESTUDIANTE WHERE id_estudiante=? FOR UPDATE', 'i', [$perfil['id_estudiante']]);
        $perfil['id_universidad'] = $actual['id_universidad'];
        $postulacion = $this->una('SELECT * FROM POSTULACION WHERE id_postulacion=? AND id_estudiante=? FOR UPDATE',
            'ii', [$idPostulacion,$perfil['id_estudiante']]);
        if (!$postulacion || $postulacion['estado'] !== 'ACEPTADA') {
            throw new DomainException('Solo puedes solicitar aprobación para una postulación aceptada por la organización.');
        }
        $existente = $this->una('SELECT * FROM SOLICITUD_APROBACION WHERE id_postulacion=? FOR UPDATE', 'i', [$idPostulacion]);
        if ($existente && ($existente['estado'] !== 'RECHAZADA' || $this->una(
            'SELECT id_asignacion FROM ASIGNACION WHERE id_solicitud=?', 'i', [$existente['id_solicitud']]))) {
            throw new DomainException('La solicitud solo se puede corregir después de una respuesta de rechazo y antes de su asignación.');
        }
        $anteriores = $existente ? $this->documentos($existente['id_solicitud'],$perfil['id_estudiante']) : [];
        $quitar = $datos['quitar_documentos'] ?? [];
        if (!is_array($quitar)) {
            throw new DomainException('Revisa los documentos seleccionados.');
        }
        $idsPropios = array_map('strval', array_column($anteriores,'id_documento'));
        foreach ($quitar as $id) {
            if (!is_scalar($id) || !in_array((string) $id,$idsPropios,true)) {
                throw new DomainException('Un documento seleccionado no pertenece a esta solicitud.');
            }
        }
        $quitar = array_unique(array_map('strval', $quitar));
        $nuevos = e_subir('documentos', $creados, true);
        $cantidad = count($anteriores) - count($quitar) + count($nuevos);
        if ($cantidad < 1 || $cantidad > 3) {
            throw new DomainException('La solicitud debe conservar entre uno y tres documentos.');
        }
        if ($existente) {
            $idSolicitud = $existente['id_solicitud'];
            $this->ejecutar('UPDATE SOLICITUD_APROBACION SET actividades_propuestas=?,horas_estimadas=?,estado=\'PENDIENTE\',
                fecha_envio=CURRENT_TIMESTAMP,fecha_respuesta=NULL WHERE id_solicitud=?', 'sii', [$actividades,$horas,$idSolicitud]);
            foreach ($anteriores as $documento) {
                if (in_array((string) $documento['id_documento'],$quitar,true)) {
                    $this->ejecutar('DELETE FROM DOCUMENTO_SOLICITUD WHERE id_documento=? AND id_solicitud=?', 'ii', [$documento['id_documento'],$idSolicitud]);
                    $borrar[] = $documento['ruta_archivo'];
                }
            }
        } else {
            $this->ejecutar('INSERT INTO SOLICITUD_APROBACION (id_postulacion,id_universidad,actividades_propuestas,horas_estimadas)
                VALUES (?,?,?,?)', 'iisi', [$idPostulacion,$perfil['id_universidad'],$actividades,$horas]);
            $idSolicitud = $this->db->insert_id;
        }
        foreach ($nuevos as $archivo) {
            $this->ejecutar('INSERT INTO DOCUMENTO_SOLICITUD (id_solicitud,nombre_archivo,ruta_archivo,tipo_archivo) VALUES (?,?,?,?)',
                'isss', [$idSolicitud,$archivo['nombre'],$archivo['ruta'],$archivo['tipo']]);
        }
        $universidad = $this->una('SELECT id_usuario FROM UNIVERSIDAD WHERE id_universidad=?', 'i', [$perfil['id_universidad']]);
        $this->notificar($universidad['id_usuario'], 'Solicitud para revisión', $perfil['nombre'].' envió la solicitud #'.$idSolicitud,
            'vistas/universidad/universidad-revision.php?id='.$idSolicitud);
    }

    public function asignaciones($idEstudiante) {
        return $this->filas('SELECT A.*, S.horas_estimadas, S.actividades_propuestas, S.estado AS estado_solicitud,
            P.titulo, P.descripcion_necesidad, P.area, P.modalidad, O.nombre AS organizacion,
            O.id_usuario AS usuario_org, V.id_usuario AS usuario_uni, F.id_entrega, F.estado_revision_org,
            F.estado_revision_uni, F.observacion_org, F.observacion_uni,
            COALESCE((SELECT SUM(X.horas) FROM AVANCE X WHERE X.id_asignacion=A.id_asignacion),0) AS horas_registradas
            FROM ASIGNACION A JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud
            JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion JOIN PROYECTO P ON P.id_proyecto=T.id_proyecto
            JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion JOIN UNIVERSIDAD V ON V.id_universidad=S.id_universidad
            LEFT JOIN ENTREGA_FINAL F ON F.id_asignacion=A.id_asignacion
            WHERE T.id_estudiante=? ORDER BY A.fecha_asignacion DESC,A.id_asignacion DESC', 'i', [$idEstudiante]);
    }

    public function asignacion($id, $idEstudiante, $bloquear = false) {
        if ($bloquear) {
            $this->una('SELECT A.id_asignacion FROM ASIGNACION A JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud
                JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion WHERE A.id_asignacion=? AND T.id_estudiante=? FOR UPDATE',
                'ii', [$id,$idEstudiante]);
        }
        foreach ($this->asignaciones($idEstudiante) as $asignacion) {
            if ((int) $asignacion['id_asignacion'] === (int) $id) {
                return $asignacion;
            }
        }
        return null;
    }

    public function permiteAvance($asignacion) {
        $corregible = ($asignacion['estado_revision_org'] ?? '') === 'RECHAZADO'
            || ($asignacion['estado_revision_uni'] ?? '') === 'RECHAZADO';
        return $asignacion['estado_solicitud'] === 'APROBADA'
            && in_array($asignacion['estado'], ['EN_CURSO','EN_REVISION'], true)
            && (float) $asignacion['horas_registradas'] < (int) $asignacion['horas_estimadas']
            && (($asignacion['estado'] === 'EN_CURSO' && empty($asignacion['id_entrega'])) || $corregible);
    }

    public function registrarAvance($perfil, $datos, &$creados) {
        $id = e_entero($datos, 'id_asignacion');
        $titulo = e_texto($datos, 'titulo', 'Título', 3, 150);
        $descripcion = e_texto($datos, 'descripcion', 'Descripción', 10, 6000);
        $valorHoras = $datos['horas'] ?? '';
        if (!is_string($valorHoras) || !preg_match('/^[0-9]{1,2}([.,][0-9]{1,2})?$/D', $valorHoras)) {
            throw new DomainException('Las horas deben ser un número entre 0,01 y 24, con hasta dos decimales.');
        }
        $horas = (float) str_replace(',', '.', $valorHoras);
        if ($horas <= 0 || $horas > 24) {
            throw new DomainException('Registra entre 0,01 y 24 horas por avance.');
        }
        $fecha = e_texto($datos, 'fecha', 'Fecha', 10, 10);
        $validacion = DateTime::createFromFormat('!Y-m-d', $fecha);
        if (!$validacion || $validacion->format('Y-m-d') !== $fecha || $fecha > date('Y-m-d')) {
            throw new DomainException('Selecciona una fecha válida que no sea futura.');
        }
        $asignacion = $this->asignacion($id, $perfil['id_estudiante'], true);
        if (!$asignacion || !$this->permiteAvance($asignacion)) {
            throw new DomainException('El proyecto no permite registrar avances en su estado actual.');
        }
        $inicio = $asignacion['fecha_inicio'] ?: substr($asignacion['fecha_asignacion'],0,10);
        if ($fecha < $inicio) {
            throw new DomainException('La fecha no puede ser anterior al inicio de la asignación.');
        }
        $delDia = $this->una('SELECT COALESCE(SUM(horas),0) AS total FROM AVANCE WHERE id_asignacion=? AND DATE(fecha_registro)=?', 'is', [$id,$fecha]);
        if (round(((float)$delDia['total']+$horas)*100) > 2400) {
            throw new DomainException('Los avances de un mismo día no pueden sumar más de 24 horas.');
        }
        if (round(((float)$asignacion['horas_registradas']+$horas)*100) > (int)$asignacion['horas_estimadas']*100) {
            throw new DomainException('Las horas acumuladas no pueden superar las horas aprobadas del proyecto.');
        }
        $archivos = e_subir('evidencia', $creados);
        if (count($archivos) !== 1) {
            throw new DomainException('Adjunta una evidencia para registrar el avance.');
        }
        $archivo = $archivos[0];
        $this->ejecutar('INSERT INTO AVANCE (id_asignacion,titulo,descripcion,horas,ruta_evidencia,nombre_archivo,tipo_archivo,fecha_registro)
            VALUES (?,?,?,?,?,?,?,?)', 'issdssss', [$id,$titulo,$descripcion,$horas,$archivo['ruta'],$archivo['nombre'],$archivo['tipo'],$fecha.' '.date('H:i:s')]);
        $this->notificar($asignacion['usuario_org'], 'Nuevo avance', $perfil['nombre'].' registró un avance en '.$asignacion['titulo'],
            'vistas/organizacion/organizacion-seguimiento.php');
    }

    public function avances($id, $idEstudiante) {
        return $this->filas('SELECT X.* FROM AVANCE X JOIN ASIGNACION A ON A.id_asignacion=X.id_asignacion
            JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion
            WHERE X.id_asignacion=? AND T.id_estudiante=? ORDER BY X.fecha_registro DESC,X.id_avance DESC', 'ii', [$id,$idEstudiante]);
    }

    public function entrega($id, $idEstudiante) {
        return $this->una('SELECT F.* FROM ENTREGA_FINAL F JOIN ASIGNACION A ON A.id_asignacion=F.id_asignacion
            JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion
            WHERE F.id_asignacion=? AND T.id_estudiante=?', 'ii', [$id,$idEstudiante]);
    }

    public function guardarEntrega($perfil, $datos, &$creados, &$borrar) {
        $id = e_entero($datos, 'id_asignacion');
        $resultados = e_texto($datos, 'descripcion_resultados', 'Resultados', 10, 10000);
        $asignacion = $this->asignacion($id,$perfil['id_estudiante'],true);
        if (!$asignacion || $asignacion['estado_solicitud'] !== 'APROBADA' || $asignacion['estado'] === 'FINALIZADO') {
            throw new DomainException('No puedes enviar una entrega para esta asignación.');
        }
        if (round((float)$asignacion['horas_registradas']*100) < (int)$asignacion['horas_estimadas']*100) {
            throw new DomainException('Completa primero las horas aprobadas del proyecto.');
        }
        $anterior = $this->entrega($id,$perfil['id_estudiante']);
        if ($anterior && $anterior['estado_revision_org'] !== 'RECHAZADO' && $anterior['estado_revision_uni'] !== 'RECHAZADO') {
            throw new DomainException('La entrega solo se puede reemplazar cuando la organización o la universidad solicita una corrección mediante un rechazo.');
        }
        $archivos = e_subir('archivo_final', $creados);
        if (count($archivos) !== 1) {
            throw new DomainException('Adjunta el archivo de la entrega final.');
        }
        $archivo = $archivos[0];
        if ($anterior) {
            $this->ejecutar('UPDATE ENTREGA_FINAL SET descripcion_resultados=?,ruta_archivo=?,nombre_archivo=?,tipo_archivo=?,
                fecha_entrega=CURRENT_TIMESTAMP,estado_revision_org=\'PENDIENTE\',estado_revision_uni=\'PENDIENTE\',
                fecha_revision_org=NULL,fecha_revision_uni=NULL WHERE id_entrega=?',
                'ssssi', [$resultados,$archivo['ruta'],$archivo['nombre'],$archivo['tipo'],$anterior['id_entrega']]);
            $borrar[] = $anterior['ruta_archivo'];
        } else {
            $this->ejecutar('INSERT INTO ENTREGA_FINAL (id_asignacion,descripcion_resultados,ruta_archivo,nombre_archivo,tipo_archivo)
                VALUES (?,?,?,?,?)', 'issss', [$id,$resultados,$archivo['ruta'],$archivo['nombre'],$archivo['tipo']]);
        }
        $this->ejecutar('UPDATE ASIGNACION SET estado=\'EN_REVISION\' WHERE id_asignacion=?', 'i', [$id]);
        foreach (['usuario_org','usuario_uni'] as $encargado) {
            $ruta = $encargado === 'usuario_org' ? 'vistas/organizacion/organizacion-revision.php' : 'vistas/universidad/universidad-proyectos-aprobados.php';
            $this->notificar($asignacion[$encargado], 'Entrega final para revisión', $perfil['nombre'].' envió la entrega de '.$asignacion['titulo'],$ruta);
        }
    }

    public function archivo($tipo, $id, $usuario) {
        $tablas = [
            'documento' => ['DOCUMENTO_SOLICITUD','id_documento','D.ruta_archivo','JOIN SOLICITUD_APROBACION S ON S.id_solicitud=D.id_solicitud'],
            'avance' => ['AVANCE','id_avance','D.ruta_evidencia','JOIN ASIGNACION A ON A.id_asignacion=D.id_asignacion JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud'],
            'entrega' => ['ENTREGA_FINAL','id_entrega','D.ruta_archivo','JOIN ASIGNACION A ON A.id_asignacion=D.id_asignacion JOIN SOLICITUD_APROBACION S ON S.id_solicitud=A.id_solicitud']
        ];
        $propietarios = ['ESTUDIANTE'=>'E.id_usuario','ORGANIZACION'=>'O.id_usuario','UNIVERSIDAD'=>'V.id_usuario'];
        if (!isset($tablas[$tipo],$propietarios[$usuario['rol']])) {
            return null;
        }
        [$tabla,$clave,$ruta,$union] = $tablas[$tipo];
        return $this->una('SELECT '.$ruta.' AS ruta,D.nombre_archivo,D.tipo_archivo FROM '.$tabla.' D '.$union.'
            JOIN POSTULACION T ON T.id_postulacion=S.id_postulacion JOIN ESTUDIANTE E ON E.id_estudiante=T.id_estudiante
            JOIN PROYECTO P ON P.id_proyecto=T.id_proyecto JOIN ORGANIZACION O ON O.id_organizacion=P.id_organizacion
            JOIN UNIVERSIDAD V ON V.id_universidad=S.id_universidad WHERE D.'.$clave.'=? AND '.$propietarios[$usuario['rol']].'=?',
            'ii', [$id,$usuario['id_usuario']]);
    }

    public function notificaciones($idUsuario) {
        return $this->filas('SELECT titulo,mensaje,fecha_creacion FROM NOTIFICACION WHERE id_usuario=? ORDER BY id_notificacion DESC LIMIT 8', 'i', [$idUsuario]);
    }
}
