<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM tiposplanta WHERE idtipoplanta = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/3.php");
exit;
?>