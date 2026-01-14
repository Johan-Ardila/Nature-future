<?php 

require_once 'db.php';

$id = $_POST['id'];
$descripcion = $_POST['descripciontipodoc']; 

$query = "UPDATE tipodocumento SET descripciontipodoc = '$descripcion' WHERE idtipodoc = '$id'";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/6.php");
?>