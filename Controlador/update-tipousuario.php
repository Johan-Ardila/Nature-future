<?php
require_once 'db.php';

$id = $_POST['id'];
$descripcion = $_POST['descripciontipousuario'];


$stmt = mysqli_prepare($conexion, "UPDATE tipousuario SET descripciontipousuario = ? WHERE idtipousuario = ?");
mysqli_stmt_bind_param($stmt, "si", $descripcion, $id);
mysqli_stmt_execute($stmt);

header("Location: /proyections/vista/7.php");
?>