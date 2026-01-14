<?php 

require_once 'db.php';

$idtipoplanta = $_POST['idtipoplanta'];
$descripciontipoplanta = mysqli_real_escape_string($conexion, $_POST['descripciontipoplanta']); 

$query = "UPDATE tiposplanta SET descripciontipoplanta = '$descripciontipoplanta' WHERE idtipoplanta = $idtipoplanta";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/3.php");
?>