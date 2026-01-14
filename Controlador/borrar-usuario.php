<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM  usuario  WHERE idusuario = '$id' ";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/1.php");
exit;
?>