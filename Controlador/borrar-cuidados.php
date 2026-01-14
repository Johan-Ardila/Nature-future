<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM `cuidados` WHERE idcuidado = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/5.php");
exit;
?>