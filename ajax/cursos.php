<?php

include_once("../config/conexion.php");

$accion = $_GET['accion'];

if ($accion == "listar"){
    $res = $conexion->query("SELECT * FROM cursos");

    $datos = [];

    while ($fila = $res->fetch_assoc()) {
        $datos[] = $fila;
    }
   echo json_encode($datos);
}

if ($accion == "listarCheck") {

    $estudiante_id = $_GET['estudiante_id'];

    $res = $conexion->query("
        SELECT c.*, 
        IF(ec.id IS NULL, 0, 1) as asignado
        FROM cursos c
        LEFT JOIN estudiante_curso ec 
        ON c.id = ec.curso_id 
        AND ec.estudiante_id = $estudiante_id
    ");

    $datos = [];

    while ($fila = $res->fetch_assoc()) {
        $datos[] = $fila;
    }

    echo json_encode($datos);
}

if ($accion == "guardarAsignacion") {

    $estudiante_id = $_POST['estudiante_id'];
    $cursos = $_POST['cursos'];

    // Borrar asignaciones anteriores
    $conexion->query("DELETE FROM estudiante_curso WHERE estudiante_id=$estudiante_id");

    foreach ($cursos as $curso_id) {
        $conexion->query("INSERT INTO estudiante_curso (estudiante_id, curso_id) 
                          VALUES ($estudiante_id, $curso_id)");
    }

    echo "ok";
}

if ($accion == "editar") {
    $id = $_POST['id'];
    $nombre_curso = $_POST['nombre_curso'];

    $conexion->query("UPDATE cursos SET nombre_curso='$nombre_curso' WHERE id=$id");

    echo "ok";
}
