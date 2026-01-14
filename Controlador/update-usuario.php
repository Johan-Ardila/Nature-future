<?php
require_once 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$apellido = $_POST['apellido'];
$identificacion = $_POST['identificacion'];
$idtipodoc = $_POST['idtipodoc'];
$idtipousuario = $_POST['idtipousuario'];
$clave = $_POST['clave'];
$numero = $_POST['numero'];
$correo = $_POST['correo'];

$stmt = mysqli_prepare($conexion, "UPDATE usuario SET name = ?, apellido = ?, identificacion = ?, idtipodoc = ?, idtipousuario = ?, clave = ?, numero = ?, correo = ? WHERE idusuario = ?");
mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $apellido, $identificacion, $idtipodoc, $idtipousuario, $clave, $numero, $correo, $id);
mysqli_stmt_execute($stmt);

header("Location: /proyections/vista/1.php");
?>