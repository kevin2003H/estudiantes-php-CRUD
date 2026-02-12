<?php
include_once("../config/conexion.php");

$accion = $_GET['accion'];

if ($accion == "listar") {
    $res = $conexion->query("SELECT * FROM estudiantes");

    $datos = [];

    while ($fila = $res->fetch_assoc()) {
       $datos[] = $fila;
    }

    echo json_encode($datos);
}

if ($accion == "guardar") {

    $nombre = $_POST['nombre'];
    $identificacion = $_POST['identificacion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $verificar = $conexion->query("SELECT id FROM estudiantes WHERE identificacion='$identificacion' OR email='$email'");
    if ($verificar->num_rows > 0) {
        echo "existe";
        exit;
    }

    $fotoNombre = $_FILES['foto']['name'];
    $ruta = "../uploads/" . $fotoNombre;

    move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);

    $conexion->query("INSERT INTO estudiantes (nombre, identificacion, telefono, email, foto) 
                      VALUES ('$nombre', '$identificacion', '$telefono', '$email', '$fotoNombre')");

    echo "ok";
}

if ($accion == "eliminar") {
    $id = $_POST['id'];

    $conexion->query("DELETE FROM estudiantes WHERE id=$id");

    echo "ok";
}

if ($accion == "editar") {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $identificacion = $_POST['identificacion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    //  Verificar duplicado PERO excluyendo el mismo registro
    $verificar = $conexion->query("SELECT id FROM estudiantes 
    WHERE (identificacion='$identificacion' OR email='$email') 
    AND id != $id");

    if ($verificar->num_rows > 0) {
        echo "existe";
        exit;
    }

    if (!empty($_FILES['foto']['name'])) {
        $fotoNombre = $_FILES['foto']['name'];
        $ruta = "../uploads/" . $fotoNombre;
        move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);

        $conexion->query("UPDATE estudiantes 
        SET nombre='$nombre', identificacion='$identificacion', 
        telefono='$telefono', email='$email', foto='$fotoNombre' 
        WHERE id=$id");
    } else {
        $conexion->query("UPDATE estudiantes 
        SET nombre='$nombre', identificacion='$identificacion', 
        telefono='$telefono', email='$email' 
        WHERE id=$id");
    }

    echo "ok";
}



?>
