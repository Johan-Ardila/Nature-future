<?php 

require_once 'db.php';

$idplantas = $_POST['idplantas'];
$nombre = mysqli_real_escape_string($conexion, $_POST['nombre']); 
$nombrecientifico = mysqli_real_escape_string($conexion, $_POST['nombrecientifico']); 
$descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']); 
$foto = mysqli_real_escape_string($conexion, $_POST['foto']); 
$metodosiembra = mysqli_real_escape_string($conexion, $_POST['metodosiembra']); 
$idtipoplanta = $_POST['idtipoplanta'];
$idtipoclima = $_POST['idtipoclima'];

$query = "UPDATE planta SET nombre = '$nombre', nombrecientifico = '$nombrecientifico', descripcion = '$descripcion', foto = '$foto', metodosiembra = '$metodosiembra', idtipoplanta = '$idtipoplanta', idtipoclima = '$idtipoclima' WHERE idplantas = $idplantas";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/2.php");
?>