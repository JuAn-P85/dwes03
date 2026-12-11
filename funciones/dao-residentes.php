<?php


//paso 3 ejercicio 1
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

    $where  = [];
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



// Funciones para el ejercicio 2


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



function insertarVisitaJPB(PDO $pdo, int $residente, array $datosVisita): int
{
    $sql = 'INSERT INTO visitas (residente_id, solicitante, fecha, inicio, fin, observaciones)
            VALUES (:residente_id, :solicitante, :fecha, :inicio, :fin, :observaciones)';

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ':residente_id'   => $datosVisita["residente_id"],
            ':solicitante'    => $datosVisita["solicitante"],
            ':fecha'          => $datosVisita["fecha"],
            ':inicio'         => $datosVisita["inicio"],
            ':fin'            => $datosVisita["fin"],
            ':observaciones'  => $datosVisita["observaciones"]
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException $error) {
        // El error 1062 indica un valor primario o unico duplicado,  https://mariadb.com/docs/server/reference/error-codes/mariadb-error-codes-1000-to-1099/e1062
        if ($error->errorInfo[1] === 1062) {
            return -2;
        }
        return -1;
    }
}


//funciones para el paso 2 de ejercicio  3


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


function esVisitaExistenteJPB(PDO $pdo, int $visita): bool|int
{
    $sql = "SELECT count(*) as todos
        from visitas
        where id = :id";

    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([":id" => $visita]);
        return $consulta->fetchColumn() > 0;
    } catch (PDOException $error) {
        return -1;
    }
    https: //ksuite.infomaniak.com/1872665/euria/chat/01a22324-d958-706e-9487-244a3d5915e6
}




function modificarVisitaJPB(PDO $pdo, int $idVisita, string $inicio, string $fin, string $observaciones): int
{
    $sql = "UPDATE visitas SET inicio = :inicio, fin = :fin, observaciones = :observaciones WHERE id = :id";
    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ":inicio"        => $inicio,
            ":fin"           => $fin,
            ":observaciones" => $observaciones,
            ":id"            => $idVisita,
        ]);
        return $consulta->rowCount();
    } catch (PDOException $error) {
        return -1;
    }
}

// 

function eliminarVisitaJPB(PDO $pdo, int $idVisita): int

{
    $sql = "DELETE  FROM visitas WHERE id = :id";
    try {
        $consulta = $pdo->prepare($sql);
        $consulta->execute([":id" => $idVisita]);
        return $consulta->rowCount();
    } catch (PDOException $error) {
        return -1;
    }
}
