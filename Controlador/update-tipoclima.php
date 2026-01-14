<?php 

require_once 'db.php';

$idtipoclima = $_POST['idtipoclima'];
$descripciontipoclima = $_POST['descripciontipoclima']; 

$query = "UPDATE tipoclima SET descripciontipoclima = '$descripciontipoclima' WHERE idtipoclima = $idtipoclima";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/4.php");
?>