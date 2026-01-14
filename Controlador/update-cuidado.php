<?php 

require_once 'db.php';

$id = $_POST['id'];
$descripcion = $_POST['descripcion']; 

$query = "UPDATE cuidados SET descripcion = '$descripcion' WHERE idcuidado = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/5.php");
?>