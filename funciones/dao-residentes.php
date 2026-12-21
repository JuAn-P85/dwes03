<?php


// obtiene el listado de visitas.

// Recibe: PDO $pdo (conexion), ?string $fecha_inicio, ?string $fecha_fin .

// Retorna: array bidimensional con las visitas (vacio si no hay ninguna), o -1 si se produce un error.

function obtenerVisitasJPB(PDO $pdo, ?string $fecha_inicio = null, ?string $fecha_fin = null): array|int
{
    $sql = 'SELECT v.id AS id,
                   r.id AS rid,
                   r.nombre AS nombre,
                   r.apellidos AS apellidos,
                   v.solicitante AS solicitante,
                   v.fecha AS fecha,
                   TIME_FORMAT(v.inicio, "%H:%i") AS inicio,
                   TIME_FORMAT(v.fin, "%H:%i") AS fin,
                   v.observaciones AS observaciones
            FROM visitas AS v
            LEFT JOIN residentes AS r ON v.residente_id = r.id';

    $where = [];
    $datos = [];

    if ($fecha_inicio !== null) {
        $where[] = 'v.fecha >= :fecha_inicio';
        $datos[':fecha_inicio'] = $fecha_inicio;
    }
    if ($fecha_fin !== null) {
        $where[] = 'v.fecha <= :fecha_fin';
        $datos[':fecha_fin'] = $fecha_fin;
    }
    if ($datos !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY v.fecha DESC';

    try {
        $query = $pdo->prepare($sql);
        $query->execute($datos);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        return -1;
    }
}

// obtiene la lista completa de residentes para el desplegable del alta.
// Recibe: PDO $pdo .
// retorna: array bidimensional con id, nombre y apellidos de cada residente,o -1 si se produce un error.
 
function obtenerResidentesJPB(PDO $pdo): array|int
{
    $sql = 'SELECT id, nombre, apellidos
            FROM residentes
            ORDER BY apellidos, nombre';

    try {
        $query = $pdo->query($sql);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        return -1;
    }
}

// Comprueba si existe un residente con el id indicado. Recibe: PDO $pdo (conexion).
// Retorna: bool (true si existe, false si no), o -1 si se produce un error.

function esResidenteExistenteJPB(PDO $pdo, int $residente): bool|int
{
    $sql = 'SELECT COUNT(*) AS todos
            FROM residentes
            WHERE id = :id';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([':id' => $residente]);
        return $consulta->fetchColumn() > 0;
    } catch (PDOException $error) {
        return -1;
    }
}

// Inserta una nueva visita del residente indicado. Recibe: PDO $pdo (conexion), int $residente (id del residente visitado) array $datosVisita (asociativo con solicitante, fecha, inicio, fin  y observaciones).
// devuelve: el id autogenerado de la visita insertad, -2 si el residente  ya tiene una visita ese dia (error 1062 de entrada duplicada), o -1 si se produce cualquier otro error.
 
function insertarVisitaJPB(PDO $pdo, int $residente, array $datosVisita): int
{
    $sql = 'INSERT INTO visitas (residente_id, solicitante, fecha, inicio, fin, observaciones)
            VALUES (:residente_id, :solicitante, :fecha, :inicio, :fin, :observaciones)';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ':residente_id'   => $residente,   // se usa el parámetro, no el array
            ':solicitante'    => $datosVisita['solicitante'],
            ':fecha'          => $datosVisita['fecha'],
            ':inicio'         => $datosVisita['inicio'],
            ':fin'            => $datosVisita['fin'],
            ':observaciones'  => $datosVisita['observaciones'],
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException $error) {
        // errorInfo[1] = 1062: entrada duplicada (restricción UNIQUE residente+fecha)
        if (($error->errorInfo[1] ?? null) == 1062) {
            return -2;
        }
        return -1;
    }
}

// obtiene los datos de una visita a partir de su id.
/// recibe: PDO $pdo (conexion), int $id_visita .
// retorna: array asociativo con los datos de la visita, 0 si no existe ninguna visita con ese id, o -1 si se produce un error.

function obtenerVisitaJPB(PDO $pdo, int $id_visita): array|int
{
    $sql = 'SELECT v.id as id, r.id as rid, r.nombre as nombre, r.apellidos as apellidos, solicitante,
            fecha, TIME_FORMAT(inicio, "%H:%i") as inicio, TIME_FORMAT(fin, "%H:%i") as fin, observaciones
            FROM visitas as v left join residentes as r on v.residente_id=r.id
            WHERE v.id = :id_visita';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([':id_visita' => $id_visita]);
        $visita = $consulta->fetch(PDO::FETCH_ASSOC);
        return $visita === false ? 0 : $visita;
    } catch (PDOException $error) {
        return -1;
    }
}

// Comprueba si existe una visita con el id indicado.

function esVisitaExistenteJPB(PDO $pdo, int $visita): bool|int
{
    $sql = 'SELECT COUNT(*) AS todos
            FROM visitas
            WHERE id = :id';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([':id' => $visita]);
        return $consulta->fetchColumn() > 0;
    } catch (PDOException $error) {
        return -1;
    }
}

// Modifica la hora de entrada, la de salida y las observaciones de una visita.
 
function modificarVisitaJPB(PDO $pdo, int $idVisita, string $inicio, string $fin, string $observaciones): int
{
    $sql = 'UPDATE visitas
            SET inicio = :inicio, fin = :fin, observaciones = :observaciones
            WHERE id = :id';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ':inicio'        => $inicio,
            ':fin'           => $fin,
            ':observaciones' => $observaciones,
            ':id'            => $idVisita,
        ]);
        return $consulta->rowCount();
    } catch (PDOException $error) {
        return -1;
    }
}

// Elimina la visita con el id indicado.
 
function eliminarVisitaJPB(PDO $pdo, int $idVisita): int
{
    $sql = 'DELETE FROM visitas WHERE id = :id';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([':id' => $idVisita]);
        return $consulta->rowCount();
    } catch (PDOException $error) {
        return -1;
    }
}
